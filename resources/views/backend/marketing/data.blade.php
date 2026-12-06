@extends('layouts.backend.app')

@section('title', 'Marketing & Campaign Data (UTM)')

@section('content')
@php $adminEmail = Auth::guard('admin')->user()->email; @endphp
<div class="container-fluid px-0 pb-5">
    <!-- Executive Header -->
    <div class="dash-topbar d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Marketing &amp; Campaign Data (UTM)</h4>
            <p class="text-muted small mb-0">Orders attributed to UTM campaigns, ad sets, and traffic sources.</p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('admin.marketing.settings') }}" class="dash-action-link">
                <i class="bi bi-sliders"></i> Tracking Settings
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

    <!-- Summary KPI Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="dash-kpi-card">
                <div class="d-flex align-items-start justify-content-between gap-3">
                    <div>
                        <div class="dash-kpi-label">UTM Tracked Orders</div>
                        <div class="dash-kpi-value">{{ number_format((int) ($stats->total_orders ?? 0)) }}</div>
                        <div class="dash-kpi-meta">Attributed checkout conversions</div>
                    </div>
                    <div class="dash-kpi-icon" style="background:#eff6ff; color:#2563eb;">
                        <i class="bi bi-bag-check-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dash-kpi-card">
                <div class="d-flex align-items-start justify-content-between gap-3">
                    <div>
                        <div class="dash-kpi-label">UTM Attributed Revenue</div>
                        <div class="dash-kpi-value" style="color:#059669;">৳{{ number_format((float) ($stats->total_revenue ?? 0), 0) }}</div>
                        <div class="dash-kpi-meta">Gross sales from tracked links</div>
                    </div>
                    <div class="dash-kpi-icon" style="background:#ecfdf5; color:#059669;">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dash-kpi-card">
                <div class="d-flex align-items-start justify-content-between gap-3">
                    <div>
                        <div class="dash-kpi-label">Unique Campaigns</div>
                        <div class="dash-kpi-value" style="color:#7c3aed;">{{ number_format((int) ($stats->unique_campaigns ?? 0)) }}</div>
                        <div class="dash-kpi-meta">Distinct UTM campaign tags</div>
                    </div>
                    <div class="dash-kpi-icon" style="background:#f5f3ff; color:#7c3aed;">
                        <i class="bi bi-megaphone-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="stat-card py-3 mb-4">
        <form method="GET" action="{{ route('admin.marketing-data') }}" class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="fw-bold small text-uppercase text-muted"><i class="bi bi-funnel me-1"></i>Filter Attribution</div>
            <div class="d-flex flex-wrap gap-2">
                <select name="source" class="form-select form-select-sm" style="width: 170px;" onchange="this.form.submit()">
                    <option value="">All Sources</option>
                    @foreach($availableSources as $src => $cnt)
                        <option value="{{ $src }}" {{ $source === $src ? 'selected' : '' }}>{{ ucfirst($src) }} ({{ $cnt }})</option>
                    @endforeach
                </select>
                <input type="text" name="search" value="{{ $search }}" placeholder="Search Campaign, Phone or Invoice..." class="form-control form-control-sm" style="width: 260px;">
                <button type="submit" class="btn btn-primary btn-sm px-3"><i class="bi bi-search"></i> Search</button>
                @if($search !== '' || $source !== '')
                    <a href="{{ route('admin.marketing-data') }}" class="btn btn-light btn-sm px-3"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- UTM Orders Table -->
    <div class="stat-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-uppercase text-muted">
                        <th>Order ID &amp; Date</th>
                        <th>Customer Info</th>
                        <th>Campaign Name</th>
                        <th>Ad Content</th>
                        <th>Source / Medium</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="fw-bold text-decoration-none text-danger">{{ $order->invoice_no }}</a>
                                <div class="small text-muted">{{ $order->created_at?->format('d M Y, h:i A') }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $order->customer_name }}</div>
                                <div class="small text-muted">{{ $order->customer_phone }}</div>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary fw-bold">{{ $order->utm_campaign ?? 'N/A' }}</span>
                            </td>
                            <td class="small text-muted">
                                {{ $order->utm_content ?? 'N/A' }}
                            </td>
                            <td class="small">
                                <span class="fw-semibold text-dark">{{ ucfirst($order->utm_source ?? 'Direct') }}</span>
                                <span class="text-muted"> / {{ $order->utm_medium ?? 'N/A' }}</span>
                            </td>
                            <td class="text-end fw-bold">
                                ৳{{ number_format((float) $order->total, 0) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No marketing campaign data found yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="mt-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
