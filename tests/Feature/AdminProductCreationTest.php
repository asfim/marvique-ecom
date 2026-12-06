<?php

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->withoutMiddleware(ValidateCsrfToken::class);
    $this->seed(RolePermissionSeeder::class);

    $this->admin = Admin::create([
        'email' => 'product-admin@example.com',
        'password' => bcrypt('password123'),
    ]);
    $this->admin->assignRole('Super Admin');

    $this->category = Category::create([
        'name' => 'Hoodies',
        'is_active' => true,
        'is_trending' => true,
    ]);

    $this->brand = Brand::create([
        'name' => 'Marvique',
        'is_active' => true,
    ]);
});

test('newly added simple product appears on home, shop, category, and product details', function () {
    $response = $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), [
            'name' => 'Executive Fleece Hoodie',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 1950,
            'stock' => 25,
            'is_active' => '1',
            'discount_type' => 'fixed',
            'discount_value' => 200,
            'discount_start_date' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'discount_expiry_date' => now()->addDays(10)->format('Y-m-d H:i:s'),
        ]);

    $response->assertRedirect(route('admin.products.index'))
        ->assertSessionHas('success');

    $product = Product::where('name', 'Executive Fleece Hoodie')->firstOrFail();

    $this->get(route('home'))->assertSuccessful()->assertSee('Executive Fleece Hoodie');
    $this->get(route('shop'))->assertSuccessful()->assertSee('Executive Fleece Hoodie');
    $this->get(route('category.products', $this->category->id))->assertSuccessful()->assertSee('Executive Fleece Hoodie');
    $this->get(route('product.details', $product->slug))->assertSuccessful()->assertSee('Executive Fleece Hoodie');
});

test('products with duplicate names or non-latin names generate unique slugs and appear on frontend', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), [
            'name' => 'Duplicate Hoodie',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 1500,
            'stock' => 10,
            'is_active' => '1',
        ])
        ->assertRedirect(route('admin.products.index'));

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), [
            'name' => 'Duplicate Hoodie',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 1600,
            'stock' => 12,
            'is_active' => '1',
        ])
        ->assertRedirect(route('admin.products.index'));

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), [
            'name' => 'প্রিমিয়াম হুডি',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 1800,
            'stock' => 15,
            'is_active' => '1',
        ])
        ->assertRedirect(route('admin.products.index'));

    expect(Product::count())->toBe(3);

    $this->get(route('shop'))
        ->assertSuccessful()
        ->assertSee('Duplicate Hoodie')
        ->assertSee('প্রিমিয়াম হুডি');
});

test('variant product without main image uses uploaded variant image on storefront and gallery', function () {
    Storage::fake('public');

    $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    $variantFile = UploadedFile::fake()->createWithContent('black-hoodie.png', $tinyPng);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), [
            'name' => 'Variant Street Hoodie',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 2100,
            'stock' => 20,
            'is_active' => '1',
            'variants' => [
                [
                    'sku' => 'VSH-BLK-M',
                    'price' => 2100,
                    'stock' => 20,
                    'active' => 1,
                    'combo' => ['Color' => 'Black', 'Size' => 'M'],
                    'image' => $variantFile,
                ],
            ],
        ])
        ->assertRedirect(route('admin.products.index'));

    $product = Product::where('name', 'Variant Street Hoodie')->firstOrFail();

    expect($product->image)->not->toBeNull()
        ->and($product->primary_image_url)->toContain('products/variants/')
        ->and($product->gallery_image_urls[0])->toContain('products/variants/');

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('Variant Street Hoodie')
        ->assertSee('products/variants/');

    $this->get(route('product.details', $product->slug))
        ->assertSuccessful()
        ->assertSee('data-selected-label="Color"', false)
        ->assertSee('data-selected-label="Size"', false);
});
