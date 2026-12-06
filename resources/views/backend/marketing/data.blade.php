@extends('layouts.backend.app')

@section('title', 'Marketing & Campaign Data (UTM)')

@section('content')
<div class="container-fluid px-0 pb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Marketing &amp; Campaign Data (UTM)</h4>
            <p class="text-muted small mb-0">Orders attributed to UTM campaigns, ad sets, and traffic sources.</p>
        </div>

        <form method="GET" action="{{ route('admin.marketing-data') }}" class="d-flex flex-wrap gap-2">
            <select name="source" class="form-select form-select-sm" style="width: 150px;" onchange="this.form.submit()">
                <option value="">All Sources</option>
                @foreach($availableSources as $src => $cnt)
                    <option value="{{ $src }}" {{ $source === $src ? 'selected' : '' }}>{{ ucfirst($src) }} ({{ $cnt }})</option>
                @endforeach
            </select>
            <input type="text" name="search" value="{{ $search }}" placeholder="Search Campaign, Phone or Invoice..." class="form-control form-control-sm" style="width: 240px;">
            <button type="submit" class="btn btn-sm px-3">Search</button>
            @if($search !== '' || $source !== '')
                <a href="{{ route('admin.marketing-data') }}" class="btn btn-sm px-3" style="background:#64748b !important; border-color:#64748b !important;">Reset</a>
            @endif
        </form>
    </div>

    <!-- Summary KPI Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card" style="border-left: 4px solid #2563eb;">
                <p class="text-uppercase small fw-bold text-muted mb-1">UTM Tracked Orders</p>
                <h2 class="text-primary">{{ number_format((int) ($stats->total_orders ?? 0)) }}</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card" style="border-left: 4px solid #059669;">
                <p class="text-uppercase small fw-bold text-muted mb-1">UTM Attributed Revenue</p>
                <h2 class="text-success">৳{{ number_format((float) ($stats->total_revenue ?? 0), 0) }}</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card" style="border-left: 4px solid #7c3aed;">
                <p class="text-uppercase small fw-bold text-muted mb-1">Unique Campaigns</p>
                <h2 style="color:#7c3aed;">{{ number_format((int) ($stats->unique_campaigns ?? 0)) }}</h2>
            </div>
        </div>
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
