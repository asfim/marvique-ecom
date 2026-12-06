@php
    $companySettings = \App\Models\HomepageSetting::get('company_settings', []);
    $siteName = $companySettings['site_name'] ?? 'Marvique';
@endphp
<footer class="site-footer-brand text-center py-8 mt-12">
    <p class="text-xs uppercase tracking-[0.18em] text-neutral-300">&copy; {{ date('Y') }} <span style="color:#ED1B24;font-weight:700;">{{ $siteName }}</span>. All rights reserved.</p>
</footer>
