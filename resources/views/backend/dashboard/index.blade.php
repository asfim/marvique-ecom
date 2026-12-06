@extends('layouts.backend.app')

@section('title', 'Admin Dashboard')

@push('styles')
<style>
    .dash-wrap {
        padding-bottom: 2.5rem;
    }
    .dash-topbar {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 18px 22px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    }
    .dash-kpi-card {
        background: #ffffff;
        border: 1px solid #eef0f4;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        height: 100%;
    }
    .dash-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    }
    .dash-kpi-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .dash-kpi-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #64748b;
        margin-bottom: 4px;
    }
    .dash-kpi-value {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.15;
        margin-bottom: 8px;
    }
    .dash-kpi-meta {
        font-size: 12px;
        color: #64748b;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .dash-panel {
        background: #ffffff;
        border: 1px solid #eef0f4;
        border-radius: 14px;
        padding: 20px 22px;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
        height: 100%;
    }
    .dash-panel-title {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }
    .dash-panel-sub {
        font-size: 12px;
        color: #64748b;
        margin: 2px 0 0;
    }
    .dash-status-tile {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        border-radius: 12px;
        border: 1px solid #eef0f4;
        background: #f8fafc;
        text-decoration: none;
        color: inherit;
        transition: all 0.2s ease;
    }
    .dash-status-tile:hover {
        background: #ffffff;
        border-color: #cbd5e1;
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(15, 23, 42, 0.05);
        color: inherit;
    }
    .dash-status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
    }
    .dash-action-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #1e293b;
        transition: all 0.2s ease;
    }
    .dash-action-link:hover {
        border-color: #0f172a;
        background: #0f172a;
        color: #ffffff;
    }
    .dash-action-link.primary {
        background: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
    }
    .dash-action-link.primary:hover {
        background: #1e293b;
        color: #ffffff;
    }
    .dash-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
        letter-spacing: 0.02em;
    }
    .dash-table th {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #64748b;
        font-weight: 700;
        border-bottom: 1px solid #e2e8f0;
        padding: 10px 12px;
        background: #f8fafc;
    }
    .dash-table td {
        font-size: 13px;
        color: #1e293b;
        padding: 12px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }
    .dash-progress {
        height: 7px;
        background: #f1f5f9;
        border-radius: 999px;
        overflow: hidden;
    }
    .dash-progress-bar {
        height: 100%;
        border-radius: 999px;
    }
</style>
@endpush

@section('content')
@php
    $adminEmail = Auth::guard('admin')->user()->email;
    $statusBadgeMap = [
        'pending'    => ['bg' => '#fef3c7', 'color' => '#92400e', 'dot' => '#f59e0b'],
        'confirmed'  => ['bg' => '#dbeafe', 'color' => '#1e40af', 'dot' => '#3b82f6'],
        'processing' => ['bg' => '#e0e7ff', 'color' => '#3730a3', 'dot' => '#6366f1'],
        'shipped'    => ['bg' => '#cffafe', 'color' => '#155e75', 'dot' => '#06b6d4'],
        'delivered'  => ['bg' => '#dcfce7', 'color' => '#166534', 'dot' => '#10b981'],
        'cancelled'  => ['bg' => '#ffe4e6', 'color' => '#9f1239', 'dot' => '#f43f5e'],
    ];
    $totalShippingOrders = max(1, $insideDhakaOrders + $outsideDhakaOrders);
    $dhakaPct = round(($insideDhakaOrders / $totalShippingOrders) * 100);
    $outsidePct = 100 - $dhakaPct;
@endphp

