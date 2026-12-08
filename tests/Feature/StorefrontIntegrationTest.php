<?php

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\HomepageSetting;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->withoutMiddleware(ValidateCsrfToken::class);

    $this->brand = Brand::create([
        'name' => 'Marvique',
        'is_active' => true,
    ]);

    $this->category = Category::create([
        'name' => 'Hoodie',
        'description' => 'Heavyweight fleece hoodies',
        'is_active' => true,
        'is_trending' => true,
    ]);

    $this->product = Product::create([
        'name' => 'Heavyweight Puff Print Hoodie',
        'slug' => 'heavyweight-puff-print-hoodie',
        'sku' => 'MRV-004',
        'category_id' => $this->category->id,
        'brand_id' => $this->brand->id,
        'price' => 1899.00,
        'discount_type' => 'fixed',
        'discount_value' => 300.00,
        'stock' => 50,
        'is_active' => true,
        'is_featured' => true,
        'is_new_arrival' => true,
        'is_free_shipping' => true,
        'short_description' => '<p>400 GSM Heavyweight Fleece Hoodie</p>',
        'description' => '<p>Full product specifications</p>',
        'size_chart' => [
            ['size' => 'M', 'chest' => '41', 'length' => '27'],
            ['size' => 'L', 'chest' => '43', 'length' => '28'],
        ],
        'variants' => [
            [
                'combo' => ['Size' => 'M'],
                'sku' => 'MRV-4-M',
                'price' => 1899,
                'discount_type' => 'fixed',
                'discount' => 300,
                'stock' => 25,
                'active' => true,
                'image' => null,
            ],
            [
                'combo' => ['Size' => 'L'],
                'sku' => 'MRV-4-L',
                'price' => 1899,
                'discount_type' => 'fixed',
                'discount' => 300,
                'stock' => 25,
                'active' => true,
                'image' => null,
            ],
        ],
    ]);
});

test('all core Marvique storefront pages render successfully', function () {
    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('Wear Your')
        ->assertSee('Attitude.')
        ->assertSee('hero-hoodie.png')
        ->assertSee('Curated Collections')
        ->assertSee('Shop By Category')
        ->assertSee('View All Categories')
        ->assertSee('Explore Collection')
        ->assertSee('Trending Menswear')
        ->assertSee('All Styles')
        ->assertSee('View All Products')
        ->assertSee('DROP #02 //')
        ->assertSee('Upcoming Releases')
        ->assertSee('BORN ON THE STREETS.')
        ->assertSee('Street Creed')
        ->assertSee('id="sh-cart-dropdown"', false)
        ->assertSee('Blog')
        ->assertSee('Contact')
        ->assertSee($this->category->name)
        ->assertSee($this->product->name);

    $this->get(route('blogs.index'))
        ->assertSuccessful()
        ->assertSeeText('The Style Journal');

    $this->get(route('shop'))
        ->assertSuccessful()
        ->assertSee('The Collection')
        ->assertSee($this->product->name);

    $this->get(route('categories.index'))
        ->assertSuccessful()
        ->assertSee('Shop By Category')
        ->assertSee($this->category->name);

    $this->get(route('category.products', $this->category->id))
        ->assertSuccessful()
        ->assertSee($this->category->name)
        ->assertSee($this->product->name);

    $this->get(route('product.details', $this->product->slug))
        ->assertSuccessful()
        ->assertSee($this->product->name)
        ->assertSee('View Size Chart')
        ->assertSee('Free Delivery')
        ->assertSee('1,599');

    $this->get(route('cart'))
        ->assertSuccessful()
        ->assertSee('Your Shopping Bag');

    $this->get(route('checkout'))
        ->assertSuccessful()
        ->assertSee('Secure Checkout');

    $this->get(route('flash-sale'))
        ->assertSuccessful()
        ->assertSee('Flash Sale');

    $this->get(route('contact'))
        ->assertSuccessful()
        ->assertSee('Contact Marvique');
});

