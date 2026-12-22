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
        ->assertSee('data-selected-label="Size"', false)
        ->assertSee('View Size Chart');
});

test('admin can save dynamic size chart on product and render it on product details', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), [
            'name' => 'Tailored Zip Jacket',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 2400,
            'stock' => 15,
            'is_active' => '1',
            'size_chart' => [
                ['size' => 'S', 'chest' => '39', 'length' => '26'],
                ['size' => 'M', 'chest' => '41', 'length' => '27.5'],
                ['size' => '', 'chest' => '', 'length' => ''],
            ],
        ])
        ->assertRedirect(route('admin.products.index'));

    $product = Product::where('name', 'Tailored Zip Jacket')->firstOrFail();

    expect($product->size_chart)->toHaveCount(2);

    $this->get(route('product.details', $product->slug))
        ->assertSuccessful()
        ->assertSee('View Size Chart')
        ->assertSee('27.5')
        ->assertSee('39');
});

test('admin can manage category size chart from Size Charts menu and reflect on product details', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.size-charts.update'), [
            'scope' => 'category_'.$this->category->id,
            'chart' => json_encode([
                'columns' => [
                    ['label' => 'Chest', 'unit' => 'Inches'],
                    ['label' => 'Length', 'unit' => 'Inches'],
                ],
                'rows' => [
                    ['size' => 'S', 'values' => ['38', '25.5']],
                    ['size' => 'M', 'values' => ['40', '26.5']],
                ],
                'note' => '',
            ]),
        ])
        ->assertRedirect(route('admin.size-charts.index', ['scope' => 'category_'.$this->category->id]))
        ->assertSessionHas('success');

    $product = Product::create([
        'name' => 'Category Chart Hoodie',
        'slug' => 'category-chart-hoodie',
        'category_id' => $this->category->id,
        'brand_id' => $this->brand->id,
        'price' => 1700,
        'stock' => 10,
        'is_active' => true,
        'variants' => [
            ['combo' => ['Size' => 'S'], 'price' => 1700, 'stock' => 5, 'active' => true],
            ['combo' => ['Size' => 'M'], 'price' => 1700, 'stock' => 5, 'active' => true],
        ],
    ]);

    $this->get(route('product.details', $product->slug))
        ->assertSuccessful()
        ->assertSee('View Size Chart')
        ->assertSee('25.5')
        ->assertSee('26.5');
});

test('product with uploaded video or youtube link autoplays video first on product details', function () {
    Storage::fake('public');

    $videoFile = UploadedFile::fake()->create('promo.mp4', 100, 'video/mp4');

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), [
            'name' => 'Video Uploaded Hoodie',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 2200,
            'stock' => 10,
            'is_active' => '1',
            'video_file' => $videoFile,
        ])
        ->assertRedirect(route('admin.products.index'));

    $uploadedProduct = Product::where('name', 'Video Uploaded Hoodie')->firstOrFail();

    expect($uploadedProduct->has_video)->toBeTrue()
        ->and($uploadedProduct->video_url)->toContain('products/videos/');

    $this->get(route('product.details', $uploadedProduct->slug))
        ->assertSuccessful()
        ->assertSee('id="pd-main-video"', false)
        ->assertSee('id="pd-video-thumb-preview"', false)
        ->assertSee('autoplay muted loop playsinline', false)
        ->assertSee('data-gallery-video="true"', false);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), [
            'name' => 'YouTube Showcase Jacket',
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 2800,
            'stock' => 12,
            'is_active' => '1',
            'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ',
        ])
        ->assertRedirect(route('admin.products.index'));

    $ytProduct = Product::where('name', 'YouTube Showcase Jacket')->firstOrFail();

    expect($ytProduct->has_video)->toBeTrue()
        ->and($ytProduct->youtube_video_id)->toBe('dQw4w9WgXcQ')
        ->and($ytProduct->youtube_embed_url)->toContain('autoplay=1&mute=1&loop=1&playlist=dQw4w9WgXcQ');

    $this->get(route('product.details', $ytProduct->slug))
        ->assertSuccessful()
        ->assertSee('id="pd-main-youtube"', false)
        ->assertSee('youtube.com/embed/dQw4w9WgXcQ?autoplay=1&amp;mute=1&amp;loop=1&amp;playlist=dQw4w9WgXcQ', false)
        ->assertSee('data-gallery-video="true"', false);
});

test('customer review submitted on product details appears in admin reviews panel', function () {
    $product = Product::create([
        'name' => 'Reviewable Fleece Hoodie',
        'slug' => 'reviewable-fleece-hoodie',
        'category_id' => $this->category->id,
        'brand_id' => $this->brand->id,
        'price' => 1850,
        'stock' => 10,
        'is_active' => true,
    ]);

    $this->post(route('product.review.store', $product), [
        'name' => 'Rakib Hasan',
        'rating' => 5,
        'comment' => 'Awesome fabric and stitching quality!',
    ])->assertRedirect()->assertSessionHas('success');

    $this->get(route('product.details', $product->slug))
        ->assertSuccessful()
        ->assertSee('Rakib Hasan')
        ->assertSee('Awesome fabric and stitching quality!');

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.reviews.index'))
        ->assertSuccessful()
        ->assertSee('Reviewable Fleece Hoodie')
        ->assertSee('Rakib Hasan')
        ->assertSee('Awesome fabric and stitching quality!');
});

test('admin can manage dynamic hero text and multiple scroll showcase images', function () {
    Storage::fake('public');

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.settings.homepage.update', 'hero_config'), [
            'badge_text' => 'Winter Drop 2026',
            'title_line_1' => 'Own The',
            'title_line_2' => 'Streets.',
            'subtitle' => 'Custom dynamic hero subtitle from admin settings.',
            'primary_btn_text' => 'Shop Now',
            'primary_btn_url' => '/shop',
            'secondary_btn_text' => 'Categories',
            'secondary_btn_url' => '/categories',
            'featured_tag' => 'Limited Drop',
            'spec_tag' => '450 GSM Fleece',
            'trust_1_title' => '100%',
            'trust_1_sub' => 'Cotton Fleece',
            'trust_2_title' => '24H',
            'trust_2_sub' => 'Express Dispatch',
            'trust_3_title' => 'Easy',
            'trust_3_sub' => '7-Day Exchange',
        ])
        ->assertRedirect(route('admin.settings.homepage', ['tab' => 'hero_config']))
        ->assertSessionHas('success');

    $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    $img1 = UploadedFile::fake()->createWithContent('hoodie-1.png', $tinyPng);
    $img2 = UploadedFile::fake()->createWithContent('hoodie-2.png', $tinyPng);
    $img3 = UploadedFile::fake()->createWithContent('hoodie-3.png', $tinyPng);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.settings.homepage.update', 'hero_banners'), [
            'images' => [$img1, $img2, $img3],
        ])
        ->assertRedirect(route('admin.settings.homepage', ['tab' => 'hero_banners']))
        ->assertSessionHas('success');

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('Winter Drop 2026')
        ->assertSee('Own The')
        ->assertSee('Streets.')
        ->assertSee('data-hero-count="3"', false)
        ->assertSee('data-hero-slide="0"', false)
        ->assertSee('data-hero-slide="1"', false)
        ->assertSee('data-hero-slide="2"', false);
});
