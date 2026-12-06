<?php

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\MarketingSetting;
use App\Models\Order;
use App\Models\Product;
use App\Services\BizmationService;
use App\Services\MetaCapiService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->withoutMiddleware(ValidateCsrfToken::class);
    $this->seed(RolePermissionSeeder::class);

    $this->admin = Admin::create([
        'email' => 'marketing-admin@example.com',
        'password' => bcrypt('password123'),
    ]);
    $this->admin->assignRole('Super Admin');
});

test('admin can view and save marketing and bizmation settings', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.marketing.settings'))
        ->assertSuccessful()
        ->assertSee('Meta Pixel, CAPI & BizMation API');

    $response = $this->actingAs($this->admin, 'admin')
        ->post(route('admin.marketing.settings.update'), [
            'pixel_id' => '1713374416984120',
            'capi_token' => 'test-capi-token-abc',
            'test_event_code' => 'TEST1234',
            'gtm_id' => 'GTM-ABC123',
            'bizmation_token' => 'test-biz-token-xyz',
            'bizmation_inventory_id' => '23303',
            'bizmation_check_duplicate' => 'Yes',
            'is_pixel_enabled' => '1',
            'is_capi_enabled' => '1',
            'is_datalayer_enabled' => '1',
            'is_bizmation_enabled' => '1',
        ]);

    $response->assertRedirect(route('admin.marketing.settings'))
        ->assertSessionHas('success');

    $settings = MarketingSetting::current();
    expect($settings->pixel_id)->toBe('1713374416984120')
        ->and($settings->capi_token)->toBe('test-capi-token-abc')
        ->and($settings->test_event_code)->toBe('TEST1234')
        ->and($settings->gtm_id)->toBe('GTM-ABC123')
        ->and($settings->bizmation_token)->toBe('test-biz-token-xyz')
        ->and($settings->bizmation_inventory_id)->toBe('23303')
        ->and($settings->bizmation_check_duplicate)->toBe('Yes')
        ->and($settings->is_bizmation_enabled)->toBeTrue();
});

test('admin can trigger test Meta CAPI and test BizMation requests', function () {
    Http::fake([
        'https://graph.facebook.com/v21.0/*' => Http::response(['events_received' => 1], 200),
        'https://api.bizmation.io/api/orders/custom-ft' => Http::response(['status' => 'ok', 'id' => 99], 200),
    ]);

    MarketingSetting::create([
        'pixel_id' => '1713374416984120',
        'capi_token' => 'capi-token-test',
        'test_event_code' => 'TEST99',
        'bizmation_token' => 'biz-token-test',
        'bizmation_inventory_id' => '23303',
        'is_capi_enabled' => true,
        'is_bizmation_enabled' => true,
    ]);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.marketing.settings.test-capi'))
        ->assertRedirect(route('admin.marketing.settings'))
        ->assertSessionHas('meta_test_result', fn ($res) => ($res['success'] ?? false) === true);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.marketing.settings.test-bizmation'))
        ->assertRedirect(route('admin.marketing.settings'))
        ->assertSessionHas('biz_test_result', fn ($res) => ($res['success'] ?? false) === true);
});

test('meta capi endpoint normalizes BD phone and sends hashed user_data', function () {
    Http::fake([
        'https://graph.facebook.com/v21.0/*' => Http::response(['events_received' => 1], 200),
    ]);

    MarketingSetting::create([
        'pixel_id' => '1713374416984120',
        'capi_token' => 'capi-secret',
        'is_capi_enabled' => true,
    ]);

    expect(MetaCapiService::normalizeBdPhone('+880 1711-223344'))->toBe('8801711223344')
        ->and(MetaCapiService::normalizeBdPhone('০১৭১১২২৩৩৪৪'))->toBe('8801711223344');

    $response = $this->postJson(route('meta.capi.track'), [
        'event_name' => 'ViewContent',
        'event_id' => 'vc_test_123',
        'custom_data' => ['currency' => 'BDT', 'value' => 1599],
        'customer_data' => ['name' => 'Tanvir Ahmed', 'phone' => '01711223344', 'city' => 'Dhaka'],
    ]);

    $response->assertSuccessful()
        ->assertJson([
            'success' => true,
            'event_id' => 'vc_test_123',
        ]);

    Http::assertSent(function ($request) {
        $payload = $request->data();
        $event = $payload['data'][0] ?? [];

        return $event['event_name'] === 'ViewContent'
            && $event['event_id'] === 'vc_test_123'
            && ($event['user_data']['ph'][0] ?? null) === hash('sha256', '8801711223344')
            && ($event['user_data']['fn'][0] ?? null) === hash('sha256', 'tanvir');
    });
});