test('live search API returns matching products with effective prices and URLs', function () {
    $response = $this->getJson(route('products.search-api', ['q' => 'Puff Print']));

    $response->assertSuccessful()
        ->assertJsonCount(1)
        ->assertJsonFragment([
            'id' => $this->product->id,
            'name' => 'Heavyweight Puff Print Hoodie',
            'category' => 'Hoodie',
            'url' => route('product.details', $this->product->slug),
        ]);
});

test('customer can place an order from checkout and view confirmation page', function () {
    $payload = [
        'customer_name' => 'Tanvir Ahmed',
        'customer_phone' => '01711223344',
        'customer_address' => 'House 12, Road 5, Dhanmondi, Dhaka',
        'order_notes' => 'Deliver after 5 PM',
        'shipping_method' => 'inside_dhaka',
        'shipping_cost' => 0,
        'payment_method' => 'cod',
        'subtotal' => 1599,
        'tax' => 0,
        'total' => 1599,
        'utm_source' => 'fb',
        'utm_medium' => 'paid',
        'items' => [
            [
                'product_id' => $this->product->id,
                'product_name' => $this->product->name,
                'product_image' => $this->product->primary_image_url,
                'price' => 1599,
                'original_price' => 1899,
                'quantity' => 1,
                'variants' => ['Size' => 'L'],
            ],
        ],
    ];

    $response = $this->postJson(route('order.store'), $payload);

    $response->assertSuccessful()
        ->assertJson(['success' => true]);

    $invoiceNo = $response->json('invoice_no');
    expect($invoiceNo)->not->toBeEmpty();

    $order = Order::where('invoice_no', $invoiceNo)->first();
    expect($order)->not->toBeNull()
        ->and($order->order_notes)->toBe('Deliver after 5 PM')
        ->and($order->utm_source)->toBe('fb');

    $this->get(route('order.invoice', $invoiceNo))
        ->assertSuccessful()
        ->assertSee('Thank You For Your Order!')
        ->assertSee($invoiceNo)
        ->assertSee('Tanvir Ahmed')
        ->assertSee('Deliver after 5 PM');
});

test('customer auth and account pages render cleanly', function () {
    $this->get(route('user.login'))
        ->assertSuccessful()
        ->assertSee('Sign In')
        ->assertSee('Create Customer Account');

    $this->get(route('user.register'))
        ->assertSuccessful()
        ->assertSee('Create Customer Account');

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('user.dashboard'))
        ->assertSuccessful()
        ->assertSee($user->name);

    $this->actingAs($user)
        ->get(route('user.orders.index'))
        ->assertSuccessful()
        ->assertSee('Order History');
});

test('super admin, admin, and customer can all log in from /account/login', function () {
    $this->seed(RolePermissionSeeder::class);

    $superAdmin = Admin::create([
        'email' => 'superadmin@example.com',
        'password' => bcrypt('password123'),
    ]);
    $superAdmin->assignRole('Super Admin');

    $editorAdmin = Admin::create([
        'email' => 'editor@example.com',
        'password' => bcrypt('password123'),
    ]);
    $editorAdmin->assignRole('Editor');

    $customer = User::factory()->create([
        'email' => 'buyer@example.com',
        'password' => bcrypt('password123'),
    ]);
    $customer->assignRole('Customer');

    // Super Admin login via /account/login -> /admin/dashboard
    $this->post(route('user.login.submit'), [
        'email' => 'superadmin@example.com',
        'password' => 'password123',
    ])->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($superAdmin, 'admin');

    $this->post(route('user.logout'));

    // Regular Admin (Editor) login via /account/login -> /admin/dashboard
    $this->post(route('user.login.submit'), [
        'email' => 'editor@example.com',
        'password' => 'password123',
    ])->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($editorAdmin, 'admin');

    $this->post(route('user.logout'));

    // Customer login via /account/login -> /account/dashboard
    $this->post(route('user.login.submit'), [
        'email' => 'buyer@example.com',
        'password' => 'password123',
    ])->assertRedirect(route('user.dashboard'));
    $this->assertAuthenticatedAs($customer, 'web');

    $this->post(route('user.logout'));

    // Invalid credentials fail gracefully
    $this->post(route('user.login.submit'), [
        'email' => 'nobody@example.com',
        'password' => 'wrongpass',
    ])->assertSessionHasErrors('email');
});

