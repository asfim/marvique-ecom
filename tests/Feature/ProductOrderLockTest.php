<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductOrderLock;
use App\Models\User;
use App\Services\ProductOrderLockService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    Http::fake();

    $category = Category::create(['name' => 'Shirts', 'is_active' => true]);

    $makeProduct = fn (string $name) => Product::create([
        'name' => $name,
        'category_id' => $category->id,
        'price' => 1000,
        'stock' => 50,
        'is_active' => true,
    ]);

    $this->productA = $makeProduct('Product A');
    $this->productB = $makeProduct('Product B');
    $this->productC = $makeProduct('Product C');
});

/**
 * @param  array<int, Product>  $products
 * @return array<string, mixed>
 */
function lockOrderPayload(array $products, string $phone = '01711111111'): array
{
    $subtotal = count($products) * 1000;

    return [
        'customer_name' => 'Test Customer',
        'customer_phone' => $phone,
        'customer_address' => 'House 1, Road 2, Dhaka',
        'shipping_method' => 'inside_dhaka',
        'shipping_cost' => 60,
        'payment_method' => 'cod',
        'subtotal' => $subtotal,
        'tax' => 0,
        'total' => $subtotal + 60,
        'items' => array_map(fn (Product $product) => [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 1000,
            'quantity' => 1,
        ], $products),
    ];
}

test('placing an order locks each ordered product for six hours', function () {
    $this->freezeSecond();

    $this->postJson(route('order.store'), lockOrderPayload([$this->productA, $this->productB]))
        ->assertSuccessful()
        ->assertJson(['success' => true]);

    $order = Order::sole();
    $locks = ProductOrderLock::orderBy('product_id')->get();

    expect($locks)->toHaveCount(2)
        ->and($locks->pluck('product_id')->all())->toBe([$this->productA->id, $this->productB->id])
        ->and($locks->first()->order_id)->toBe($order->id)
        ->and($locks->first()->customer_phone)->toBe('01711111111')
        ->and($locks->first()->guest_token)->not->toBeNull()
        ->and($locks->first()->expires_at->equalTo(now()->addHours(6)))->toBeTrue();
});

test('same customer cannot order the same product twice within six hours', function () {
    $this->postJson(route('order.store'), lockOrderPayload([$this->productA]))->assertSuccessful();

    $this->postJson(route('order.store'), lockOrderPayload([$this->productA]))
        ->assertStatus(422)
        ->assertJsonPath('success', false)
        ->assertJsonPath('restricted_products.0.product_id', $this->productA->id)
        ->assertJsonPath('restricted_products.0.product_name', 'Product A');

    expect(Order::count())->toBe(1);
});

test('same customer can order a different product immediately', function () {
    $this->postJson(route('order.store'), lockOrderPayload([$this->productA]))->assertSuccessful();
    $this->postJson(route('order.store'), lockOrderPayload([$this->productB]))->assertSuccessful();

    expect(Order::count())->toBe(2);
});

test('only the restricted product is rejected and eligible products can still be checked out', function () {
    $this->postJson(route('order.store'), lockOrderPayload([$this->productA]))->assertSuccessful();

    $response = $this->postJson(route('order.store'), lockOrderPayload([$this->productA, $this->productB, $this->productC]))
        ->assertStatus(422);

    expect(collect($response->json('restricted_products'))->pluck('product_id')->all())->toBe([$this->productA->id]);

    $this->postJson(route('order.store'), lockOrderPayload([$this->productB, $this->productC]))->assertSuccessful();

    expect(Order::count())->toBe(2);
});

test('different customers can order the same product', function () {
    $this->postJson(route('order.store'), lockOrderPayload([$this->productA], '01711111111'))->assertSuccessful();
    $this->postJson(route('order.store'), lockOrderPayload([$this->productA], '01822222222'))->assertSuccessful();

    expect(Order::count())->toBe(2);
});

test('the lock expires after exactly six hours', function () {
    $this->freezeSecond();
    $this->postJson(route('order.store'), lockOrderPayload([$this->productA]))->assertSuccessful();

    $this->travel(5 * 60 + 59)->minutes();
    $this->postJson(route('order.store'), lockOrderPayload([$this->productA]))->assertStatus(422);

    $this->travel(1)->minutes();
    $this->postJson(route('order.store'), lockOrderPayload([$this->productA]))->assertSuccessful();

    expect(Order::count())->toBe(2);
});