test('bizmation failed order endpoint normalizes Bangla digits and syncs incomplete order', function () {
    Http::fake([
        'https://api.bizmation.io/api/orders/custom-ft' => Http::response(['success' => true], 200),
    ]);

    MarketingSetting::create([
        'bizmation_token' => 'biz-token',
        'bizmation_inventory_id' => '23303',
        'is_bizmation_enabled' => true,
    ]);

    expect(BizmationService::normalizePhone11('০১৭১১২২৩৩৪৪'))->toBe('01711223344')
        ->and(BizmationService::normalizePhone11('+880 1711-223344'))->toBe('01711223344');

    $response = $this->postJson(route('bizmation.failed.order'), [
        'uid' => 'biz-test-1',
        'name' => 'Test Buyer',
        'phone' => '০১৭১১২২৩৩৪৪',
        'city' => 'Dhaka',
        'address' => 'Dhanmondi 10/A',
        'shipping_charge' => 0,
        'items' => [
            [
                'name' => 'Heavyweight Puff Print Hoodie',
                'price' => 1599,
                'quantity' => 1,
                'attributes' => ['Size' => 'L', 'Color' => 'Black'],
            ],
        ],
    ]);

    $response->assertSuccessful()->assertJson(['success' => true]);

    Http::assertSent(function ($request) {
        $data = $request->data();

        return $data['shipping_mobile_number'] === '01711223344'
            && $data['inventory_id'] === 23303
            && ($data['product_datas'][0]['attributes'] ?? '') === 'Size::L,, Color::Black,,';
    });
});

test('UTM middleware captures tags into session, persists to order, and syncs CreateOrder to BizMation', function () {
    Http::fake([
        'https://api.bizmation.io/api/orders/store' => Http::response(['status' => 'created'], 200),
    ]);

    MarketingSetting::create([
        'bizmation_token' => 'biz-token',
        'bizmation_inventory_id' => '23303',
        'is_bizmation_enabled' => true,
    ]);

    $brand = Brand::create(['name' => 'Marvique', 'is_active' => true]);
    $category = Category::create(['name' => 'Hoodie', 'is_active' => true]);
    $product = Product::create([
        'name' => 'Heavyweight Hoodie',
        'slug' => 'heavyweight-hoodie',
        'category_id' => $category->id,
        'brand_id' => $brand->id,
        'price' => 1599,
        'stock' => 20,
        'is_active' => true,
    ]);

    // 1. Visit storefront with UTM parameters
    $this->get('/?utm_source=fb&utm_medium=paid&utm_campaign=Winter_2026&utm_content=Ad_01')
        ->assertSuccessful();

    // 2. Place order (using Bangla digits + without explicitly passing UTMs in JSON so session UTMs are used)
    $orderResponse = $this->postJson(route('order.store'), [
        'customer_name' => 'UTM Buyer',
        'customer_phone' => '০১৮২৮৩২১৪৬১',
        'customer_address' => 'Uttara Sector 7',
        'shipping_method' => 'inside_dhaka',
        'shipping_cost' => 0,
        'payment_method' => 'cod',
        'subtotal' => 1599,
        'tax' => 0,
        'total' => 1599,
        'items' => [
            [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'price' => 1599,
                'quantity' => 1,
                'variants' => ['Size' => 'XL'],
            ],
        ],
    ]);

    $orderResponse->assertSuccessful()->assertJson(['success' => true]);

    $order = Order::where('invoice_no', $orderResponse->json('invoice_no'))->first();
    expect($order)->not->toBeNull()
        ->and($order->customer_phone)->toBe('01828321461')
        ->and($order->utm_source)->toBe('fb')
        ->and($order->utm_medium)->toBe('paid')
        ->and($order->utm_campaign)->toBe('Winter_2026')
        ->and($order->utm_content)->toBe('Ad_01');

    Http::assertSent(fn ($req) => $req->url() === 'https://api.bizmation.io/api/orders/store'
        && $req->data()['mobile_number'] === '01828321461');

    // 3. Verify Admin Campaign Data (UTM) report shows this order
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.marketing-data', ['search' => 'Winter_2026']))
        ->assertSuccessful()
        ->assertSee('Winter_2026')
        ->assertSee('UTM Buyer')
        ->assertSee($order->invoice_no);
});
