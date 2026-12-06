@extends('layouts.backend.app')

@section('title', 'Size Charts')

@push('styles')
<style>
    table.table.sc-editor-table thead th,
    table.table.sc-preview-table thead th {
        --bs-table-bg: #1c1917;
        --bs-table-color: #ffffff;
        background-color: #1c1917 !important;
        color: #ffffff !important;
        text-align: center;
        border-color: #292524 !important;
        padding: 13px 12px !important;
        font-size: 11px;
        letter-spacing: 0.08em;
    }
    table.table.sc-editor-table thead th small,
    table.table.sc-preview-table thead th small {
        display: block;
        font-weight: 400;
        color: #d6d3d1;
        font-size: 10px;
        margin-top: 2px;
        letter-spacing: 0.04em;
    }
    table.table.sc-preview-table tbody tr:first-child td {
        --bs-table-bg: #fff1f2;
        background-color: #fff1f2 !important;
        color: #881337 !important;
        font-weight: 700;
    }
    .sc-preview-table tbody td {
        text-align: center;
        padding: 13px 12px !important;
        font-size: 13px;
        color: #1c1917;
    }
    .sc-preview-table tbody td:first-child {
        font-weight: 700;
    }
    .sc-editor-table tbody td {
        text-align: center;
        vertical-align: middle;
        padding: 10px 12px !important;
    }
    .sc-editor-table tbody input {
        text-align: center;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
@php
    $adminEmail = Auth::guard('admin')->user()->email;
    $activeTitle = 'Default Size Chart (All Categories)';
    if ($activeScope !== 'default') {
        $catId = (int) str_replace('category_', '', $activeScope);
        $matchedCat = $categories->firstWhere('id', $catId);
        if ($matchedCat) {
            $activeTitle = $matchedCat->name . ' — Size Chart';
        }
    }
@endphp

<div class="dash-topbar d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Size Charts</h4>
        <p class="text-muted small mb-0">Manage storefront Size Charts (Default or Category-wise) with live preview.</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('admin.products.index') }}" class="dash-action-link">
            <i class="bi bi-box-seam"></i> Products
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

