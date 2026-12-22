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
        padding: 10px 8px !important;
        font-size: 11px;
        letter-spacing: 0.08em;
        vertical-align: top;
    }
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
        padding: 11px 10px !important;
        font-size: 13px;
        color: #1c1917;
        white-space: nowrap;
    }
    .sc-preview-table tbody td:first-child { font-weight: 700; }
    .sc-editor-table thead input {
        background: #292524;
        border-color: #44403c;
        color: #fff;
        text-align: center;
        font-size: 12px;
        min-width: 110px;
    }
    .sc-editor-table thead input::placeholder { color: #a8a29e; }
    .sc-editor-table thead input.sc-col-unit { font-size: 11px; margin-top: 4px; }
    .sc-editor-table .sc-col-tools { display: flex; justify-content: center; gap: 4px; margin-top: 6px; }
    .sc-editor-table .sc-col-tools .btn { padding: 1px 6px; font-size: 11px; }
    .sc-editor-table tbody td {
        text-align: center;
        vertical-align: middle;
        padding: 8px !important;
    }
    .sc-editor-table tbody input {
        text-align: center;
        font-weight: 600;
        min-width: 90px;
    }
    .sc-editor-table .sc-size-cell input { min-width: 70px; font-weight: 700; }
    .sc-paste-area { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12px; }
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
        <p class="text-muted small mb-0">Build storefront size charts (Default or Category-wise) with your own columns, units and live preview.</p>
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
                        @if(isset($storedCharts['default']))
                            {{ count($storedCharts['default']['rows']) }} × {{ count($storedCharts['default']['columns']) + 1 }}
                        @else
                            Standard
                        @endif
                    </span>
                </a>
                @foreach($categories as $category)
                    @php
                        $catScope = 'category_' . $category->id;
                        $catChart = $storedCharts[$catScope] ?? null;
                    @endphp
                    <a href="{{ route('admin.size-charts.index', ['scope' => $catScope]) }}"
                       class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-3 px-3 {{ $activeScope === $catScope ? 'active' : '' }}">
                        <span class="small fw-semibold"><i class="bi bi-tag me-2"></i>{{ $category->name }}</span>
                        @if($catChart)
                            <span class="badge {{ $activeScope === $catScope ? 'bg-white text-dark' : 'bg-success-subtle text-success' }}">
                                {{ count($catChart['rows']) }} × {{ count($catChart['columns']) + 1 }}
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

    <!-- Right Column: Editor + Preview -->
    <div class="col-lg-9">
        <div class="stat-card mb-4">
            <div class="mb-3">
                <h5 class="fw-bold text-dark mb-0">{{ $activeTitle }}</h5>
                <p class="text-muted small mb-0">
                    Add any columns you need (e.g. Chest, Waist, Hip, Thigh) with their own unit.
                    @if($activeScope !== 'default')
                        An empty category chart automatically uses the Default chart.
                    @endif
                </p>
            </div>

            @if($isInherited)
                <div class="alert alert-light border small py-2 mb-3">
                    <i class="bi bi-info-circle me-1"></i>
                    This category currently uses the <strong>Default</strong> chart. Add rows, load a preset or paste a table to give it its own chart.
                </div>
            @endif

            <div class="d-flex flex-wrap gap-2 mb-3">
                <button type="button" class="btn btn-sm btn-primary" id="scAddRowBtn">
                    <i class="bi bi-plus-lg"></i> Add Row
                </button>
                <button type="button" class="btn btn-sm btn-outline-primary" id="scAddColumnBtn">
                    <i class="bi bi-layout-three-columns"></i> Add Column
                </button>
                <div class="dropdown">
                    <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-magic"></i> Load Preset
                    </button>
                    <ul class="dropdown-menu">
                        <li><button type="button" class="dropdown-item" data-sc-preset="top">Top / T-Shirt / Hoodie (Chest, Length)</button></li>
                        <li><button type="button" class="dropdown-item" data-sc-preset="pant">Pant (Waist, Length, Leg Opening, Hip, High, Thigh)</button></li>
                    </ul>
                </div>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#scPastePanel">
                    <i class="bi bi-clipboard-plus"></i> Paste from Excel / Sheet
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger ms-auto" id="scClearAllBtn">
                    <i class="bi bi-trash"></i> Clear Rows
                </button>
            </div>

            <div class="collapse mb-3" id="scPastePanel">
                <div class="border rounded p-3 bg-light">
                    <label for="scPasteInput" class="form-label small fw-semibold mb-1">Paste a table copied from Excel, Google Sheets or a website</label>
                    <p class="text-muted mb-2" style="font-size: 11px;">
                        First row = headings, first column = sizes. A unit in brackets is detected automatically, e.g. <code>Waist(inches)</code>.
                    </p>
                    <textarea id="scPasteInput" rows="6" class="form-control sc-paste-area mb-2" placeholder="Size&#9;Waist(inches)&#9;Length(inches)&#10;M&#9;28 - 31&#9;40&#10;L&#9;32 - 34&#9;40.5"></textarea>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-sm btn-dark" id="scPasteImportBtn"><i class="bi bi-table"></i> Build Table</button>
                        <span id="scPasteMsg" class="small"></span>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.size-charts.update') }}" id="scForm">
                @csrf
                <input type="hidden" name="scope" value="{{ $activeScope }}">
                <input type="hidden" name="chart" id="scChartInput">

                <div class="table-responsive mb-3">
                    <table class="table table-bordered align-middle mb-0 sc-editor-table">
                        <thead id="scEditorHead"></thead>
                        <tbody id="scEditorBody"></tbody>
                    </table>
                </div>

                <div class="mb-3">
                    <label for="scNoteInput" class="form-label small fw-semibold mb-1">Note below the chart</label>
                    <input type="text" id="scNoteInput" maxlength="255" class="form-control form-control-sm" placeholder="e.g. All measurements are in inches. Measurements may vary by ±0.5&quot;.">
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save"></i> Save Size Chart
                    </button>
                </div>
            </form>
        </div>

        <div class="stat-card">
            <div class="mb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-eye me-1 text-primary"></i>Live Storefront Preview</h6>
                <p class="text-muted small mb-0">Exact table shown in the Product Details size chart drawer</p>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0 sc-preview-table">
                    <thead id="scPreviewHead"></thead>
                    <tbody id="scPreviewBody"></tbody>
                </table>
            </div>

            <p class="text-muted text-center mt-3 mb-0" style="font-size: 11px;" id="scPreviewNote"></p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const MAX_COLUMNS = {{ \App\Services\SizeChartService::MAX_COLUMNS }};
    const MAX_ROWS = {{ \App\Services\SizeChartService::MAX_ROWS }};
    const PRESETS = @json($presets);
    const isDefaultScope = @json($activeScope === 'default');

    const initialChart = @json($chart);
    const state = {
        columns: initialChart.columns.map(c => ({ label: c.label || '', unit: c.unit || '' })),
        rows: initialChart.rows.map(r => ({ size: r.size || '', values: initialChart.columns.map((_, i) => (r.values || [])[i] || '') })),
        note: initialChart.note || '',
    };

    const head = document.getElementById('scEditorHead');
    const body = document.getElementById('scEditorBody');
    const previewHead = document.getElementById('scPreviewHead');
    const previewBody = document.getElementById('scPreviewBody');
    const previewNote = document.getElementById('scPreviewNote');
    const noteInput = document.getElementById('scNoteInput');
    const chartInput = document.getElementById('scChartInput');
    const pasteInput = document.getElementById('scPasteInput');
    const pasteMsg = document.getElementById('scPasteMsg');

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function cloneChart(chart) {
        return {
            columns: chart.columns.map(c => ({ label: c.label, unit: c.unit })),
            rows: chart.rows.map(r => ({ size: r.size, values: [...r.values] })),
            note: chart.note,
        };
    }

    function renderEditor() {
        const colCount = state.columns.length;

        head.innerHTML = `<tr>
            <th style="width: 110px;">SIZE</th>
            ${state.columns.map((col, i) => `
                <th>
                    <input type="text" class="form-control form-control-sm sc-col-label" data-col="${i}" value="${escapeHtml(col.label)}" placeholder="Column name" maxlength="40">
                    <input type="text" class="form-control form-control-sm sc-col-unit" data-col="${i}" value="${escapeHtml(col.unit)}" placeholder="Unit (e.g. Inches)" maxlength="20">
                    <div class="sc-col-tools">
                        <button type="button" class="btn btn-outline-light" data-col-move="${i}" data-dir="-1" title="Move left" ${i === 0 ? 'disabled' : ''}><i class="bi bi-arrow-left"></i></button>
                        <button type="button" class="btn btn-outline-light" data-col-move="${i}" data-dir="1" title="Move right" ${i === colCount - 1 ? 'disabled' : ''}><i class="bi bi-arrow-right"></i></button>
                        <button type="button" class="btn btn-outline-danger" data-col-remove="${i}" title="Remove column"><i class="bi bi-x-lg"></i></button>
                    </div>
                </th>`).join('')}
            <th style="width: 70px;">ACTION</th>
        </tr>`;

        if (!state.rows.length) {
            body.innerHTML = `<tr><td colspan="${colCount + 2}" class="text-muted small py-4">
                ${isDefaultScope
                    ? 'No rows yet. Saving an empty Default chart restores the built-in standard chart.'
                    : 'No custom rows — this category uses the Default chart. Click <strong>Add Row</strong>, load a preset or paste a table.'}
            </td></tr>`;
        } else {
            body.innerHTML = state.rows.map((row, r) => `
                <tr>
                    <td class="sc-size-cell"><input type="text" class="form-control form-control-sm" data-row="${r}" data-field="size" value="${escapeHtml(row.size)}" placeholder="M" maxlength="50"></td>
                    ${state.columns.map((_, c) => `
                        <td><input type="text" class="form-control form-control-sm" data-row="${r}" data-col="${c}" value="${escapeHtml(row.values[c])}" maxlength="50"></td>`).join('')}
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-row-remove="${r}" title="Remove row"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>`).join('');
        }

        noteInput.value = state.note;
        renderPreview();
    }

    function renderPreview() {
        previewHead.innerHTML = `<tr>
            <th>SIZE</th>
            ${state.columns.map(col => `<th>${escapeHtml((col.label || 'Column').toUpperCase())}${col.unit ? `<small>(${escapeHtml(col.unit.toUpperCase())})</small>` : ''}</th>`).join('')}
        </tr>`;

        const filledRows = state.rows.filter(r => r.size.trim() !== '');
        previewBody.innerHTML = filledRows.length
            ? filledRows.map(r => `<tr><td>${escapeHtml(r.size)}</td>${state.columns.map((_, c) => `<td>${escapeHtml(r.values[c] || '—')}</td>`).join('')}</tr>`).join('')
            : `<tr><td colspan="${state.columns.length + 1}" class="text-muted small py-4">${isDefaultScope ? 'Built-in standard chart will be used' : 'Uses the Default chart'}</td></tr>`;

        previewNote.textContent = state.note;
    }

    function addColumn(label = '', unit = 'Inches') {
        if (state.columns.length >= MAX_COLUMNS) {
            alert(`A size chart can have at most ${MAX_COLUMNS} measurement columns.`);
            return;
        }
        state.columns.push({ label, unit });
        state.rows.forEach(r => r.values.push(''));
        renderEditor();
    }

    function addRow() {
        if (state.rows.length >= MAX_ROWS) {
            alert(`A size chart can have at most ${MAX_ROWS} rows.`);
            return;
        }
        state.rows.push({ size: '', values: state.columns.map(() => '') });
        renderEditor();
        body.querySelector(`input[data-row="${state.rows.length - 1}"][data-field="size"]`)?.focus();
    }

    function splitHeading(text) {
        const match = text.match(/^(.*?)\s*[\(\[]\s*(.*?)\s*[\)\]]\s*$/);
        return match ? { label: match[1].trim(), unit: match[2].trim() } : { label: text.trim(), unit: '' };
    }

    function importPastedTable(raw) {
        const lines = raw.split(/\r?\n/).map(l => l.replace(/\s+$/, '')).filter(l => l.trim() !== '');
        if (!lines.length) return 'Paste a table first.';

        const splitLine = line => (line.includes('\t') ? line.split('\t') : line.split(/\s{2,}|,/)).map(c => c.trim());
        let grid = lines.map(splitLine);

        let columns;
        if (/size/i.test(grid[0][0] || '')) {
            columns = grid[0].slice(1).map(splitHeading);
            grid = grid.slice(1);
        } else {
            const width = Math.max(...grid.map(r => r.length)) - 1;
            columns = width === state.columns.length
                ? state.columns.map(c => ({ ...c }))
                : Array.from({ length: width }, (_, i) => ({ label: `Column ${i + 1}`, unit: '' }));
        }

        if (!columns.length) return 'Could not find any measurement columns.';
        if (columns.length > MAX_COLUMNS) return `Too many columns (max ${MAX_COLUMNS}).`;
        if (!grid.length) return 'No size rows found under the heading row.';
        if (grid.length > MAX_ROWS) return `Too many rows (max ${MAX_ROWS}).`;

        state.columns = columns;
        state.rows = grid.map(cells => ({ size: cells[0] || '', values: columns.map((_, i) => cells[i + 1] || '') }));
        renderEditor();
        return null;
    }

    // Editing
    head.addEventListener('input', e => {
        const i = Number(e.target.dataset.col);
        if (e.target.classList.contains('sc-col-label')) state.columns[i].label = e.target.value;
        if (e.target.classList.contains('sc-col-unit')) state.columns[i].unit = e.target.value;
        renderPreview();
    });

    body.addEventListener('input', e => {
        const r = Number(e.target.dataset.row);
        if (Number.isNaN(r) || !state.rows[r]) return;
        if (e.target.dataset.field === 'size') {
            state.rows[r].size = e.target.value;
        } else {
            state.rows[r].values[Number(e.target.dataset.col)] = e.target.value;
        }
        renderPreview();
    });

    noteInput.addEventListener('input', () => {
        state.note = noteInput.value;
        renderPreview();
    });

    head.addEventListener('click', e => {
        const moveBtn = e.target.closest('[data-col-move]');
        if (moveBtn) {
            const from = Number(moveBtn.dataset.colMove);
            const to = from + Number(moveBtn.dataset.dir);
            if (to < 0 || to >= state.columns.length) return;
            [state.columns[from], state.columns[to]] = [state.columns[to], state.columns[from]];
            state.rows.forEach(r => { [r.values[from], r.values[to]] = [r.values[to], r.values[from]]; });
            renderEditor();
            return;
        }

        const removeBtn = e.target.closest('[data-col-remove]');
        if (removeBtn) {
            const i = Number(removeBtn.dataset.colRemove);
            const name = state.columns[i].label || `Column ${i + 1}`;
            if (!confirm(`Remove the "${name}" column and all its values?`)) return;
            state.columns.splice(i, 1);
            state.rows.forEach(r => r.values.splice(i, 1));
            renderEditor();
        }
    });

    body.addEventListener('click', e => {
        const removeBtn = e.target.closest('[data-row-remove]');
        if (removeBtn) {
            state.rows.splice(Number(removeBtn.dataset.rowRemove), 1);
            renderEditor();
        }
    });

    // Toolbar
    document.getElementById('scAddRowBtn').addEventListener('click', addRow);
    document.getElementById('scAddColumnBtn').addEventListener('click', () => addColumn());

    document.querySelectorAll('[data-sc-preset]').forEach(btn => {
        btn.addEventListener('click', () => {
            const preset = PRESETS[btn.dataset.scPreset];
            if (!preset) return;
            if (state.rows.length && !confirm('Replace the current chart with this preset?')) return;
            Object.assign(state, cloneChart(preset));
            renderEditor();
        });
    });

    document.getElementById('scClearAllBtn').addEventListener('click', () => {
        if (state.rows.length && !confirm('Remove all rows? Columns are kept.')) return;
        state.rows = [];
        renderEditor();
    });

    document.getElementById('scPasteImportBtn').addEventListener('click', () => {
        if (state.rows.length && !confirm('Replace the current chart with the pasted table?')) return;
        const error = importPastedTable(pasteInput.value);
        pasteMsg.className = 'small fw-semibold ' + (error ? 'text-danger' : 'text-success');
        pasteMsg.textContent = error || `Imported ${state.rows.length} sizes × ${state.columns.length} columns. Review and click Save.`;
    });

    document.getElementById('scForm').addEventListener('submit', () => {
        chartInput.value = JSON.stringify({
            columns: state.columns.map(c => ({ label: c.label.trim(), unit: c.unit.trim() })),
            rows: state.rows.map(r => ({ size: r.size.trim(), values: r.values.map(v => String(v ?? '').trim()) })),
            note: state.note.trim(),
        });
    });

    renderEditor();
});
</script>
@endpush
