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
    @endphp
    <title>@hasSection('title')@yield('title') — @endif{{ $siteName }}</title>
    <link rel="icon" type="image/png" href="{{ $favicon }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/tailwind.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/custom.css') }}?v={{ filemtime(public_path('frontend/css/custom.css')) }}">
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">

    @include('layouts.header.header')

    <main class="min-h-screen">
        @yield('content')
    </main>

    @include('layouts.footer.footer')

    <script>
        window.STOREFRONT_CONFIG = {
            csrfToken: @json(csrf_token()),
            searchUrl: @json(route('products.search-api')),
            cartUrl: @json(route('cart')),
            checkoutUrl: @json(route('checkout')),
            shopUrl: @json(route('shop')),
            orderStoreUrl: @json(route('order.store')),
            couponApplyUrl: @json(route('coupon.apply'))
        };
    </script>
    <script src="{{ asset('frontend/js/storefront.js') }}?v={{ filemtime(public_path('frontend/js/storefront.js')) }}"></script>
    @stack('scripts')
</body>
</html>
