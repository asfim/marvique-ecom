@extends('layouts.backend.app')

@section('title', 'Upcoming Products')

@section('content')
@php
    $adminEmail = Auth::guard('admin')->user()->email;
@endphp

<div class="dash-topbar d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Upcoming Releases &amp; Drop Carousel</h4>
        <p class="text-muted small mb-0">Select &amp; order which products appear in the live Upcoming Releases carousel on the homepage.</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('admin.settings.homepage', ['tab' => 'drop_config']) }}" class="dash-action-link">
            <i class="bi bi-sliders"></i> Drop Banner Settings
        </a>
        <a href="{{ route('home') }}" target="_blank" class="dash-action-link">
            <i class="bi bi-box-arrow-up-right"></i> Preview Home
        </a>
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
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Currently Bound Preview Strip --}}
<div class="stat-card mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h6 class="fw-bold text-dark mb-1"><i class="bi bi-stars text-danger me-1"></i>Currently Bound to Upcoming Releases</h6>
            <p class="text-muted small mb-0">
                @if($boundProducts->isNotEmpty())
                    Showing <strong>{{ $boundProducts->count() }}</strong> manually bound {{ \Illuminate\Support\Str::plural('product', $boundProducts->count()) }} in the live left-to-right carousel.
                @else
                    No custom products bound yet — automatically showing your latest active arrivals. Select products below to bind them!
                @endif
            </p>
        </div>
        <span class="badge bg-dark px-3 py-2">{{ $boundProducts->count() }} Bound</span>
    </div>

    @if($boundProducts->isNotEmpty())
        <div class="row g-3">
            @foreach($boundProducts as $bIdx => $bProd)
                <div class="col-6 col-sm-4 col-md-2">
                    <div class="border rounded-3 p-2 bg-dark text-white h-100 position-relative">
                        <span class="badge bg-danger position-absolute top-0 start-0 m-2">#{{ $bIdx + 1 }}</span>
                        <div class="rounded-2 overflow-hidden bg-secondary bg-opacity-25 mb-2" style="aspect-ratio: 1 / 1;">
                            <img src="{{ $bProd->primary_image_url }}" alt="{{ $bProd->name }}" class="w-100 h-100 object-fit-cover">
                        </div>
                        <div class="small fw-semibold text-truncate" title="{{ $bProd->name }}">{{ $bProd->name }}</div>
                        <div class="text-danger small fw-bold">৳{{ number_format($bProd->effective_price, 0) }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Bind & Order Products Form --}}
<form method="POST" action="{{ route('admin.upcoming-products.update') }}" class="stat-card">
    @csrf

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
        <div>
            <h5 class="fw-bold text-dark mb-1">Select &amp; Order Products</h5>
            <p class="text-muted small mb-0">Tick the products you want in Upcoming Releases (recommended: 5 products) and set optional display order (1, 2, 3...).</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <input type="search" id="upcomingSearchInput" class="form-control form-control-sm" placeholder="Search products..." style="min-width: 220px;">
            <button type="submit" class="btn btn-primary btn-sm px-3 text-nowrap">
                <i class="bi bi-save me-1"></i> Save Upcoming Binding
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="upcomingProductsTable">
            <thead>
                <tr>
                    <th style="width: 54px;">Bind</th>
                    <th style="width: 90px;">Order</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $prod)
                    @php
                        $boundPos = array_search($prod->id, $boundIds, true);
                        $isChecked = $boundPos !== false;
                    @endphp
                    <tr class="upcoming-row" data-search="{{ strtolower($prod->name . ' ' . ($prod->category?->name ?? '') . ' ' . $prod->sku) }}">
                        <td>
                            <div class="form-check m-0">
                                <input
                                    class="form-check-input upcoming-check"
                                    type="checkbox"
                                    name="product_ids[]"
                                    value="{{ $prod->id }}"
                                    id="up_prod_{{ $prod->id }}"
                                    {{ $isChecked ? 'checked' : '' }}
                                >
                            </div>
                        </td>
                        <td>
                            <input
                                type="number"
                                min="1"
                                name="order[{{ $prod->id }}]"
                                class="form-control form-control-sm"
                                value="{{ $isChecked ? ($boundPos + 1) : '' }}"
                                placeholder="#"
                            >
                        </td>
                        <td>
                            <label for="up_prod_{{ $prod->id }}" class="d-flex align-items-center gap-3 mb-0 cursor-pointer">
                                <img src="{{ $prod->primary_image_url }}" alt="{{ $prod->name }}" class="rounded-2 border object-fit-cover" style="width: 46px; height: 46px;">
                                <div>
                                    <div class="fw-semibold text-dark">{{ $prod->name }}</div>
                                    <div class="text-muted small">SKU: {{ $prod->sku ?? 'N/A' }}</div>
                                </div>
                            </label>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $prod->category?->name ?? 'General' }}</span></td>
                        <td class="fw-bold text-dark">৳{{ number_format($prod->effective_price, 0) }}</td>
                        <td>
                            @if($prod->is_new_arrival)
                                <span class="badge bg-danger-subtle text-danger">New Arrival</span>
                            @endif
                            @if($prod->is_featured)
                                <span class="badge bg-primary-subtle text-primary">Featured</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No active products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-end mt-4">
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-save me-1"></i> Save Upcoming Binding
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('upcomingSearchInput');
    const rows = document.querySelectorAll('.upcoming-row');
    if (searchInput && rows.length) {
        searchInput.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            rows.forEach(function (row) {
                const hay = row.dataset.search || '';
                row.style.display = !q || hay.includes(q) ? '' : 'none';
            });
        });
    }
});
</script>
@endpush
