<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Services\SizeChartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SizeChartController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $storedCharts = SizeChartService::storedCharts();

        $activeScope = (string) $request->query('scope', 'default');
        if (! in_array($activeScope, $this->validScopes($categories), true)) {
            $activeScope = 'default';
        }

        $chart = $storedCharts[$activeScope] ?? null;
        $isInherited = $chart === null && $activeScope !== 'default';
        if ($chart === null) {
            $inheritedChart = $storedCharts['default'] ?? SizeChartService::standardTopChart();
            $chart = $activeScope === 'default'
                ? $inheritedChart
                : ['columns' => $inheritedChart['columns'], 'rows' => [], 'note' => $inheritedChart['note']];
        }

        return view('backend.size-charts.index', [
            'categories' => $categories,
            'storedCharts' => $storedCharts,
            'activeScope' => $activeScope,
            'chart' => $chart,
            'isInherited' => $isInherited,
            'presets' => [
                'top' => SizeChartService::standardTopChart(),
                'pant' => SizeChartService::standardPantChart(),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $categories = Category::query()->get(['id']);

        $request->validate([
            'scope' => ['required', 'string', Rule::in($this->validScopes($categories))],
            'chart' => 'required|json',
        ]);

        $chart = json_decode((string) $request->input('chart'), true);
        $validator = validator(is_array($chart) ? $chart : [], [
            'columns' => 'present|array|max:'.SizeChartService::MAX_COLUMNS,
            'columns.*.label' => 'nullable|string|max:40',
            'columns.*.unit' => 'nullable|string|max:20',
            'rows' => 'present|array|max:'.SizeChartService::MAX_ROWS,
            'rows.*.size' => 'nullable|string|max:50',
            'rows.*.values' => 'nullable|array|max:'.SizeChartService::MAX_COLUMNS,
            'rows.*.values.*' => 'nullable|string|max:50',
            'note' => 'nullable|string|max:255',
        ], [], [
            'columns.*.label' => 'column name',
            'columns.*.unit' => 'column unit',
            'rows.*.size' => 'size',
            'rows.*.values.*' => 'measurement',
        ]);

        if ($validator->fails()) {
            throw ValidationException::withMessages($validator->errors()->toArray());
        }

        $scope = (string) $request->input('scope');
        $saved = SizeChartService::saveForScope($scope, $validator->validated());

        $scopeLabel = $scope === 'default'
            ? 'Default Size Chart'
            : (Category::find((int) str_replace('category_', '', $scope))?->name ?? $scope);
        ActivityLog::log('size_chart_updated', ($saved ? 'Updated' : 'Reset').' size chart: '.$scopeLabel);

        return redirect()
            ->route('admin.size-charts.index', ['scope' => $scope])
            ->with('success', $saved ? 'Size chart saved successfully.' : 'Size chart cleared. This scope now uses the Default chart.');
    }

    /**
     * @param  Collection<int, Category>  $categories
     * @return list<string>
     */
    private function validScopes(Collection $categories): array
    {
        return array_merge(['default'], $categories->map(fn (Category $category) => 'category_'.$category->id)->all());
    }
}
