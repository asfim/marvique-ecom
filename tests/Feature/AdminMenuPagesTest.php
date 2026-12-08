<?php

use App\Models\Admin;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);

    $this->admin = Admin::create([
        'email' => 'ui-admin@example.com',
        'password' => bcrypt('password123'),
    ]);
    $this->admin->assignRole('Super Admin');
});

test('all admin menu pages render successfully with unified executive theme', function (string $routeName) {
    $this->actingAs($this->admin, 'admin')
        ->get(route($routeName))
        ->assertSuccessful()
        ->assertSee('sidebar-nav')
        ->assertSee('Admin Console');
})->with([
    'dashboard' => ['admin.dashboard'],
    'products index' => ['admin.products.index'],
    'products create' => ['admin.products.create'],
    'categories' => ['admin.categories.index'],
    'sub categories' => ['admin.sub-categories.index'],
    'brands' => ['admin.brands.index'],
    'attributes' => ['admin.attributes.index'],
    'attribute values' => ['admin.attribute-values.index'],
    'size charts' => ['admin.size-charts.index'],
    'upcoming products' => ['admin.upcoming-products.index'],
    'orders' => ['admin.orders.index'],
    'coupons' => ['admin.coupons.index'],
    'reviews' => ['admin.reviews.index'],
    'testimonial' => ['admin.testimonials.index'],
    'blog posts' => ['admin.blog-posts.index'],
    'pages' => ['admin.pages.index'],
    'sales report' => ['admin.reports.sales'],
    'stock report' => ['admin.reports.stock'],
    'staffs' => ['admin.users.admins'],
    'customers' => ['admin.users.staff'],
    'roles' => ['admin.roles.index'],
    'permissions' => ['admin.permissions.index'],
    'activity logs' => ['admin.activity-logs.index'],
    'homepage settings' => ['admin.settings.homepage'],
    'company settings' => ['admin.settings.company'],
    'fraud settings' => ['admin.settings.courier'],
    'payment settings' => ['admin.settings.payment'],
    'sms settings' => ['admin.settings.sms'],
    'marketing settings' => ['admin.marketing.settings'],
    'marketing data' => ['admin.marketing-data'],
]);
