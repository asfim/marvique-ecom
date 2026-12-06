@php
    $companySettings = \App\Models\HomepageSetting::get('company_settings', []);
    $siteName = $companySettings['site_name'] ?? 'Marvique';
@endphp
<footer class="bg-gray-800 text-white text-center py-6 mt-12">
    <p class="text-sm">&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</p>
</footer>
