<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\HomepageSetting;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SizeChartController extends Controller
{
    /**
     * @return list<array{size: string, chest: string, length: string}>
     */
    public static function defaultRows(): array
    {
        return [
            ['size' => 'M', 'chest' => '41', 'length' => '27'],
            ['size' => 'L', 'chest' => '43', 'length' => '28'],
            ['size' => 'XL', 'chest' => '45', 'length' => '29'],
            ['size' => 'XXL', 'chest' => '47', 'length' => '30'],
        ];
    }

    /**
     * Resolve size chart rows for a product:
     * 1) Product custom size_chart
     * 2) Category size chart from Admin -> Size Charts
     * 3) Default size chart from Admin -> Size Charts
     * 4) Built-in M-XXL fallback if product has Size attribute
     *
     * @return list<array{size: string, chest: string, length: string}>
     */
    public static function resolveForProduct(Product $product, bool $hasSizeAttr = false): array
    {
        $productRows = self::sanitizeRows(is_array($product->size_chart) ? $product->size_chart : []);
        if ($productRows !== []) {
            return $productRows;
        }

        $storedCharts = HomepageSetting::get('size_charts', []);
        if (is_array($storedCharts)) {
            if ($product->category_id) {
                $catKey = 'category_'.$product->category_id;
                $catRows = self::sanitizeRows(is_array($storedCharts[$catKey] ?? null) ? $storedCharts[$catKey] : []);
                if ($catRows !== []) {
                    return $catRows;
                }
            }

            if ($hasSizeAttr) {
                $defaultRows = self::sanitizeRows(is_array($storedCharts['default'] ?? null) ? $storedCharts['default'] : []);
                if ($defaultRows !== []) {
                    return $defaultRows;
                }
            }
        }

        return $hasSizeAttr ? self::defaultRows() : [];
    }

    public function index(Request $request): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $storedCharts = HomepageSetting::get('size_charts', []);
        if (! is_array($storedCharts)) {
            $storedCharts = [];
        }

        $activeScope = (string) $request->query('scope', 'default');
        $validScopes = array_merge(
            ['default'],
            $categories->map(fn (Category $cat) => 'category_'.$cat->id)->all()
        );
        if (! in_array($activeScope, $validScopes, true)) {
            $activeScope = 'default';
        }

        $rows = self::sanitizeRows(is_array($storedCharts[$activeScope] ?? null) ? $storedCharts[$activeScope] : []);
        if ($rows === [] && $activeScope === 'default') {
            $rows = self::defaultRows();
        }

        return view('backend.size-charts.index', [
            'categories' => $categories,
            'storedCharts' => $storedCharts,
            'activeScope' => $activeScope,
            'rows' => $rows,
            'defaultRows' => self::defaultRows(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'scope' => 'required|string|max:50',
            'rows' => 'nullable|array',
            'rows.*.size' => 'nullable|string|max:50',
            'rows.*.chest' => 'nullable|string|max:50',
            'rows.*.length' => 'nullable|string|max:50',
        ]);

        $scope = $validated['scope'];
        $cleaned = self::sanitizeRows($validated['rows'] ?? []);

        $storedCharts = HomepageSetting::get('size_charts', []);
        if (! is_array($storedCharts)) {
            $storedCharts = [];
        }

        if ($cleaned === []) {
            unset($storedCharts[$scope]);
        } else {
            $storedCharts[$scope] = $cleaned;
        }

        HomepageSetting::set('size_charts', $storedCharts);

        $scopeLabel = $scope === 'default' ? 'Default Size Chart' : $scope;
        ActivityLog::log('size_chart_updated', "Updated size chart: {$scopeLabel}");

        return redirect()
            ->route('admin.size-charts.index', ['scope' => $scope])
            ->with('success', 'Size chart saved successfully.');
    }

    /**
     * @param  array<int, mixed>  $rows
     * @return list<array{size: string, chest: string, length: string}>
     */
    private static function sanitizeRows(array $rows): array
    {
        $cleaned = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $size = trim((string) ($row['size'] ?? ''));
            if ($size === '') {
                continue;
            }
            $cleaned[] = [
                'size' => $size,
                'chest' => trim((string) ($row['chest'] ?? '')),
                'length' => trim((string) ($row['length'] ?? '')),
            ];
        }

        return $cleaned;
    }
}