test('admin dashboard renders full executive summary cleanly', function () {
    $this->seed(RolePermissionSeeder::class);

    $admin = Admin::create([
        'email' => 'dashadmin@example.com',
        'password' => bcrypt('password123'),
    ]);
    $admin->assignRole('Super Admin');

    $order = Order::create([
        'invoice_no' => 'ORD-DASH001',
        'customer_name' => 'Dashboard Buyer',
        'customer_phone' => '01700000001',
        'customer_address' => 'Dhanmondi, Dhaka',
        'shipping_method' => 'inside_dhaka',
        'shipping_cost' => 0,
        'payment_method' => 'cod',
        'payment_status' => 'pending',
        'order_status' => 'pending',
        'subtotal' => 1599,
        'tax' => 0,
        'total' => 1599,
        'utm_source' => 'fb',
    ]);

    $order->items()->create([
        'product_id' => $this->product->id,
        'product_name' => $this->product->name,
        'price' => 1599,
        'original_price' => 1899,
        'quantity' => 2,
        'line_total' => 3198,
    ]);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.dashboard'))
        ->assertSuccessful()
        ->assertSee('Executive Summary')
        ->assertSee('Order Pipeline Summary')
        ->assertSee('14-Day Sales')
        ->assertSee('Recent Orders')
        ->assertSee('ORD-DASH001')
        ->assertSee('Top Selling Products')
        ->assertSee('Order Sources (UTM)');
});

test('admin login route redirects to unified /account/login page', function () {
    $this->get(route('admin.login'))
        ->assertRedirect(route('user.login'));
});

test('registration from /account/register creates a customer account only', function () {
    $this->seed(RolePermissionSeeder::class);

    $response = $this->post(route('user.register.submit'), [
        'name' => 'New Customer',
        'email' => 'newcustomer@example.com',
        'password' => 'securepass123',
        'password_confirmation' => 'securepass123',
    ]);

    $response->assertRedirect(route('user.dashboard'));

    $user = User::where('email', 'newcustomer@example.com')->first();
    expect($user)->not->toBeNull()
        ->and($user->hasRole('Customer'))->toBeTrue();
    expect(Admin::where('email', 'newcustomer@example.com')->exists())->toBeFalse();
});

test('admin homepage settings provides auto hero background adaptation and publishes uploaded slides to home', function () {
    $this->seed(RolePermissionSeeder::class);
    Storage::fake('public');

    $admin = Admin::create([
        'email' => 'heroadmin@example.com',
        'password' => bcrypt('password123'),
    ]);
    $admin->assignRole('Super Admin');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.settings.homepage'))
        ->assertSuccessful()
        ->assertSee('heroBgModeSelect', false)
        ->assertSee('bgToleranceSlider', false)
        ->assertSee('heroProcessedPreviewWrap', false)
        ->assertSee('hero-stage.jpg', false);

    $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
    $file = UploadedFile::fake()->createWithContent('hoodie-cutout.png', $tinyPng);

    $this->actingAs($admin, 'admin')
        ->post(route('admin.settings.homepage.update', 'hero_banners'), [
            'images' => [$file],
        ])
        ->assertRedirect(route('admin.settings.homepage', ['tab' => 'hero_banners']));

    $saved = HomepageSetting::get('hero_banners', []);
    expect($saved)->toBeArray()->toHaveCount(1);
    Storage::disk('public')->assertExists($saved[0]);

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee($saved[0], false)
        ->assertSee('data-hero-count="1"', false);
});

