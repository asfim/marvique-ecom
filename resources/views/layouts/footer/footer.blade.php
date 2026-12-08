@php
    $companySettings = \App\Models\HomepageSetting::get('company_settings', []);
    $siteName = $companySettings['site_name'] ?? 'Marvique';
    $footerPages = \App\Models\Page::query()->orderBy('id')->get(['slug', 'title']);
    $socialLinks = array_filter(\Illuminate\Support\Arr::only($companySettings, [
        'facebook', 'instagram', 'youtube', 'twitter', 'linkedin', 'pinterest',
    ]));
    $whatsappNumber = preg_replace('/\D+/', '', $companySettings['whatsapp'] ?? '');
@endphp
<footer @class(['mv-footer', 'mv-footer--flush' => request()->routeIs('home', 'blogs.*', 'contact', 'user.dashboard', 'user.orders.*', 'user.cancel-requests', 'user.profile.*')])>
    <div class="mv-footer-grid-overlay" aria-hidden="true"></div>

    <div class="mv-footer-inner">
        <div class="mv-footer-brand">
            <a href="{{ url('/') }}" class="mv-footer-logo">{{ $siteName }}<span>.</span></a>
            <p class="mv-footer-tagline">Wear your attitude. Premium quality, delivered across Bangladesh.</p>

            @if($socialLinks || $whatsappNumber)
                <div class="mv-footer-social">
                    @foreach($socialLinks as $network => $url)
                        <a href="{{ \Illuminate\Support\Str::startsWith($url, ['http://', 'https://']) ? $url : 'https://' . $url }}" target="_blank" rel="noopener">{{ ucfirst($network) }}</a>
                    @endforeach
                    @if($whatsappNumber)
                        <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener">WhatsApp</a>
                    @endif
                </div>
            @endif
        </div>

        <nav aria-label="Shop">
            <h3 class="mv-footer-title">Shop</h3>
            <ul class="mv-footer-links">
                <li><a href="{{ route('shop') }}">All Products</a></li>
                <li><a href="{{ route('categories.index') }}">Categories</a></li>
                <li><a href="{{ route('flash-sale') }}">Flash Sale</a></li>
                <li><a href="{{ route('blogs.index') }}">Blog</a></li>
            </ul>
        </nav>

        <nav aria-label="Help">
            <h3 class="mv-footer-title">Help</h3>
            <ul class="mv-footer-links">
                <li><a href="{{ route('contact') }}">Contact Us</a></li>
                @foreach($footerPages as $footerPage)
                    <li><a href="{{ route('page.show', $footerPage->slug) }}">{{ $footerPage->title }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div>
            <h3 class="mv-footer-title">Get in Touch</h3>
            <ul class="mv-footer-links">
                @if(!empty($companySettings['phone']))
                    <li><a href="tel:{{ $companySettings['phone'] }}">{{ $companySettings['phone'] }}</a></li>
                @endif
                @if(!empty($companySettings['email']))
                    <li><a href="mailto:{{ $companySettings['email'] }}">{{ $companySettings['email'] }}</a></li>
                @endif
                @if(!empty($companySettings['address']))
                    <li>{{ $companySettings['address'] }}</li>
                @endif
            </ul>
            <a href="{{ route('shop') }}" class="mv-footer-cta">Shop Collection &rarr;</a>
        </div>
    </div>

    <div class="mv-footer-bottom">
        <p>&copy; {{ date('Y') }} <span>{{ $siteName }}</span>. All rights reserved.</p>
        <p>Cash on Delivery &middot; Nationwide Shipping</p>
    </div>
</footer>
