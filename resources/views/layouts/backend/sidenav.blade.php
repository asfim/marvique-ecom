@php
    $companySettings = \App\Models\HomepageSetting::get('company_settings', []);
    $companyName = $companySettings['site_name'] ?? $companySettings['name'] ?? 'eCommerce';
    $companyLogo = $companySettings['logo'] ?? null;

    $isProductsOpen = request()->routeIs([
        'admin.products.*',
        'admin.categories.*',
        'admin.sub-categories.*',
        'admin.brands.*',
        'admin.attributes.*',
        'admin.attribute-values.*',
    ]);
    $isReportsOpen = request()->routeIs('admin.reports.*');
    $isStaffOpen = request()->routeIs([
        'admin.users.*',
        'admin.roles.*',
        'admin.permissions.*',
        'admin.activity-logs.*',
    ]);
@endphp

<!-- Sidebar -->
<aside class="sidebar">
    <div class="brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link text-decoration-none">
            @if ($companyLogo)
                <img src="{{ asset('storage/' . $companyLogo) }}" alt="{{ $companyName }}" class="brand-logo-img">
            @else
                <span class="brand-logo-badge">{{ strtoupper(substr($companyName, 0, 1)) }}</span>
            @endif
            <div class="brand-meta">
                <span class="brand-name">{{ $companyName }}</span>
                <span class="brand-sub">Admin Console</span>
            </div>
        </a>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Overview</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        @canany(['view-products', 'view-categories', 'view-brands', 'view-attributes'])
            <div class="nav-section-label">Catalog</div>
            <a href="#productsSubmenu"
               data-bs-toggle="collapse"
               data-bs-target="#productsSubmenu"
               aria-expanded="{{ $isProductsOpen ? 'true' : 'false' }}"
               class="nav-link-item nav-parent {{ $isProductsOpen ? 'parent-active' : '' }}">
                <i class="bi bi-box-seam-fill"></i>
                <span>Products</span>
                <i class="bi bi-chevron-right nav-chevron"></i>
            </a>
            <div class="collapse nav-submenu {{ $isProductsOpen ? 'show' : '' }}" id="productsSubmenu">
                @can('view-products')
                    <a href="{{ route('admin.products.index') }}" class="nav-sub-item {{ request()->routeIs('admin.products.index', 'admin.products.edit', 'admin.products.show') ? 'active' : '' }}">
                        <i class="bi bi-grid"></i> All Products
                    </a>
                    @can('create-products')
                        <a href="{{ route('admin.products.create') }}" class="nav-sub-item {{ request()->routeIs('admin.products.create') ? 'active' : '' }}">
                            <i class="bi bi-plus-circle"></i> Add Product
                        </a>
                    @endcan
                @endcan
                @can('view-categories')
                    <a href="{{ route('admin.categories.index') }}" class="nav-sub-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="bi bi-tags"></i> Categories
                    </a>
                    <a href="{{ route('admin.sub-categories.index') }}" class="nav-sub-item {{ request()->routeIs('admin.sub-categories.*') ? 'active' : '' }}">
                        <i class="bi bi-diagram-3"></i> Sub Categories
                    </a>
                @endcan
                @can('view-brands')
                    <a href="{{ route('admin.brands.index') }}" class="nav-sub-item {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
                        <i class="bi bi-award"></i> Brands
                    </a>
                @endcan
                @can('view-attributes')
                    <a href="{{ route('admin.attributes.index') }}" class="nav-sub-item {{ request()->routeIs('admin.attributes.index', 'admin.attributes.create', 'admin.attributes.edit') ? 'active' : '' }}">
                        <i class="bi bi-palette"></i> Attributes
                    </a>
                    <a href="{{ route('admin.attribute-values.index') }}" class="nav-sub-item {{ request()->routeIs('admin.attribute-values.index', 'admin.attributes.values.*') ? 'active' : '' }}">
                        <i class="bi bi-list-ul"></i> Attribute Values
                    </a>
                @endcan
            </div>
            @can('view-products')
                <a href="{{ route('admin.size-charts.index') }}" class="nav-link-item {{ request()->routeIs('admin.size-charts.*') ? 'active' : '' }}">
                    <i class="bi bi-rulers"></i>
                    <span>Size Charts</span>
                </a>
                <a href="{{ route('admin.upcoming-products.index') }}" class="nav-link-item {{ request()->routeIs('admin.upcoming-products.*') ? 'active' : '' }}">
                    <i class="bi bi-stars"></i>
                    <span>Upcoming Products</span>
                </a>
            @endcan
        @endcanany

        @canany(['view-orders', 'view-coupons', 'view-reviews', 'view-blogs', 'view-pages', 'view-reports'])
            <div class="nav-section-label">Sales &amp; Content</div>
            @can('view-orders')
                <a href="{{ route('admin.orders.index') }}" class="nav-link-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt-cutoff"></i>
                    <span>Orders</span>
                </a>
            @endcan
            @can('view-coupons')
                <a href="{{ route('admin.coupons.index') }}" class="nav-link-item {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                    <i class="bi bi-ticket-perforated-fill"></i>
                    <span>Coupons</span>
                </a>
            @endcan
            @can('view-reviews')
                <a href="{{ route('admin.reviews.index') }}" class="nav-link-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                    <i class="bi bi-star-fill"></i>
                    <span>Reviews</span>
                </a>
                <a href="{{ route('admin.testimonials.index') }}" class="nav-link-item {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-square-quote-fill"></i>
                    <span>Testimonial</span>
                </a>
            @endcan
            @can('view-blogs')
                <a href="{{ route('admin.blog-posts.index') }}" class="nav-link-item {{ request()->routeIs('admin.blog-posts.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-richtext"></i>
                    <span>Blog Posts</span>
                </a>
            @endcan
            @can('view-pages')
                <a href="{{ route('admin.pages.index') }}" class="nav-link-item {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text-fill"></i>
                    <span>Pages</span>
                </a>
            @endcan
            @can('view-reports')
                <a href="#reportsSubmenu"
                   data-bs-toggle="collapse"
                   data-bs-target="#reportsSubmenu"
                   aria-expanded="{{ $isReportsOpen ? 'true' : 'false' }}"
                   class="nav-link-item nav-parent {{ $isReportsOpen ? 'parent-active' : '' }}">
                    <i class="bi bi-bar-chart-line-fill"></i>
                    <span>Reports</span>
                    <i class="bi bi-chevron-right nav-chevron"></i>
                </a>
                <div class="collapse nav-submenu {{ $isReportsOpen ? 'show' : '' }}" id="reportsSubmenu">
                    <a href="{{ route('admin.reports.sales') }}" class="nav-sub-item {{ request()->routeIs('admin.reports.sales') ? 'active' : '' }}">
                        <i class="bi bi-graph-up-arrow"></i> Sales Report
                    </a>
                    <a href="{{ route('admin.reports.stock') }}" class="nav-sub-item {{ request()->routeIs('admin.reports.stock') ? 'active' : '' }}">
                        <i class="bi bi-boxes"></i> Stock Report
                    </a>
                </div>
            @endcan
        @endcanany

        @canany(['view-reports', 'manage-company-settings'])
            <div class="nav-section-label">Marketing</div>
            @can('manage-company-settings')
                <a href="{{ route('admin.marketing.settings') }}" class="nav-link-item {{ request()->routeIs('admin.marketing.settings*') ? 'active' : '' }}">
                    <i class="bi bi-bullseye"></i>
                    <span>Meta Pixel &amp; CAPI</span>
                </a>
            @endcan
            <a href="{{ route('admin.marketing-data') }}" class="nav-link-item {{ request()->routeIs('admin.marketing-data') ? 'active' : '' }}">
                <i class="bi bi-megaphone-fill"></i>
                <span>Campaign Data (UTM)</span>
            </a>
        @endcanany

        @canany(['view-staffs', 'view-customers', 'view-roles', 'view-permissions', 'view-activitylogs'])
            <div class="nav-section-label">Team &amp; Access</div>
            <a href="#staffSubmenu"
               data-bs-toggle="collapse"
               data-bs-target="#staffSubmenu"
               aria-expanded="{{ $isStaffOpen ? 'true' : 'false' }}"
               class="nav-link-item nav-parent {{ $isStaffOpen ? 'parent-active' : '' }}">
                <i class="bi bi-shield-lock-fill"></i>
                <span>Staff Management</span>
                <i class="bi bi-chevron-right nav-chevron"></i>
            </a>
            <div class="collapse nav-submenu {{ $isStaffOpen ? 'show' : '' }}" id="staffSubmenu">
                @can('view-staffs')
                    <a href="{{ route('admin.users.admins') }}" class="nav-sub-item {{ request()->routeIs('admin.users.admins') ? 'active' : '' }}">
                        <i class="bi bi-person-badge"></i> Staffs
                    </a>
                @endcan
                @can('view-customers')
                    <a href="{{ route('admin.users.staff') }}" class="nav-sub-item {{ request()->routeIs('admin.users.staff') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> Customers
                    </a>
                @endcan
                @can('view-roles')
                    <a href="{{ route('admin.roles.index') }}" class="nav-sub-item {{ request()->routeIs(['admin.roles.index', 'admin.roles.create', 'admin.roles.edit']) ? 'active' : '' }}">
                        <i class="bi bi-shield-check"></i> Roles
                    </a>
                @endcan
                @can('view-permissions')
                    <a href="{{ route('admin.permissions.index') }}" class="nav-sub-item {{ request()->routeIs('admin.permissions.index') ? 'active' : '' }}">
                        <i class="bi bi-key"></i> Permissions
                    </a>
                @endcan
                @can('view-activitylogs')
                    <a href="{{ route('admin.activity-logs.index') }}" class="nav-sub-item {{ request()->routeIs('admin.activity-logs.index') ? 'active' : '' }}">
                        <i class="bi bi-list-columns-reverse"></i> Activity Logs
                    </a>
                @endcan
            </div>
        @endcanany

        @canany(['manage-homepage-settings', 'manage-company-settings'])
            <div class="nav-section-label">Settings</div>
            @can('manage-homepage-settings')
                <a href="{{ route('admin.settings.homepage') }}" class="nav-link-item {{ request()->routeIs('admin.settings.homepage') ? 'active' : '' }}">
                    <i class="bi bi-house-gear-fill"></i>
                    <span>Homepage Settings</span>
                </a>
            @endcan
            @can('manage-company-settings')
                <a href="{{ route('admin.settings.company') }}" class="nav-link-item {{ request()->routeIs('admin.settings.company') ? 'active' : '' }}">
                    <i class="bi bi-building-gear"></i>
                    <span>Company Settings</span>
                </a>
                <a href="{{ route('admin.settings.courier') }}" class="nav-link-item {{ request()->routeIs('admin.settings.courier') ? 'active' : '' }}">
                    <i class="bi bi-shield-fill-check"></i>
                    <span>Fraud Settings</span>
                </a>
                <a href="{{ route('admin.settings.payment') }}" class="nav-link-item {{ request()->routeIs('admin.settings.payment') ? 'active' : '' }}">
                    <i class="bi bi-credit-card-2-front-fill"></i>
                    <span>Payment Settings</span>
                </a>
                <a href="{{ route('admin.settings.sms') }}" class="nav-link-item {{ request()->routeIs('admin.settings.sms') ? 'active' : '' }}">
                    <i class="bi bi-chat-left-dots-fill"></i>
                    <span>SMS Settings</span>
                </a>
            @endcan
        @endcanany
    </nav>

    <div class="sidebar-footer">
        <a href="{{ route('home') }}" target="_blank" class="sidebar-store-btn">
            <i class="bi bi-box-arrow-up-right"></i>
            <span>View Storefront</span>
        </a>
    </div>
</aside>
