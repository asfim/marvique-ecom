{{--
    Size chart picker for the product create/edit forms.
    Expects: $sizeChartOptions (SizeChartService::selectableCharts), $selectedSizeChartSource (string).
    Toggles #sizeChartCustomTools and #sizeChartCustomCard (the product's own chart editor).
--}}
@php
    $validSizeChartSources = array_merge(['auto', 'custom', 'none'], array_keys($sizeChartOptions));
    if (! in_array($selectedSizeChartSource, $validSizeChartSources, true)) {
        $selectedSizeChartSource = 'auto';
    }
@endphp

<div class="card border-0 shadow-sm rounded-4 mb-3">
  <div class="card-body p-3">
    <div class="row g-3 align-items-start">
      <div class="col-md-5">
        <label for="sizeChartSourceSelect" class="form-label fw-semibold small mb-1">Which size chart should this product show?</label>
        <select name="size_chart_source" id="sizeChartSourceSelect" class="form-select form-select-sm">
          <option value="auto" @selected($selectedSizeChartSource === 'auto')>Auto — category chart, else Default</option>
          <optgroup label="Saved charts (Admin → Size Charts)">
            @foreach($sizeChartOptions as $scope => $option)
              <option value="{{ $scope }}" @selected($selectedSizeChartSource === $scope)>{{ $option['label'] }}</option>
            @endforeach
          </optgroup>
          <option value="custom" @selected($selectedSizeChartSource === 'custom')>Custom — this product only</option>
          <option value="none" @selected($selectedSizeChartSource === 'none')>No size chart</option>
        </select>
        <p class="text-muted mb-0 mt-2" style="font-size: 11px;" id="sizeChartSourceHint"></p>
        <a href="{{ route('admin.size-charts.index') }}" target="_blank" class="small d-inline-block mt-1">
          <i class="bi bi-box-arrow-up-right me-1"></i>Manage saved charts
        </a>
      </div>
      <div class="col-md-7" id="sizeChartSourcePreviewWrap">
        <div class="small fw-semibold text-muted mb-1">Preview</div>
        <div class="table-responsive">
          <table class="table table-bordered table-sm align-middle mb-0 sc-product-table" id="sizeChartSourcePreview"></table>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const sizeChartOptions = @json($sizeChartOptions);
  const sourceSelect = document.getElementById('sizeChartSourceSelect');
  const hintEl = document.getElementById('sizeChartSourceHint');
  const previewWrap = document.getElementById('sizeChartSourcePreviewWrap');
  const previewTable = document.getElementById('sizeChartSourcePreview');
  const customTools = document.getElementById('sizeChartCustomTools');
  const customCard = document.getElementById('sizeChartCustomCard');
  const categorySelect = document.getElementById('categorySelect');
  if (!sourceSelect || !previewTable) return;

  const esc = (str) => String(str ?? '')
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

  function autoChart() {
    const categoryKey = categorySelect && categorySelect.value ? `category_${categorySelect.value}` : null;
    if (categoryKey && sizeChartOptions[categoryKey]) {
      return { chart: sizeChartOptions[categoryKey].chart, from: sizeChartOptions[categoryKey].label };
    }
    return { chart: sizeChartOptions.default.chart, from: 'Default chart (shown only when the product has a Size option)' };
  }

  function renderPreview(chart) {
    previewTable.innerHTML = `
      <thead><tr><th>SIZE</th>${chart.columns.map(c => `<th>${esc(c.label.toUpperCase())}${c.unit ? `<small>(${esc(c.unit.toUpperCase())})</small>` : ''}</th>`).join('')}</tr></thead>
      <tbody>${chart.rows.map(r => `<tr><td class="text-center fw-bold">${esc(r.size)}</td>${r.values.map(v => `<td class="text-center">${esc(v || '—')}</td>`).join('')}</tr>`).join('')}</tbody>`;
  }

  function sync() {
    const source = sourceSelect.value;
    const isCustom = source === 'custom';
    if (customTools) customTools.classList.toggle('d-none', !isCustom);
    if (customCard) customCard.classList.toggle('d-none', !isCustom);
    previewWrap.classList.toggle('d-none', isCustom || source === 'none');

    if (source === 'auto') {
      const resolved = autoChart();
      hintEl.textContent = `Currently resolves to: ${resolved.from}.`;
      renderPreview(resolved.chart);
    } else if (source === 'none') {
      hintEl.textContent = 'The "View Size Chart" button will be hidden for this product.';
    } else if (isCustom) {
      hintEl.textContent = 'Build this product\'s own chart below. If you leave it empty, Auto is used.';
    } else if (sizeChartOptions[source]) {
      hintEl.textContent = 'This chart is always shown for this product, even without a Size option.';
      renderPreview(sizeChartOptions[source].chart);
    }
  }

  sourceSelect.addEventListener('change', sync);
  if (categorySelect) categorySelect.addEventListener('change', sync);
  sync();
});
</script>
@endpush
