<?php

namespace App\Services;

use App\Models\Category;
use App\Models\HomepageSetting;
use App\Models\Product;

/**
 * Dynamic size charts: any number of measurement columns (each with its own unit), rows keyed by size,
 * and a footnote. Charts saved in the legacy fixed format (size/chest/length rows) are converted on read.
 *
 * @phpstan-type SizeChartColumn array{label: string, unit: string}
 * @phpstan-type SizeChartRow array{size: string, values: list<string>}
 * @phpstan-type SizeChart array{columns: list<SizeChartColumn>, rows: list<SizeChartRow>, note: string}
 */
class SizeChartService
{
    public const SETTING_KEY = 'size_charts';

    public const MAX_COLUMNS = 12;

    public const MAX_ROWS = 50;

    public const DEFAULT_NOTE = 'All measurements are in inches. Measurements may vary by ±0.5".';

    public const SOURCE_AUTO = 'auto';

    public const SOURCE_CUSTOM = 'custom';

    public const SOURCE_NONE = 'none';

    /**
     * Saved charts a product can be pinned to: the Default chart (always available) and every category
     * that has its own chart, keyed by scope.
     *
     * @param  iterable<Category>  $categories
     * @return array<string, array{label: string, chart: SizeChart}>
     */
    public static function selectableCharts(iterable $categories): array
    {
        $charts = self::storedCharts();
        $options = [
            'default' => [
                'label' => 'Default (Global)'.(isset($charts['default']) ? '' : ' — built-in standard'),
                'chart' => $charts['default'] ?? self::standardTopChart(),
            ],
        ];

        foreach ($categories as $category) {
            $scope = 'category_'.$category->id;
            if (isset($charts[$scope])) {
                $options[$scope] = ['label' => $category->name.' chart', 'chart' => $charts[$scope]];
            }
        }

        return $options;
    }

    /**
     * Every value accepted for a product's size_chart_source field.
     *
     * @param  iterable<Category>  $categories
     * @return list<string>
     */
    public static function validSources(iterable $categories): array
    {
        return array_merge(
            [self::SOURCE_AUTO, self::SOURCE_CUSTOM, self::SOURCE_NONE],
            array_keys(self::selectableCharts($categories)),
        );
    }

    /**
     * Built-in chart used when nothing is configured (tops).
     *
     * @return SizeChart
     */
    public static function standardTopChart(): array
    {
        return [
            'columns' => [
                ['label' => 'Chest', 'unit' => 'Inches'],
                ['label' => 'Length', 'unit' => 'Inches'],
            ],
            'rows' => [
                ['size' => 'M', 'values' => ['41', '27']],
                ['size' => 'L', 'values' => ['43', '28']],
                ['size' => 'XL', 'values' => ['45', '29']],
                ['size' => 'XXL', 'values' => ['47', '30']],
            ],
            'note' => self::DEFAULT_NOTE,
        ];
    }

    /**
     * Ready-made chart for pants, offered as a preset in the admin editor.
     *
     * @return SizeChart
     */
    public static function standardPantChart(): array
    {
        return [
            'columns' => [
                ['label' => 'Waist', 'unit' => 'Inches'],
                ['label' => 'Length', 'unit' => 'Inches'],
                ['label' => 'Leg Opening', 'unit' => 'Inches'],
                ['label' => 'Hip', 'unit' => 'Inches'],
                ['label' => 'High', 'unit' => 'Inches'],
                ['label' => 'Thigh', 'unit' => 'Inches'],
            ],
            'rows' => [
                ['size' => 'M', 'values' => ['28 - 31', '40', '20', '19.5', '14', '12.5']],
                ['size' => 'L', 'values' => ['32 - 34', '40.5', '21', '21.5', '15', '13.5']],
                ['size' => 'XL', 'values' => ['35 - 37', '41.5', '22', '22.5', '16', '14.5']],
                ['size' => 'XXL', 'values' => ['38 - 40', '42', '23', '23.5', '17', '15.5']],
            ],
            'note' => self::DEFAULT_NOTE,
        ];
    }