test('authenticated customer is restricted on another browser or device even with a different phone', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('order.store'), lockOrderPayload([$this->productA], '01711111111'))
        ->assertSuccessful();

    // Fresh request without the guest cookie (another device) and a different phone
    $this->actingAs($user)
        ->postJson(route('order.store'), lockOrderPayload([$this->productA], '01933333333'))
        ->assertStatus(422);

    $this->actingAs($user)
        ->postJson(route('cart.product-locks'), ['product_ids' => [$this->productA->id, $this->productB->id]])
        ->assertSuccessful()
        ->assertJsonCount(1, 'restricted_products')
        ->assertJsonPath('restricted_products.0.product_id', $this->productA->id);
});

test('guest customer is identified by the persistent browser cookie', function () {
    $response = $this->postJson(route('order.store'), lockOrderPayload([$this->productA], '01711111111'))->assertSuccessful();
    $guestToken = $response->getCookie(ProductOrderLockService::GUEST_COOKIE)->getValue();

    // Same browser, different phone number
    $this->withCredentials()->withCookie(ProductOrderLockService::GUEST_COOKIE, $guestToken)
        ->postJson(route('order.store'), lockOrderPayload([$this->productA], '01944444444'))
        ->assertStatus(422);

    expect(Order::count())->toBe(1);
});

test('guest placing another order from a new browser is caught by phone at submission', function () {
    $this->postJson(route('order.store'), lockOrderPayload([$this->productA], '01711111111'))->assertSuccessful();

    $this->postJson(route('order.store'), lockOrderPayload([$this->productA], '+8801711111111'))
        ->assertStatus(422);
});

test('lock check endpoint reports remaining time from the server for the cart and checkout pages', function () {
    $this->freezeSecond();
    $response = $this->postJson(route('order.store'), lockOrderPayload([$this->productA]))->assertSuccessful();
    $guestToken = $response->getCookie(ProductOrderLockService::GUEST_COOKIE)->getValue();

    $this->travel(2)->hours();

    $this->withCredentials()->withCookie(ProductOrderLockService::GUEST_COOKIE, $guestToken)
        ->postJson(route('cart.product-locks'), ['product_ids' => [$this->productA->id, $this->productB->id, $this->productC->id]])
        ->assertSuccessful()
        ->assertJsonCount(1, 'restricted_products')
        ->assertJsonPath('restricted_products.0.product_id', $this->productA->id)
        ->assertJsonPath('restricted_products.0.remaining_seconds', 4 * 3600)
        ->assertJsonPath('message', ProductOrderLockService::RESTRICTION_MESSAGE);
});

test('lock check endpoint does not leak other customers locks', function () {
    $this->postJson(route('order.store'), lockOrderPayload([$this->productA]))->assertSuccessful();

    $this->postJson(route('cart.product-locks'), ['product_ids' => [$this->productA->id]])
        ->assertSuccessful()
        ->assertJsonCount(0, 'restricted_products')
        ->assertCookie(ProductOrderLockService::GUEST_COOKIE);
});

test('cancelled orders and failed payments do not keep the product locked', function (array $orderChanges) {
    $this->postJson(route('order.store'), lockOrderPayload([$this->productA]))->assertSuccessful();

    Order::sole()->update($orderChanges);

    $this->postJson(route('order.store'), lockOrderPayload([$this->productA]))->assertSuccessful();
})->with([
    'cancelled order' => [['order_status' => 'cancelled']],
    'failed payment' => [['payment_status' => 'failed']],
    'cancelled payment' => [['payment_status' => 'cancelled']],
]);

test('simultaneous checkout requests from the same customer are not processed in parallel', function () {
    app()->instance(ProductOrderLockService::class, new ProductOrderLockService(lockWaitSeconds: 0));

    $inFlightLock = Cache::lock('checkout-customer-lock:'.sha1('phone:01711111111'), 20);
    expect($inFlightLock->get())->toBeTrue();

    $this->postJson(route('order.store'), lockOrderPayload([$this->productA]))->assertStatus(429);
    expect(Order::count())->toBe(0);

    $inFlightLock->release();

    $this->postJson(route('order.store'), lockOrderPayload([$this->productA]))->assertSuccessful();
    $this->postJson(route('order.store'), lockOrderPayload([$this->productA]))->assertStatus(422);
    expect(Order::count())->toBe(1);
});

test('expired locks are pruned after a day', function () {
    $this->postJson(route('order.store'), lockOrderPayload([$this->productA]))->assertSuccessful();

    $this->travel(31)->hours();
    $this->artisan('model:prune', ['--model' => [ProductOrderLock::class]])->assertSuccessful();

    expect(ProductOrderLock::count())->toBe(0)
        ->and(Order::count())->toBe(1);
});