@if($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0 ps-3 small">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <!-- Left Column: Scope / Category Selector -->
    <div class="col-lg-3">
        <div class="stat-card p-0 overflow-hidden">
            <div class="px-3 py-3 border-bottom bg-light">
                <div class="fw-bold small text-uppercase text-muted"><i class="bi bi-rulers me-1"></i>Select Chart Scope</div>
            </div>
            <div class="list-group list-group-flush">
                <a href="{{ route('admin.size-charts.index', ['scope' => 'default']) }}"
                   class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-3 px-3 {{ $activeScope === 'default' ? 'active' : '' }}">
                    <span class="small fw-semibold"><i class="bi bi-globe2 me-2"></i>Default (Global)</span>
                    <span class="badge {{ $activeScope === 'default' ? 'bg-white text-dark' : 'bg-primary-subtle text-primary' }}">
                        {{ count($storedCharts['default'] ?? $defaultRows) }} rows
                    </span>
                </a>
                @foreach($categories as $category)
                    @php
                        $catScope = 'category_' . $category->id;
                        $catCount = count($storedCharts[$catScope] ?? []);
                    @endphp
                    <a href="{{ route('admin.size-charts.index', ['scope' => $catScope]) }}"
                       class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-3 px-3 {{ $activeScope === $catScope ? 'active' : '' }}">
                        <span class="small fw-semibold"><i class="bi bi-tag me-2"></i>{{ $category->name }}</span>
                        @if($catCount > 0)
                            <span class="badge {{ $activeScope === $catScope ? 'bg-white text-dark' : 'bg-success-subtle text-success' }}">
                                {{ $catCount }} rows
                            </span>
                        @else
                            <span class="badge {{ $activeScope === $catScope ? 'bg-white text-dark' : 'bg-light text-muted border' }}">
                                Default
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Middle Column: Table Editor -->
    <div class="col-lg-5">
        <div class="stat-card">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <h5 class="fw-bold text-dark mb-0">{{ $activeTitle }}</h5>
                    <p class="text-muted small mb-0">Edit measurements in inches. Empty category charts automatically use the Default chart.</p>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mb-3">
                <button type="button" class="btn btn-sm btn-primary" id="scAddRowBtn">
                    <i class="bi bi-plus-lg"></i> Add Row
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="scLoadDefaultBtn">
                    <i class="bi bi-magic"></i> Load Standard (M–XXL)
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger ms-auto" id="scClearAllBtn">
                    <i class="bi bi-trash"></i> Clear
                </button>
            </div>

            <form method="POST" action="{{ route('admin.size-charts.update') }}">
                @csrf
                <input type="hidden" name="scope" value="{{ $activeScope }}">

                <div class="table-responsive mb-3">
                    <table class="table table-bordered align-middle mb-0 sc-editor-table">
                        <thead>
                            <tr>
                                <th style="width: 24%;">SIZE</th>
                                <th style="width: 31%;">CHEST<small>(INCHES)</small></th>
                                <th style="width: 31%;">LENGTH<small>(INCHES)</small></th>
                                <th style="width: 14%;">ACTION</th>
                            </tr>
                        </thead>
                        <tbody id="scEditorBody">
                            @forelse($rows as $i => $row)
                                <tr class="sc-row">
                                    <td><input type="text" name="rows[{{ $i }}][size]" class="form-control form-control-sm sc-input-size" value="{{ $row['size'] ?? '' }}" placeholder="M" required></td>
                                    <td><input type="text" name="rows[{{ $i }}][chest]" class="form-control form-control-sm sc-input-chest" value="{{ $row['chest'] ?? '' }}" placeholder="41"></td>
                                    <td><input type="text" name="rows[{{ $i }}][length]" class="form-control form-control-sm sc-input-length" value="{{ $row['length'] ?? '' }}" placeholder="27"></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-danger sc-remove-btn" title="Remove">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr id="scEmptyEditorRow">
                                    <td colspan="4" class="text-muted small py-4">
                                        Using Default Size Chart. Click <strong>Add Row</strong> or <strong>Load Standard (M–XXL)</strong> to customize this category.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save"></i> Save Size Chart
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Column: Live Storefront Preview -->
    <div class="col-lg-4">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-eye me-1 text-primary"></i>Live Storefront Preview</h6>
                    <p class="text-muted small mb-0">Exact table shown in Product Details drawer</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0 sc-preview-table">
                    <thead>
                        <tr>
                            <th>SIZE</th>
                            <th>CHEST<small>(INCHES)</small></th>
                            <th>LENGTH<small>(INCHES)</small></th>
                        </tr>
                    </thead>
                    <tbody id="scPreviewBody"></tbody>
                </table>
            </div>

            <p class="text-muted text-center mt-3 mb-0" style="font-size: 11px;">
                All measurements are in inches. Measurements may vary by &plusmn;0.5&quot;.
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const editorBody = document.getElementById('scEditorBody');
    const previewBody = document.getElementById('scPreviewBody');
    const addRowBtn = document.getElementById('scAddRowBtn');
    const loadDefaultBtn = document.getElementById('scLoadDefaultBtn');
    const clearAllBtn = document.getElementById('scClearAllBtn');
    let rowIdx = {{ count($rows) }};

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function renderPreview() {
        const rows = Array.from(editorBody.querySelectorAll('tr.sc-row'));
        if (!rows.length) {
            previewBody.innerHTML = '<tr><td colspan="3" class="text-muted small py-4">No custom rows (uses Default chart)</td></tr>';
            return;
        }
        previewBody.innerHTML = rows.map(tr => {
            const s = tr.querySelector('.sc-input-size')?.value.trim() || '—';
            const c = tr.querySelector('.sc-input-chest')?.value.trim() || '—';
            const l = tr.querySelector('.sc-input-length')?.value.trim() || '—';
            return `<tr><td>${escapeHtml(s)}</td><td>${escapeHtml(c)}</td><td>${escapeHtml(l)}</td></tr>`;
        }).join('');
    }

    function appendRow(size = '', chest = '', length = '') {
        const emptyRow = document.getElementById('scEmptyEditorRow');
        if (emptyRow) emptyRow.remove();

        const tr = document.createElement('tr');
        tr.className = 'sc-row';
        tr.innerHTML = `
            <td><input type="text" name="rows[${rowIdx}][size]" class="form-control form-control-sm sc-input-size" value="${escapeHtml(size)}" placeholder="M" required></td>
            <td><input type="text" name="rows[${rowIdx}][chest]" class="form-control form-control-sm sc-input-chest" value="${escapeHtml(chest)}" placeholder="41"></td>
            <td><input type="text" name="rows[${rowIdx}][length]" class="form-control form-control-sm sc-input-length" value="${escapeHtml(length)}" placeholder="27"></td>
            <td>
                <button type="button" class="btn btn-sm btn-outline-danger sc-remove-btn" title="Remove">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        editorBody.appendChild(tr);
        rowIdx++;
        renderPreview();
    }

    addRowBtn.addEventListener('click', () => appendRow());

    loadDefaultBtn.addEventListener('click', () => {
        editorBody.innerHTML = '';
        [
            { size: 'M', chest: '41', length: '27' },
            { size: 'L', chest: '43', length: '28' },
            { size: 'XL', chest: '45', length: '29' },
            { size: 'XXL', chest: '47', length: '30' },
        ].forEach(r => appendRow(r.size, r.chest, r.length));
    });

    clearAllBtn.addEventListener('click', () => {
        editorBody.innerHTML = '<tr id="scEmptyEditorRow"><td colspan="4" class="text-muted small py-4">No custom rows. Click <strong>Save Size Chart</strong> to inherit the Default chart.</td></tr>';
        renderPreview();
    });

    editorBody.addEventListener('input', renderPreview);
    editorBody.addEventListener('click', function (e) {
        if (e.target.closest('.sc-remove-btn')) {
            e.target.closest('tr.sc-row').remove();
            renderPreview();
        }
    });

    renderPreview();
});
</script>
@endpush
