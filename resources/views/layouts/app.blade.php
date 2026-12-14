<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $companySettings = \App\Models\HomepageSetting::get('company_settings', []);
        $siteName = $companySettings['site_name'] ?? 'Marvique';
        $favicon = !empty($companySettings['favicon'])
            ? asset('storage/' . $companySettings['favicon'])
            : asset('frontend/images/fab-marvique.jpeg');

        $mktSettings = \App\Models\MarketingSetting::current();
        $pixelId = trim((string) ($mktSettings->pixel_id ?? ''));
        $gtmId = trim((string) ($mktSettings->gtm_id ?? ''));
        $pixelEnabled = (bool) ($mktSettings->is_pixel_enabled ?? true);
        $capiEnabled = (bool) ($mktSettings->is_capi_enabled ?? true);
        $dlEnabled = (bool) ($mktSettings->is_datalayer_enabled ?? true);
        $bizEnabled = (bool) ($mktSettings->is_bizmation_enabled ?? true)
            && !empty($mktSettings->bizmation_token)
            && !empty($mktSettings->bizmation_inventory_id);
        $bizUid = \App\Services\BizmationService::getBrowserUid();
    @endphp
    <title>@hasSection('title')@yield('title') — @endif{{ $siteName }}</title>
    <link rel="icon" type="image/png" href="{{ $favicon }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,700;0,800;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/css/tailwind.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/custom.css') }}?v={{ filemtime(public_path('frontend/css/custom.css')) }}">

    @if($dlEnabled && $gtmId !== '')
        <!-- Google Tag Manager -->
        <script>
            window.dataLayer = window.dataLayer || [];
            (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
            new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
            })(window,document,'script','dataLayer',@js($gtmId));
        </script>
    @endif

    @stack('styles')
</head>
<body class="font-sans antialiased mv-dark-body">

    @if($dlEnabled && $gtmId !== '')
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ urlencode($gtmId) }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    @include('layouts.header.header')

    <main class="min-h-screen">
        @yield('content')
    </main>

    @include('layouts.footer.footer')

    <script>
        window.dataLayer = window.dataLayer || [];
        window.STOREFRONT_CONFIG = {
            csrfToken: @json(csrf_token()),
            searchUrl: @json(route('products.search-api')),
            cartUrl: @json(route('cart')),
            checkoutUrl: @json(route('checkout')),
            shopUrl: @json(route('shop')),
            orderStoreUrl: @json(route('order.store')),
            couponApplyUrl: @json(route('coupon.apply')),
            productLocksUrl: @json(route('cart.product-locks')),
            marketing: {
                pixelId: @json($pixelId),
                pixelEnabled: @json($pixelEnabled),
                capiEnabled: @json($capiEnabled),
                dlEnabled: @json($dlEnabled),
                bizEnabled: @json($bizEnabled),
                bizUid: @json($bizUid),
                capiUrl: @json(route('meta.capi.track')),
                bizFailedUrl: @json(route('bizmation.failed.order'))
            }
        };
    </script>
    @stack('tracking')
    <script src="{{ asset('frontend/js/storefront.js') }}?v={{ filemtime(public_path('frontend/js/storefront.js')) }}"></script>
    @stack('scripts')
</body>
</html>
