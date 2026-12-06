# Marketing Settings Full System (Meta Pixel + CAPI + GTM DataLayer + BizMation + UTM)

Complete drop-in Laravel + Livewire module extracted from `/admin/marketing-settings` and all its connected services, routes, migrations, middleware, and storefront tracking engines.

## Included Components

```text
marketing-settings-system/
├── app/
│   ├── Http/Middleware/
│   │   └── TrackUtmTags.php                        # Captures utm_source, utm_medium, utm_campaign, utm_content into session
│   ├── Livewire/Admin/
│   │   ├── Marketing/MarketingSettings.php         # /admin/marketing-settings Livewire component (save + Test Meta CAPI + Test BizMation)
│   │   └── MarketingData.php                       # /admin/marketing-data UTM campaign orders report
│   ├── Models/
│   │   └── MarketingSetting.php                    # Eloquent model with MarketingSetting::current() helper
│   └── Services/
│       ├── MetaCapiService.php                     # Meta Graph v21.0 Server-Side CAPI, SHA-256 user_data, BD phone normalization, guest memory
│       └── BizmationService.php                    # BizMation Create Order + Real-time Failed/Incomplete Order sync + Browser UID
├── database/migrations/
│   ├── 2026_11_11_160413_create_marketing_settings_table.php
│   ├── 2026_11_11_182711_add_bizmation_fields_to_marketing_settings_table.php
│   └── 2026_11_19_133616_add_utm_to_orders_table.php
├── resources/views/livewire/admin/
│   ├── marketing/marketing-settings.blade.php      # Admin UI for Meta Pixel, CAPI, GTM & BizMation
│   └── marketing-data.blade.php                    # Admin UI for UTM Campaign Data table
├── routes/
│   └── marketing-routes.php                        # All 4 routes (/admin/marketing-settings, /admin/marketing-data, /meta-capi/track, /bizmation/failed-order)
└── frontend-tracking-snippets/
    ├── 01-home-tracking.blade.php                  # Home: PageView + AddToCart
    ├── 02-shop-tracking.blade.php                  # Shop: PageView + ViewCategory + AddToCart
    ├── 03-category-tracking.blade.php              # Category: PageView + ViewCategory + AddToCart
    ├── 04-product-details-tracking.blade.php       # Product: PageView + ViewContent + AddToCart + BuyNow
    ├── 05-cart-tracking.blade.php                  # Cart: PageView + ViewCart + AddToCart (+) + remove_from_cart
    ├── 06-checkout-tracking.blade.php              # Checkout: PageView + InitiateCheckout + AddPaymentInfo + BizMation Failed Order + Auto Error Scroll
    ├── 07-order-success-tracking.blade.php         # Thank You: PageView + Deduplicated Purchase + Advanced Matching
    └── 08-checkout-backend-hook.php                # Checkout backend hooks (UID, BD phone normalization, UTM save, BizmationService::sendCreateOrder)
```

## Installation Steps (Target Laravel Project)

### 1. Copy Core Files
Copy `app/`, `database/migrations/`, and `resources/views/` from this folder into the matching directories of your target Laravel project.

### 2. Run Migrations
```bash
php artisan migrate
```
*(Note: `2026_11_19_133616_add_utm_to_orders_table.php` adds `utm_source`, `utm_medium`, `utm_campaign`, `utm_content` to the `orders` table. If your `orders` table doesn't have an `order_notes` column, remove `->after('order_notes')` before migrating, and add those 4 columns to `$fillable` in `App\Models\Order`.)*

### 3. Register Routes
Copy the routes from `routes/marketing-routes.php` into your `routes/web.php`.
- Update the `/admin` middleware (`['auth', 'role:admin']`) if your admin panel uses a different guard/middleware.
- In `/bizmation/failed-order`, replace `\App\Services\CartService::getCartItems()` with your project's cart helper if it uses a different class.

### 4. Register UTM Middleware (`bootstrap/app.php`)
In Laravel 11/12/13 `bootstrap/app.php`:
```php
$middleware->web(append: [
    \App\Http\Middleware\TrackUtmTags::class,
]);
```

### 5. Add Sidebar Link in Your Admin Layout
```blade
<a href="{{ route('admin.marketing.settings') }}"
   class="flex items-center px-6 py-3 {{ request()->routeIs('admin.marketing.settings') ? 'bg-gray-800 text-white border-l-4 border-blue-500' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} transition">
    <span class="ml-3 font-medium">Meta Pixel & CAPI</span>
</a>
```
*(In `MarketingSettings.php` and `MarketingData.php`, update `->layout('layouts.admin')` if your target project uses a different admin layout path.)*

### 6. Hook Storefront Tracking & Checkout Sync
- Paste the relevant Blade snippets from `frontend-tracking-snippets/01` through `07` into your storefront views.
- Add the hooks from `frontend-tracking-snippets/08-checkout-backend-hook.php` to your Checkout submit handler so confirmed orders push to BizMation and save UTM tags.

### 7. Test From Admin Panel
Visit `/admin/marketing-settings`, enter your **Meta Pixel ID**, **CAPI Access Token**, **Test Event Code**, and **BizMation Token + Inventory ID**, then click:
- **⚡ Test Meta CAPI** to verify server-side event delivery
- **📦 Test BizMation API** to verify failed-order CRM sync