test('admin can bind upcoming products and customize dynamic drop & section settings', function () {
    $this->seed(RolePermissionSeeder::class);

    $admin = Admin::create([
        'email' => 'dropadmin@example.com',
        'password' => bcrypt('password123'),
    ]);
    $admin->assignRole('Super Admin');

    $extraProduct = Product::create([
        'name' => 'Bound Drop Stealth Jacket',
        'slug' => 'bound-drop-stealth-jacket',
        'sku' => 'MRV-DROP-09',
        'category_id' => $this->category->id,
        'brand_id' => $this->brand->id,
        'price' => 2499.00,
        'stock' => 20,
        'is_active' => true,
    ]);

    $this->actingAs($admin, 'admin')
        ->post(route('admin.upcoming-products.update'), [
            'product_ids' => [$extraProduct->id],
            'order' => [$extraProduct->id => 1],
        ])
        ->assertRedirect(route('admin.upcoming-products.index'));

    $this->actingAs($admin, 'admin')
        ->post(route('admin.settings.homepage.update', 'drop_config'), [
            'kicker' => 'Limited Capsule',
            'title_line_1' => 'DROP #03 //',
            'title_line_2' => 'NIGHT PHANTOM',
            'description' => 'Custom dynamic drop description for testing.',
            'btn_text' => 'Explore Drop',
            'btn_url' => '/shop',
            'upcoming_heading' => 'Next Capsule',
        ])
        ->assertRedirect(route('admin.settings.homepage', ['tab' => 'drop_config']));

    $this->actingAs($admin, 'admin')
        ->post(route('admin.settings.homepage.update', 'home_sections_config'), [
            'cat_eyebrow' => 'Curated Collections',
            'cat_title' => 'Shop By Category',
            'cat_subtitle' => 'Custom category subtitle.',
            'cat_btn_text' => 'View All Categories',
            'trending_title' => 'Trending Menswear',
            'trending_all_label' => 'All Styles',
            'trending_btn_text' => 'View All Products',
            'story_kicker' => 'Brand Ethos',
            'story_title_1' => 'BUILT FOR NIGHT.',
            'story_title_2' => 'MADE TO LAST.',
            'story_description' => 'Custom philosophy text.',
            'story_btn_text' => 'Our Story',
            'story_btn_url' => '/shop',
            'reviews_title' => 'Street Creed',
            'reviews_subtitle' => 'Verified Reviews',
        ])
        ->assertRedirect(route('admin.settings.homepage', ['tab' => 'home_sections_config']));

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('Limited Capsule')
        ->assertSee('DROP #03 //')
        ->assertSee('NIGHT PHANTOM')
        ->assertSee('Next Capsule')
        ->assertSee('Bound Drop Stealth Jacket')
        ->assertSee('Brand Ethos')
        ->assertSee('BUILT FOR NIGHT.')
        ->assertSee('Verified Reviews');
});

test('admin testimonial menu binds custom testimonials to Street Creed on homepage', function () {
    $this->seed(RolePermissionSeeder::class);

    $admin = Admin::create([
        'email' => 'testiadmin@example.com',
        'password' => bcrypt('password123'),
    ]);
    $admin->assignRole('Super Admin');

    $this->actingAs($admin, 'admin')
        ->post(route('admin.testimonials.store'), [
            'name' => 'Arafat Rahman',
            'role' => 'Streetwear Collector',
            'rating' => 5,
            'comment' => 'The puff print detail and heavyweight fleece feel unbeatable.',
            'is_active' => 1,
        ])
        ->assertRedirect(route('admin.testimonials.index'));

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('Arafat Rahman')
        ->assertSee('Streetwear Collector')
        ->assertSee('The puff print detail and heavyweight fleece feel unbeatable.');
});