<div class="dash-wrap">
    <!-- Top Executive Header -->
    <div class="dash-topbar d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h4 class="fw-bold mb-0 text-dark">Executive Summary</h4>
                <span class="dash-badge" style="background:#f1f5f9; color:#334155;">{{ now()->format('D, d M Y') }}</span>
            </div>
            <p class="text-muted small mb-0 mt-1">Real-time overview of sales, orders, inventory, and acquisition channels.</p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('admin.orders.index') }}" class="dash-action-link primary">
                <i class="bi bi-bag-check"></i> Orders
            </a>
            <a href="{{ route('admin.products.create') }}" class="dash-action-link">
                <i class="bi bi-plus-lg"></i> Add Product
            </a>
            <a href="{{ route('home') }}" target="_blank" class="dash-action-link">
                <i class="bi bi-box-arrow-up-right"></i> Storefront
            </a>

            <div class="dropdown ms-1">
                <a href="#" class="user-chip dropdown-toggle" data-bs-toggle="dropdown">
                    <img src="https://placehold.co/32x32/0f172a/fff?text={{ strtoupper(substr($adminEmail, 0, 1)) }}" class="rounded-circle" alt="Admin">
                    <span>
                        <span class="name d-block">{{ $adminEmail }}</span>
                        <span class="role">Administrator</span>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                    <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-globe me-2"></i>Visit Site</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger" style="background:transparent !important; color:#dc2626 !important; border:none !important; transform:none !important;">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Row 1: Primary KPI Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="dash-kpi-card">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="dash-kpi-label">Total Revenue</div>
                        <div class="dash-kpi-value">৳{{ number_format($totalSales, 0) }}</div>
                    </div>
                    <div class="dash-kpi-icon" style="background:#ecfdf5; color:#059669;">
                        <i class="bi bi-currency-exchange"></i>
                    </div>
                </div>
                <div class="dash-kpi-meta">
                    <span class="dash-badge" style="background:#ecfdf5; color:#047857;">Today: ৳{{ number_format($todaySales, 0) }}</span>
                    <span>AOV: <strong class="text-dark">৳{{ number_format($avgOrderValue, 0) }}</strong></span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="dash-kpi-card">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="dash-kpi-label">Total Orders</div>
                        <div class="dash-kpi-value">{{ number_format($totalOrders) }}</div>
                    </div>
                    <div class="dash-kpi-icon" style="background:#eff6ff; color:#2563eb;">
                        <i class="bi bi-bag-check-fill"></i>
                    </div>
                </div>
                <div class="dash-kpi-meta">
                    <span class="dash-badge" style="background:#eff6ff; color:#1d4ed8;">Today: {{ $todayOrders }}</span>
                    <span>This Month: <strong class="text-dark">{{ number_format($monthOrders) }}</strong></span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="dash-kpi-card">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="dash-kpi-label">This Month Revenue</div>
                        <div class="dash-kpi-value">৳{{ number_format($monthSales, 0) }}</div>
                    </div>
                    <div class="dash-kpi-icon" style="background:#fffbeb; color:#d97706;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>
                <div class="dash-kpi-meta">
                    <span class="dash-badge" style="background:#fffbeb; color:#b45309;">Net: ৳{{ number_format($netSales, 0) }}</span>
                    <span>{{ $statusSummary['pending'] }} Pending</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="dash-kpi-card">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="dash-kpi-label">Store Catalog</div>
                        <div class="dash-kpi-value">{{ number_format($totalProducts) }} <span class="fs-6 fw-semibold text-muted">Items</span></div>
                    </div>
                    <div class="dash-kpi-icon" style="background:#f5f3ff; color:#7c3aed;">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                </div>
                <div class="dash-kpi-meta">
                    <span><strong class="text-dark">{{ $totalCategories }}</strong> Categories</span>
                    <span>&middot;</span>
                    <span><strong class="text-dark">{{ number_format($totalUsers) }}</strong> Customers</span>
                    <span>&middot;</span>
                    <span class="{{ $lowStockCount > 0 ? 'text-danger fw-bold' : '' }}">{{ $lowStockCount }} Low Stock</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Order Status Pipeline Summary -->
    <div class="dash-panel mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 gap-2">
            <div>
                <h5 class="dash-panel-title">Order Pipeline Summary</h5>
                <p class="dash-panel-sub">Live breakdown of all orders by fulfillment stage</p>
            </div>
            <div class="d-flex align-items-center gap-3 small text-muted">
                <span><i class="bi bi-geo-alt-fill text-primary me-1"></i>Inside Dhaka: <strong class="text-dark">{{ $insideDhakaOrders }}</strong> ({{ $dhakaPct }}%)</span>
                <span><i class="bi bi-truck text-success me-1"></i>Outside Dhaka: <strong class="text-dark">{{ $outsideDhakaOrders }}</strong> ({{ $outsidePct }}%)</span>
                @if($fraudOrders > 0)
                    <span class="text-danger fw-bold"><i class="bi bi-shield-exclamation me-1"></i>Fraud Flagged: {{ $fraudOrders }}</span>
                @endif
            </div>
        </div>

        <div class="row g-2">
            @foreach([
                ['key' => 'pending', 'label' => 'Pending', 'dot' => '#f59e0b'],
                ['key' => 'confirmed', 'label' => 'Confirmed', 'dot' => '#3b82f6'],
                ['key' => 'processing', 'label' => 'Processing', 'dot' => '#6366f1'],
                ['key' => 'shipped', 'label' => 'Shipped', 'dot' => '#06b6d4'],
                ['key' => 'delivered', 'label' => 'Delivered', 'dot' => '#10b981'],
                ['key' => 'cancelled', 'label' => 'Cancelled', 'dot' => '#f43f5e'],
            ] as $st)
                @php
                    $cnt = $statusSummary[$st['key']] ?? 0;
                    $pct = $totalOrders > 0 ? round(($cnt / $totalOrders) * 100, 1) : 0;
                @endphp
                <div class="col-6 col-md-4 col-xl-2">
                    <a href="{{ route('admin.orders.index', ['status' => $st['key']]) }}" class="dash-status-tile">
                        <div>
                            <div class="small fw-semibold text-muted d-flex align-items-center">
                                <span class="dash-status-dot" style="background:{{ $st['dot'] }};"></span>
                                {{ $st['label'] }}
                            </div>
                            <div class="fs-4 fw-bold text-dark mt-1">{{ number_format($cnt) }}</div>
                        </div>
                        <span class="small fw-semibold text-muted">{{ $pct }}%</span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Row 3: Charts (14-Day Sales Trend + Order Status Doughnut) -->
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="dash-panel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="dash-panel-title">14-Day Sales &amp; Orders Trend</h5>
                        <p class="dash-panel-sub">Daily revenue (৳) alongside total orders received</p>
                    </div>
                    <span class="dash-badge" style="background:#eff6ff; color:#1d4ed8;">Last 14 Days</span>
                </div>
                <div style="position: relative; height: 320px;">
                    <canvas id="salesTrendChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="dash-panel d-flex flex-column">
                <div class="mb-3">
                    <h5 class="dash-panel-title">Order Status Mix</h5>
                    <p class="dash-panel-sub">Distribution across fulfillment states</p>
                </div>
                <div style="position: relative; height: 240px;" class="my-auto">
                    <canvas id="statusDoughnutChart"></canvas>
                </div>
                <div class="mt-3 pt-3 border-top d-flex justify-content-between small text-muted">
                    <span>Active Coupons: <strong class="text-dark">{{ $activeCoupons }}</strong></span>
                    <span>Reviews: <strong class="text-dark">{{ number_format($totalReviews) }}</strong></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 4: Recent Orders + Top Selling Products & Channels -->
    <div class="row g-3">
        <!-- Recent Orders -->
        <div class="col-xl-7">
            <div class="dash-panel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="dash-panel-title">Recent Orders</h5>
                        <p class="dash-panel-sub">Latest customer orders placed on the storefront</p>
                    </div>
                    <a href="{{ route('admin.orders.index') }}" class="dash-action-link">View All</a>
                </div>

                <div class="table-responsive">
                    <table class="table dash-table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Customer</th>
                                <th>Zone</th>
                                <th>Status</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                @php
                                    $badge = $statusBadgeMap[$order->order_status] ?? ['bg' => '#f1f5f9', 'color' => '#334155'];
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order) }}" class="fw-bold text-decoration-none text-dark">
                                            {{ $order->invoice_no }}
                                        </a>
                                        <div class="small text-muted" style="font-size:11px;">{{ $order->created_at?->format('d M, h:i A') }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $order->customer_name }}</div>
                                        <div class="small text-muted" style="font-size:11px;">{{ $order->customer_phone }}</div>
                                    </td>
                                    <td>
                                        <span class="small text-muted">{{ $order->shipping_method === 'inside_dhaka' ? 'Dhaka' : 'Outside' }}</span>
                                    </td>
                                    <td>
                                        <span class="dash-badge" style="background:{{ $badge['bg'] }}; color:{{ $badge['color'] }};">
                                            {{ $order->order_status }}
                                        </span>
                                    </td>
                                    <td class="text-end fw-bold">
                                        ৳{{ number_format((float) $order->total, 0) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No orders found yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Column: Top Selling Products + Traffic Sources -->
        <div class="col-xl-5 d-flex flex-column gap-3">
            <!-- Top Selling Products -->
            <div class="dash-panel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="dash-panel-title">Top Selling Products</h5>
                        <p class="dash-panel-sub">Best performers by units sold</p>
                    </div>
                    <a href="{{ route('admin.products.index') }}" class="dash-action-link">Catalog</a>
                </div>

                @php
                    $maxUnits = max(1, (int) ($topProducts->max('units_sold') ?? 1));
                @endphp

                <div class="d-flex flex-column gap-3">
                    @forelse($topProducts as $tp)
                        @php
                            $barPct = round(((int) $tp->units_sold / $maxUnits) * 100);
                            $tpImg = !empty($tp->product_image)
                                ? (str_starts_with($tp->product_image, 'http') ? $tp->product_image : asset('storage/' . $tp->product_image))
                                : asset('frontend/images/hodie-1.jpeg');
                        @endphp
                        <div>
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                <div class="d-flex align-items-center gap-2 min-w-0">
                                    <img src="{{ $tpImg }}" alt="{{ $tp->product_name }}" class="rounded border" style="width:36px; height:36px; object-fit:cover;">
                                    <div class="text-truncate">
                                        <div class="fw-semibold small text-dark text-truncate" style="max-width:210px;">{{ \Illuminate\Support\Str::before($tp->product_name, ' - ') }}</div>
                                        <div class="text-muted" style="font-size:11px;">{{ number_format((int) $tp->units_sold) }} pcs sold</div>
                                    </div>
                                </div>
                                <div class="fw-bold small text-dark text-nowrap">৳{{ number_format((float) $tp->total_revenue, 0) }}</div>
                            </div>
                            <div class="dash-progress">
                                <div class="dash-progress-bar" style="width:{{ $barPct }}%; background:linear-gradient(90deg, #0f172a, #2563eb);"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">No product sales recorded yet.</p>
                    @endforelse
                </div>
            </div>

            <!-- Acquisition / UTM Sources Summary -->
            <div class="dash-panel">
                <div class="mb-3">
                    <h5 class="dash-panel-title">Order Sources (UTM)</h5>
                    <p class="dash-panel-sub">Where your store orders are coming from</p>
                </div>

                @php
                    $maxUtm = max(1, (int) ($utmSummary->max('total_orders') ?? 1));
                @endphp

                <div class="d-flex flex-column gap-2">
                    @forelse($utmSummary as $utm)
                        @php
                            $srcLabel = match (strtolower((string) $utm->source)) {
                                'fb', 'facebook' => 'Facebook Ads (' . $utm->source . ')',
                                'ig', 'instagram' => 'Instagram Ads (' . $utm->source . ')',
                                'direct' => 'Direct / Organic',
                                default => ucfirst((string) $utm->source),
                            };
                            $uPct = round(((int) $utm->total_orders / $maxUtm) * 100);
                        @endphp
                        <div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-semibold text-dark">{{ $srcLabel }}</span>
                                <span class="text-muted">
                                    <strong class="text-dark">{{ $utm->total_orders }}</strong> orders &middot; ৳{{ number_format((float) $utm->revenue, 0) }}
                                </span>
                            </div>
                            <div class="dash-progress">
                                <div class="dash-progress-bar" style="width:{{ $uPct }}%; background:linear-gradient(90deg, #059669, #10b981);"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">No order source data available.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const trendLabels = @json($trendLabels);
        const trendOrders = @json($trendOrderCounts);
        const trendSales = @json($trendSalesTotals);
        const statusSummary = @json($statusSummary);

        // 1. 14-Day Sales & Orders Combo Chart
        const trendCtx = document.getElementById('salesTrendChart').getContext('2d');
        const salesGradient = trendCtx.createLinearGradient(0, 0, 0, 300);
        salesGradient.addColorStop(0, 'rgba(15, 23, 42, 0.22)');
        salesGradient.addColorStop(1, 'rgba(15, 23, 42, 0.01)');

        new Chart(trendCtx, {
            type: 'bar',
            data: {
                labels: trendLabels,
                datasets: [
                    {
                        type: 'line',
                        label: 'Revenue (৳)',
                        data: trendSales,
                        borderColor: '#0f172a',
                        backgroundColor: salesGradient,
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2.5,
                        pointRadius: 3,
                        pointBackgroundColor: '#0f172a',
                        yAxisID: 'ySales',
                    },
                    {
                        type: 'bar',
                        label: 'Orders',
                        data: trendOrders,
                        backgroundColor: 'rgba(37, 99, 235, 0.72)',
                        borderRadius: 6,
                        maxBarThickness: 22,
                        yAxisID: 'yOrders',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top', align: 'end' },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                if (ctx.dataset.yAxisID === 'ySales') {
                                    return ' Revenue: ৳' + Number(ctx.raw).toLocaleString();
                                }
                                return ' Orders: ' + Number(ctx.raw).toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false } },
                    ySales: {
                        type: 'linear',
                        position: 'left',
                        beginAtZero: true,
                        ticks: {
                            callback: (val) => '৳' + Number(val).toLocaleString()
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    yOrders: {
                        type: 'linear',
                        position: 'right',
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0 },
                        grid: { drawOnChartArea: false }
                    }
                }
            }
        });

        // 2. Order Status Doughnut Chart
        const statusCtx = document.getElementById('statusDoughnutChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Confirmed', 'Processing', 'Shipped', 'Delivered', 'Cancelled'],
                datasets: [{
                    data: [
                        statusSummary.pending,
                        statusSummary.confirmed,
                        statusSummary.processing,
                        statusSummary.shipped,
                        statusSummary.delivered,
                        statusSummary.cancelled
                    ],
                    backgroundColor: ['#f59e0b', '#3b82f6', '#6366f1', '#06b6d4', '#10b981', '#f43f5e'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '66%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, padding: 12, font: { size: 11 } }
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection
