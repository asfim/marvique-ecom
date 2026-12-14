<?php

use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Admin\AdminAttributeController;
use App\Http\Controllers\Admin\AdminAttributeValueController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CompanySettingController as AdminCompanySettingController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\CourierSettingController;
use App\Http\Controllers\Admin\HomepageSettingController as AdminHomepageSettingController;
use App\Http\Controllers\Admin\MarketingDataController;
use App\Http\Controllers\Admin\MarketingSettingController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PaymentSettingController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProductLandingPageController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\SizeChartController;
use App\Http\Controllers\Admin\SmsSettingController;
use App\Http\Controllers\Admin\SubCategoryController as AdminSubCategoryController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UpcomingProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Backend\Auth\LoginController as AdminLoginController;
use App\Http\Controllers\Backend\DashboardController as AdminDashboardController;
use App\Http\Controllers\Frontend\Auth\LoginController as UserLoginController;
use App\Http\Controllers\Frontend\Auth\RegisterController as UserRegisterController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\CouponController;
use App\Http\Controllers\Frontend\CustomerOrderController;
use App\Http\Controllers\Frontend\DashboardController as UserDashboardController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\LandingPageController;
use App\Http\Controllers\Frontend\MarketingTrackingController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Frontend\PageController as FrontendPageController;
use App\Http\Controllers\Frontend\ProductOrderLockController;
use App\Http\Controllers\Frontend\ProfileController;
use App\Http\Controllers\Frontend\ReviewController;
use App\Http\Controllers\Frontend\SslcommerzController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/product/{slug}', [HomeController::class, 'productDetails'])->name('product.details');
Route::get('/landing/{slug}', [LandingPageController::class, 'show'])->name('landing.show');
Route::get('/categories', [HomeController::class, 'categories'])->name('categories.index');
Route::get('/category/{id}', [HomeController::class, 'categoryProducts'])->name('category.products');
Route::get('/products/search-api', [HomeController::class, 'searchApi'])->name('products.search-api');
Route::get('/shop', [HomeController::class, 'shop'])->name('shop');
Route::get('/cart', [HomeController::class, 'cart'])->name('cart');
Route::get('/flash-sale', [HomeController::class, 'flashSale'])->name('flash-sale');
Route::get('/blog', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blogs.show');
Route::get('/page/{slug}', [FrontendPageController::class, 'show'])->name('page.show');
Route::get('/checkout', [HomeController::class, 'checkout'])->name('checkout');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/order/place', [OrderController::class, 'store'])->name('order.store');
Route::post('/cart/product-locks', [ProductOrderLockController::class, 'check'])
    ->middleware('throttle:120,1')
    ->name('cart.product-locks');
Route::post('/coupon/apply', [CouponController::class, 'apply'])->name('coupon.apply');
Route::get('/order/invoice/{invoiceNo}', [OrderController::class, 'invoice'])->name('order.invoice');

/* ========== SSLCommerz Callbacks ========== */
Route::controller(SslcommerzController::class)
    ->prefix('sslcommerz')
    ->name('sslc.')
    ->group(function () {
        Route::post('success', 'success')->name('success');
        Route::post('failure', 'failure')->name('failure');
        Route::post('cancel', 'cancel')->name('cancel');
        Route::post('ipn', 'ipn')->name('ipn');
    });
Route::post('/product/{product}/review', [ReviewController::class, 'store'])->name('product.review.store');

/* ========== Meta CAPI & BizMation Real-Time Tracking ========== */
Route::post('/meta-capi/track', [MarketingTrackingController::class, 'trackMetaCapi'])
    ->withoutMiddleware([
        StartSession::class,
        ShareErrorsFromSession::class,
        ValidateCsrfToken::class,
    ])
    ->name('meta.capi.track');

Route::post('/bizmation/failed-order', [MarketingTrackingController::class, 'trackBizmationFailedOrder'])
    ->name('bizmation.failed.order');

/* ========== Frontend (User) ========== */
Route::prefix('account')->name('user.')->group(function () {
    Route::get('login', [UserLoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [UserLoginController::class, 'login'])->name('login.submit');
    Route::get('register', [UserRegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [UserRegisterController::class, 'register'])->name('register.submit');
    Route::post('logout', [UserLoginController::class, 'logout'])->name('logout');

    Route::middleware('auth')->group(function () {
        Route::get('dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
        Route::get('orders', [CustomerOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/cancel-request', [CustomerOrderController::class, 'requestCancel'])->name('orders.cancel-request');
        Route::get('cancel-requests', [CustomerOrderController::class, 'cancelRequests'])->name('cancel-requests');
        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('password', [ProfileController::class, 'updatePassword'])->name('password.update');
    });
});

/* ========== Backend (Admin) ========== */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminLoginController::class, 'login'])->name('login.submit');
    Route::post('logout', [AdminLoginController::class, 'logout'])->name('logout');

    Route::middleware(AdminMiddleware::class)->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::middleware('permission:view-categories|create-categories|edit-categories|delete-categories,admin')->group(function () {
            Route::resource('categories', AdminCategoryController::class);
            Route::patch('categories/{category}/toggle-status', [AdminCategoryController::class, 'toggleStatus'])->name('categories.toggle-status');
            Route::patch('categories/{category}/toggle-trending', [AdminCategoryController::class, 'toggleTrending'])->name('categories.toggle-trending');
            Route::resource('sub-categories', AdminSubCategoryController::class);
        });

        Route::middleware('permission:manage-homepage-settings,admin')->group(function () {
            Route::get('settings/homepage', [AdminHomepageSettingController::class, 'index'])->name('settings.homepage');
            Route::post('settings/homepage/{section}', [AdminHomepageSettingController::class, 'update'])->name('settings.homepage.update');
        });

        Route::middleware('permission:manage-company-settings,admin')->group(function () {
            Route::get('settings/company', [AdminCompanySettingController::class, 'index'])->name('settings.company');
            Route::post('settings/company', [AdminCompanySettingController::class, 'update'])->name('settings.company.update');
            Route::get('settings/courier', [CourierSettingController::class, 'index'])->name('settings.courier');
            Route::post('settings/courier', [CourierSettingController::class, 'update'])->name('settings.courier.update');
            Route::get('settings/payment', [PaymentSettingController::class, 'index'])->name('settings.payment');
            Route::post('settings/payment', [PaymentSettingController::class, 'update'])->name('settings.payment.update');
            Route::get('settings/sms', [SmsSettingController::class, 'index'])->name('settings.sms');
            Route::post('settings/sms', [SmsSettingController::class, 'update'])->name('settings.sms.update');
            Route::get('marketing-settings', [MarketingSettingController::class, 'index'])->name('marketing.settings');
            Route::post('marketing-settings', [MarketingSettingController::class, 'update'])->name('marketing.settings.update');
            Route::post('marketing-settings/test-capi', [MarketingSettingController::class, 'testMetaCapi'])->name('marketing.settings.test-capi');
            Route::post('marketing-settings/test-bizmation', [MarketingSettingController::class, 'testBizmation'])->name('marketing.settings.test-bizmation');
        });

        Route::middleware('permission:view-reports|manage-company-settings,admin')->group(function () {
            Route::get('marketing-data', [MarketingDataController::class, 'index'])->name('marketing-data');
        });

        Route::middleware('permission:view-brands|create-brands|edit-brands|delete-brands,admin')->group(function () {
            Route::resource('brands', AdminBrandController::class);
        });

        Route::middleware('permission:view-products|create-products|edit-products|delete-products,admin')->group(function () {
            Route::post('products/bulk-delete', [AdminProductController::class, 'bulkDestroy'])->name('products.bulk-destroy');
            Route::resource('products', AdminProductController::class);
            Route::patch('products/{product}/toggle-featured', [AdminProductController::class, 'toggleFeatured'])->name('products.toggle-featured');
            Route::patch('products/{product}/toggle-active', [AdminProductController::class, 'toggleActive'])->name('products.toggle-active');
            Route::patch('products/{product}/toggle-new-arrival', [AdminProductController::class, 'toggleNewArrival'])->name('products.toggle-new-arrival');

            // Landing Page routes
            Route::get('products/{product}/landing-page/create', [ProductLandingPageController::class, 'create'])->name('products.landing-page.create');
            Route::post('products/{product}/landing-page', [ProductLandingPageController::class, 'store'])->name('products.landing-page.store');
            Route::get('products/{product}/landing-page/edit', [ProductLandingPageController::class, 'edit'])->name('products.landing-page.edit');
            Route::put('products/{product}/landing-page', [ProductLandingPageController::class, 'update'])->name('products.landing-page.update');

            // Size Charts
            Route::get('size-charts', [SizeChartController::class, 'index'])->name('size-charts.index');
            Route::post('size-charts', [SizeChartController::class, 'update'])->name('size-charts.update');

            // Upcoming Releases Binding
            Route::get('upcoming-products', [UpcomingProductController::class, 'index'])->name('upcoming-products.index');
            Route::post('upcoming-products', [UpcomingProductController::class, 'update'])->name('upcoming-products.update');
        });

        Route::middleware('permission:view-reviews|manage-homepage-settings,admin')->group(function () {
            Route::get('testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
            Route::post('testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
            Route::put('testimonials/{id}', [TestimonialController::class, 'update'])->name('testimonials.update');
            Route::delete('testimonials/{id}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');
        });

        Route::middleware('permission:view-orders|edit-orders|delete-orders,admin')->group(function () {
            Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
            Route::get('orders/bulk-print', [AdminOrderController::class, 'bulkPrint'])->name('orders.bulk-print');
            Route::post('orders/send-steadfast', [AdminOrderController::class, 'sendToSteadfast'])->name('orders.send-steadfast');
            Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
            Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
            Route::patch('orders/{order}/cancel-request', [AdminOrderController::class, 'resolveCancelRequest'])->name('orders.cancel-request');
            Route::patch('orders/{order}/toggle-fraud', [AdminOrderController::class, 'toggleFraud'])->name('orders.toggle-fraud');
            Route::post('orders/{order}/block-ip', [AdminOrderController::class, 'blockIp'])->name('orders.block-ip');
            Route::post('orders/{order}/unblock-ip', [AdminOrderController::class, 'unblockIp'])->name('orders.unblock-ip');
            Route::get('orders/{order}/fraud-check', [AdminOrderController::class, 'fraudCheck'])->name('orders.fraud-check');
            Route::get('orders-check-phone', [AdminOrderController::class, 'checkPhoneRisk'])->name('orders.check-phone');
            Route::delete('orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
        });

        Route::middleware('permission:view-coupons|create-coupons|edit-coupons|delete-coupons,admin')->group(function () {
            Route::resource('coupons', AdminCouponController::class);
        });

        Route::middleware('permission:view-reviews|delete-reviews,admin')->group(function () {
            Route::resource('reviews', App\Http\Controllers\Admin\ReviewController::class)->only(['index', 'destroy']);
        });

        Route::middleware('permission:view-blogs|create-blogs|edit-blogs|delete-blogs,admin')->group(function () {
            Route::resource('blog-posts', BlogPostController::class);
        });

        Route::middleware('permission:view-reports,admin')->group(function () {
            Route::get('reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
            Route::get('reports/stock', [ReportController::class, 'stock'])->name('reports.stock');
        });

        Route::middleware('permission:view-attributes|create-attributes|edit-attributes|delete-attributes,admin')->group(function () {
            Route::get('attribute-values', [AdminAttributeValueController::class, 'globalIndex'])->name('attribute-values.index');
            Route::resource('attributes', AdminAttributeController::class);
            Route::resource('attributes.values', AdminAttributeValueController::class);
        });

        Route::middleware('permission:view-roles|create-roles|edit-roles|delete-roles,admin')->group(function () {
            Route::resource('roles', AdminRoleController::class);
        });

        Route::middleware('permission:view-pages|edit-pages,admin')->group(function () {
            Route::resource('pages', AdminPageController::class)->only(['index', 'edit', 'update']);
        });

        Route::middleware('permission:view-permissions|create-permissions,admin')->group(function () {
            Route::get('permissions', [AdminRoleController::class, 'permissionsIndex'])->name('permissions.index');
            Route::post('permissions', [AdminRoleController::class, 'storePermission'])->name('permissions.store');
        });

        Route::middleware('permission:view-staffs|create-staffs|edit-staffs|delete-staffs,admin')->group(function () {
            Route::redirect('users', 'users/admins');
            Route::get('users/admins', [AdminUserController::class, 'adminsIndex'])->name('users.admins');
            Route::get('users/admins/create', [AdminUserController::class, 'createAdmin'])->name('users.admins.create');
            Route::post('users/admins', [AdminUserController::class, 'storeAdmin'])->name('users.admins.store');
            Route::get('users/admins/{id}/edit', [AdminUserController::class, 'editAdmin'])->name('users.admins.edit');
            Route::put('users/admins/{id}', [AdminUserController::class, 'updateAdmin'])->name('users.admins.update');
        });

        Route::middleware('permission:view-customers|create-customers|edit-customers|delete-customers,admin')->group(function () {
            Route::get('users/staff', [AdminUserController::class, 'staffIndex'])->name('users.staff');
            Route::get('users/create', [AdminUserController::class, 'create'])->name('users.create');
            Route::post('users', [AdminUserController::class, 'store'])->name('users.store');
            Route::get('users/{type}/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
            Route::put('users/{type}/{id}', [AdminUserController::class, 'update'])->name('users.update');
            Route::delete('users/{type}/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        });

        Route::middleware('permission:view-activitylogs,admin')->group(function () {
            Route::get('activity-logs', [AdminActivityLogController::class, 'index'])->name('activity-logs.index');
        });
    });
});

// Clear cache route for live server
Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');

    return 'All cache cleared successfully!';
});