    /**
     * Normalize stored data (new or legacy format) into a chart. Returns null when it has no usable rows.
     *
     * @return SizeChart|null
     */
    public static function normalize(mixed $raw): ?array
    {
        if (! is_array($raw) || $raw === []) {
            return null;
        }

        if (array_is_list($raw)) {
            return self::fromLegacyRows($raw);
        }

        $columns = [];
        foreach (array_values(is_array($raw['columns'] ?? null) ? $raw['columns'] : []) as $column) {
            if (! is_array($column)) {
                continue;
            }
            $columns[] = [
                'label' => self::clean($column['label'] ?? ''),
                'unit' => self::clean($column['unit'] ?? ''),
            ];
        }
        $columns = array_slice($columns, 0, self::MAX_COLUMNS);

        $rows = [];
        foreach (array_values(is_array($raw['rows'] ?? null) ? $raw['rows'] : []) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $size = self::clean($row['size'] ?? '');
            if ($size === '') {
                continue;
            }
            $values = array_values(is_array($row['values'] ?? null) ? $row['values'] : []);
            $rows[] = [
                'size' => $size,
                'values' => array_map(fn (int $i) => self::clean($values[$i] ?? ''), array_keys($columns)),
            ];
        }
        $rows = array_slice($rows, 0, self::MAX_ROWS);

        if ($rows === []) {
            return null;
        }

        // Drop columns that have neither a label nor any value.
        $keep = [];
        foreach ($columns as $i => $column) {
            $hasValue = collect($rows)->contains(fn (array $row) => $row['values'][$i] !== '');
            if ($column['label'] !== '' || $hasValue) {
                $keep[] = $i;
            }
        }

        return [
            'columns' => array_map(fn (int $i) => [
                'label' => $columns[$i]['label'] !== '' ? $columns[$i]['label'] : 'Column '.($i + 1),
                'unit' => $columns[$i]['unit'],
            ], $keep),
            'rows' => array_map(fn (array $row) => [
                'size' => $row['size'],
                'values' => array_map(fn (int $i) => $row['values'][$i], $keep),
            ], $rows),
            'note' => array_key_exists('note', $raw) ? self::clean($raw['note'], 255) : self::DEFAULT_NOTE,
        ];
    }

    /**
     * All stored charts, keyed by scope ("default" or "category_{id}"), normalized.
     *
     * @return array<string, SizeChart>
     */
    public static function storedCharts(): array
    {
        $stored = HomepageSetting::get(self::SETTING_KEY, []);
        if (! is_array($stored)) {
            return [];
        }

        $charts = [];
        foreach ($stored as $scope => $raw) {
            $chart = self::normalize($raw);
            if ($chart !== null) {
                $charts[(string) $scope] = $chart;
            }
        }

        return $charts;
    }

    /**
     * Save (or, when the chart has no rows, remove) the chart for a scope.
     */
    public static function saveForScope(string $scope, mixed $raw): ?array
    {
        $stored = HomepageSetting::get(self::SETTING_KEY, []);
        if (! is_array($stored)) {
            $stored = [];
        }

        $chart = self::normalize($raw);
        if ($chart === null) {
            unset($stored[$scope]);
        } else {
            $stored[$scope] = $chart;
        }

        HomepageSetting::set(self::SETTING_KEY, $stored);

        return $chart;
    }

    /**
     * Resolve the chart for a product, honouring its size_chart_source:
     * - "none": no chart
     * - "custom" (or auto with own rows): the product's own size_chart
     * - "default" / "category_{id}": that saved chart, even without a Size attribute
     * - auto (null), or a selected chart that no longer exists:
     *   category chart -> default chart -> built-in standard (the last two only with a Size attribute)
     *
     * @return SizeChart|null
     */
    public static function resolveForProduct(Product $product, bool $hasSizeAttr = false): ?array
    {
        $source = (string) ($product->size_chart_source ?? '');

        if ($source === self::SOURCE_NONE) {
            return null;
        }

        if ($source === '' || $source === self::SOURCE_CUSTOM) {
            $productChart = self::normalize($product->size_chart);
            if ($productChart !== null) {
                return $productChart;
            }
        }

        $charts = self::storedCharts();

        if ($source === 'default') {
            return $charts['default'] ?? self::standardTopChart();
        }

        if (str_starts_with($source, 'category_') && isset($charts[$source])) {
            return $charts[$source];
        }

        if ($product->category_id && isset($charts['category_'.$product->category_id])) {
            return $charts['category_'.$product->category_id];
        }

        if (! $hasSizeAttr) {
            return null;
        }

        return $charts['default'] ?? self::standardTopChart();
    }

    /**
     * @param  array<int, mixed>  $legacyRows
     * @return SizeChart|null
     */
    private static function fromLegacyRows(array $legacyRows): ?array
    {
        return self::normalize([
            'columns' => [
                ['label' => 'Chest', 'unit' => 'Inches'],
                ['label' => 'Length', 'unit' => 'Inches'],
            ],
            'rows' => array_map(fn ($row) => is_array($row) ? [
                'size' => $row['size'] ?? '',
                'values' => [$row['chest'] ?? '', $row['length'] ?? ''],
            ] : null, $legacyRows),
            'note' => self::DEFAULT_NOTE,
        ]);
    }

    private static function clean(mixed $value, int $maxLength = 50): string
    {
        return mb_substr(trim(is_scalar($value) ? (string) $value : ''), 0, $maxLength);
    }
}
