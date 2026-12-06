@extends('layouts.backend.app')

@section('title', 'Meta Pixel, CAPI & BizMation API')

@section('content')
@php $adminEmail = Auth::guard('admin')->user()->email; @endphp
<div class="container-fluid px-0 pb-5">
    <!-- Executive Header -->
    <div class="dash-topbar d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Meta Pixel, CAPI &amp; BizMation API</h4>
            <p class="text-muted small mb-0">Configure Meta tracking, GTM Data Layer, and BizMation Order &amp; Incomplete/Failed Order sync.</p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="submit" form="marketingSettingsForm" formaction="{{ route('admin.marketing.settings.test-capi') }}" class="btn btn-sm fw-bold px-3 py-2 text-white" style="background-color:#7c3aed; border-color:#7c3aed;">
                <i class="bi bi-lightning-charge-fill"></i> Test Meta CAPI
            </button>
            <button type="submit" form="marketingSettingsForm" formaction="{{ route('admin.marketing.settings.test-bizmation') }}" class="btn btn-sm btn-success fw-bold px-3 py-2">
                <i class="bi bi-box-seam"></i> Test BizMation API
            </button>
            <div class="dropdown ms-1">
                <a href="#" class="user-chip dropdown-toggle" data-bs-toggle="dropdown">
                    <img src="https://placehold.co/32x32/0f172a/fff?text={{ strtoupper(substr($adminEmail, 0, 1)) }}" class="rounded-circle" alt="Admin">
                    <span>
                        <span class="name d-block">{{ $adminEmail }}</span>
                        <span class="role">Administrator</span>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-globe me-2"></i>Visit Site</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4 fw-semibold">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <ul class="mb-0 ps-3 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Meta Test Result -->
    @if(session('meta_test_result'))
        @php $testResult = session('meta_test_result'); @endphp
        <div class="alert {{ ($testResult['success'] ?? false) ? 'alert-success' : 'alert-danger' }} border-0 shadow-sm mb-4">
            <h6 class="fw-bold mb-1">
                {{ ($testResult['success'] ?? false) ? '✅ Meta Server Event Received!' : '❌ Meta CAPI Test Failed' }}
            </h6>
            <div class="small font-monospace">
                {{ $testResult['message'] ?? ('Event ID: ' . ($testResult['event_id'] ?? '')) }}
            </div>
        </div>
    @endif

    <!-- BizMation Test Result -->
    @if(session('biz_test_result'))
        @php $bizTestResult = session('biz_test_result'); @endphp
        <div class="alert {{ ($bizTestResult['success'] ?? false) ? 'alert-success' : 'alert-danger' }} border-0 shadow-sm mb-4">
            <h6 class="fw-bold mb-1">
                {{ ($bizTestResult['success'] ?? false) ? '✅ BizMation Failed Order Sync Successful!' : '❌ BizMation API Test Failed' }}
            </h6>
            <div class="small font-monospace text-break">
                {{ json_encode($bizTestResult['response'] ?? $bizTestResult['details'] ?? $bizTestResult['message']) }}
            </div>
        </div>
    @endif

    <form id="marketingSettingsForm" method="POST" action="{{ route('admin.marketing.settings.update') }}">
        @csrf

        <!-- SECTION 1: BIZMATION ORDER & FAILED ORDER API -->
        <div class="stat-card mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between border-bottom pb-3 mb-4 gap-2">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-box-seam text-success me-2"></i>BizMation CRM &amp; Order Sync</h5>
                    <p class="text-muted small mb-0">Automatically sends confirmed orders and real-time incomplete/failed orders when a phone number is entered.</p>
                </div>
                <div class="form-check form-switch m-0">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_bizmation_enabled" name="is_bizmation_enabled" value="1" {{ old('is_bizmation_enabled', $settings->is_bizmation_enabled) ? 'checked' : '' }}>
                    <label class="form-check-label fw-bold small" for="is_bizmation_enabled">Enable BizMation</label>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="bizmation_inventory_id" class="form-label fw-bold small">BizMation Inventory ID (Store / User ID)</label>
                    <input type="text" id="bizmation_inventory_id" name="bizmation_inventory_id" value="{{ old('bizmation_inventory_id', $settings->bizmation_inventory_id) }}" placeholder="e.g. 23303" class="form-control">
                </div>
                <div class="col-md-6">
                    <label for="bizmation_check_duplicate" class="form-label fw-bold small">Check Duplicate Order</label>
                    <select id="bizmation_check_duplicate" name="bizmation_check_duplicate" class="form-select">
                        <option value="No" {{ old('bizmation_check_duplicate', $settings->bizmation_check_duplicate) === 'No' ? 'selected' : '' }}>No (Allow multiple orders)</option>
                        <option value="Yes" {{ old('bizmation_check_duplicate', $settings->bizmation_check_duplicate) === 'Yes' ? 'selected' : '' }}>Yes (Block duplicate orders)</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="bizmation_token" class="form-label fw-bold small">BizMation Bearer Access Token</label>
                <textarea id="bizmation_token" name="bizmation_token" rows="3" placeholder="Paste your BizMation API Access Token here..." class="form-control font-monospace small">{{ old('bizmation_token', $settings->bizmation_token) }}</textarea>
            </div>
        </div>

        <!-- SECTION 2: META PIXEL, CAPI & GTM -->
        <div class="stat-card">
            <h5 class="fw-bold text-dark border-bottom pb-3 mb-4"><i class="bi bi-bar-chart-line text-primary me-2"></i>Meta Pixel, Server CAPI &amp; Data Layer</h5>

            <div class="row g-3 pb-4 mb-4 border-bottom">
                <div class="col-md-4">
                    <label class="d-flex align-items-center p-3 bg-light rounded border cursor-pointer w-100">
                        <input type="checkbox" name="is_pixel_enabled" value="1" class="form-check-input mt-0 me-3" {{ old('is_pixel_enabled', $settings->is_pixel_enabled) ? 'checked' : '' }}>
                        <span>
                            <strong class="d-block small text-dark">Browser Pixel</strong>
                            <span class="text-muted" style="font-size:11px;">Client-side fbq()</span>
                        </span>
                    </label>
                </div>
                <div class="col-md-4">
                    <label class="d-flex align-items-center p-3 bg-light rounded border cursor-pointer w-100">
                        <input type="checkbox" name="is_capi_enabled" value="1" class="form-check-input mt-0 me-3" {{ old('is_capi_enabled', $settings->is_capi_enabled) ? 'checked' : '' }}>
                        <span>
                            <strong class="d-block small text-dark">Server CAPI</strong>
                            <span class="text-muted" style="font-size:11px;">Conversion API v21.0</span>
                        </span>
                    </label>
                </div>
                <div class="col-md-4">
                    <label class="d-flex align-items-center p-3 bg-light rounded border cursor-pointer w-100">
                        <input type="checkbox" name="is_datalayer_enabled" value="1" class="form-check-input mt-0 me-3" {{ old('is_datalayer_enabled', $settings->is_datalayer_enabled) ? 'checked' : '' }}>
                        <span>
                            <strong class="d-block small text-dark">GTM DataLayer</strong>
                            <span class="text-muted" style="font-size:11px;">window.dataLayer</span>
                        </span>
                    </label>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="pixel_id" class="form-label fw-bold small">Meta Pixel ID</label>
                    <input type="text" id="pixel_id" name="pixel_id" value="{{ old('pixel_id', $settings->pixel_id) }}" placeholder="e.g. 1713374416984120" class="form-control">
                </div>
                <div class="col-md-6">
                    <label for="test_event_code" class="form-label fw-bold small">Test Event Code (Optional)</label>
                    <input type="text" id="test_event_code" name="test_event_code" value="{{ old('test_event_code', $settings->test_event_code) }}" placeholder="e.g. TEST48291" class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label for="capi_token" class="form-label fw-bold small">Conversion API (CAPI) Access Token</label>
                <textarea id="capi_token" name="capi_token" rows="3" placeholder="EAA..." class="form-control font-monospace small">{{ old('capi_token', $settings->capi_token) }}</textarea>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="gtm_id" class="form-label fw-bold small">Google Tag Manager (GTM) ID (Optional)</label>
                    <input type="text" id="gtm_id" name="gtm_id" value="{{ old('gtm_id', $settings->gtm_id) }}" placeholder="e.g. GTM-XXXXXXX" class="form-control">
                </div>
            </div>

            <div class="pt-3 border-top d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4 py-2 fw-bold">
                    <i class="bi bi-save"></i> Save All Settings
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
