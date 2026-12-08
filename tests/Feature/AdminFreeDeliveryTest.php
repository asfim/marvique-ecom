<?php

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lets an admin turn free delivery on and off for a product', function () {
    $this->seed(RolePermissionSeeder::class);
    $admin = Admin::create(['email' => 'shipping@example.com', 'password' => 'password']);
    $admin->assignRole('Super Admin');
    $category = Category::create(['name' => 'Hoodie', 'slug' => 'hoodie']);
    $brand = Brand::create(['name' => 'Marvique', 'slug' => 'marvique']);

    $data = ['name' => 'Test Hoodie', 'category_id' => $category->id, 'brand_id' => $brand->id, 'price' => 1000, 'stock' => 5];

    $this->actingAs($admin, 'admin')
        ->post(route('admin.products.store'), [...$data, 'is_free_shipping' => '1'])
        ->assertSessionHasNoErrors();

    $product = Product::where('name', 'Test Hoodie')->firstOrFail();
    expect($product->is_free_shipping)->toBeTrue();

    $this->get(route('admin.products.edit', $product))->assertSee('name="is_free_shipping"', false);

    $this->put(route('admin.products.update', $product), [...$data, 'is_free_shipping' => '0'])
        ->assertSessionHasNoErrors();

    expect($product->fresh()->is_free_shipping)->toBeFalse();
});
