<?php

use App\Models\Admin;
use App\Models\Category;
use App\Models\HomepageSetting;
use App\Models\Product;
use App\Services\SizeChartService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

beforeEach(function () {
    $this->withoutMiddleware(ValidateCsrfToken::class);
    $this->seed(RolePermissionSeeder::class);

    $this->admin = Admin::create([
        'email' => 'size-chart-admin@example.com',
        'password' => bcrypt('password123'),
    ]);
    $this->admin->assignRole('Super Admin');

    $this->category = Category::create(['name' => 'Pants', 'is_active' => true]);
    $this->scope = 'category_'.$this->category->id;

    $this->sizedProduct = fn (array $attributes = []) => Product::create(array_merge([
        'name' => 'Cargo Pant',
        'slug' => 'cargo-pant-'.uniqid(),
        'category_id' => $this->category->id,
        'price' => 1500,
        'stock' => 10,
        'is_active' => true,
        'variants' => [
            ['combo' => ['Size' => 'M'], 'price' => 1500, 'stock' => 5, 'active' => true],
            ['combo' => ['Size' => 'L'], 'price' => 1500, 'stock' => 5, 'active' => true],
        ],
    ], $attributes));
});

test('admin can save a chart with custom columns, units and note', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.size-charts.update'), [
            'scope' => $this->scope,
            'chart' => json_encode(array_merge(SizeChartService::standardPantChart(), ['note' => 'Measured flat.'])),
        ])
        ->assertRedirect(route('admin.size-charts.index', ['scope' => $this->scope]))
        ->assertSessionHas('success');

    $chart = SizeChartService::storedCharts()[$this->scope];

    expect(array_column($chart['columns'], 'label'))->toBe(['Waist', 'Length', 'Leg Opening', 'Hip', 'High', 'Thigh'])
        ->and($chart['rows'])->toHaveCount(4)
        ->and($chart['rows'][0])->toBe(['size' => 'M', 'values' => ['28 - 31', '40', '20', '19.5', '14', '12.5']]);

    $this->get(route('product.details', ($this->sizedProduct)()->slug))
        ->assertSuccessful()
        ->assertSeeInOrder(['Waist', 'Length', 'Leg Opening', 'Hip', 'High', 'Thigh'])
        ->assertSee('28 - 31')
        ->assertSee('15.5')
        ->assertSee('Measured flat.')
        ->assertDontSee('Chest');
});

test('blank rows and empty unnamed columns are dropped, unnamed columns with values get a name', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.size-charts.update'), [
            'scope' => 'default',
            'chart' => json_encode([
                'columns' => [
                    ['label' => 'Waist', 'unit' => 'Inches'],
                    ['label' => '', 'unit' => ''],
                    ['label' => '', 'unit' => 'cm'],
                ],
                'rows' => [
                    ['size' => 'M', 'values' => ['30', '', '72']],
                    ['size' => '  ', 'values' => ['99', '', '']],
                ],
                'note' => '',
            ]),
        ])
        ->assertSessionHasNoErrors();

    expect(SizeChartService::storedCharts()['default'])->toBe([
        'columns' => [['label' => 'Waist', 'unit' => 'Inches'], ['label' => 'Column 3', 'unit' => 'cm']],
        'rows' => [['size' => 'M', 'values' => ['30', '72']]],
        'note' => '',
    ]);
});

test('clearing all rows removes the category chart so it inherits the default', function () {
    SizeChartService::saveForScope($this->scope, SizeChartService::standardPantChart());

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.size-charts.update'), [
            'scope' => $this->scope,
            'chart' => json_encode(['columns' => [['label' => 'Waist', 'unit' => '']], 'rows' => [], 'note' => '']),
        ])
        ->assertSessionHas('success');

    expect(SizeChartService::storedCharts())->not->toHaveKey($this->scope);

    $this->get(route('product.details', ($this->sizedProduct)()->slug))
        ->assertSee('Chest')
        ->assertDontSee('Waist');
});

test('unknown scopes and invalid chart data are rejected', function (array $payload) {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.size-charts.update'), $payload)
        ->assertSessionHasErrors();

    expect(HomepageSetting::get(SizeChartService::SETTING_KEY))->toBeNull();
})->with([
    'unknown scope' => [['scope' => 'category_999999', 'chart' => json_encode(['columns' => [], 'rows' => [['size' => 'M', 'values' => []]]])]],
    'invalid json' => [['scope' => 'default', 'chart' => '{not json']],
    'too many columns' => [['scope' => 'default', 'chart' => json_encode([
        'columns' => array_fill(0, 13, ['label' => 'X', 'unit' => '']),
        'rows' => [['size' => 'M', 'values' => []]],
    ])]],
    'value too long' => [['scope' => 'default', 'chart' => json_encode([
        'columns' => [['label' => 'Waist', 'unit' => '']],
        'rows' => [['size' => 'M', 'values' => [str_repeat('9', 51)]]],
    ])]],
]);

test('charts saved in the old fixed format still render', function () {
    HomepageSetting::set(SizeChartService::SETTING_KEY, [
        $this->scope => [['size' => 'M', 'chest' => '40', 'length' => '26.5']],
    ]);

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.size-charts.index', ['scope' => $this->scope]))
        ->assertSuccessful()
        ->assertSee('26.5');

    $this->get(route('product.details', ($this->sizedProduct)()->slug))
        ->assertSee('Chest')
        ->assertSee('26.5');
});

test('product custom chart takes priority over the category chart', function () {
    SizeChartService::saveForScope($this->scope, SizeChartService::standardPantChart());

    $product = ($this->sizedProduct)(['size_chart' => [['size' => 'M', 'chest' => '41.25', 'length' => '27']]]);

    $this->get(route('product.details', $product->slug))
        ->assertSee('41.25')
        ->assertDontSee('Leg Opening');
});

test('admin size chart page renders presets and the active chart', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.size-charts.index', ['scope' => $this->scope]))
        ->assertSuccessful()
        ->assertSee('Paste from Excel / Sheet')
        ->assertSee('Leg Opening')
        ->assertSee('uses the <strong>Default</strong> chart', false);
});

/**
 * @return array<string, mixed>
 */
function sizeChartProductPayload(int $categoryId, array $overrides = []): array
{
    return array_merge([
        'name' => 'Chart Picker Product',
        'category_id' => $categoryId,
        'price' => 1500,
        'stock' => 10,
        'is_active' => '1',
    ], $overrides);
}

test('admin can pin a product to a saved chart from another category', function () {
    SizeChartService::saveForScope($this->scope, SizeChartService::standardPantChart());
    $otherCategory = Category::create(['name' => 'Hoodie', 'is_active' => true]);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), sizeChartProductPayload($otherCategory->id, [
            'size_chart_source' => $this->scope,
            'size_chart' => [['size' => 'M', 'chest' => '99', 'length' => '99']],
        ]))
        ->assertRedirect(route('admin.products.index'));

    $product = Product::where('name', 'Chart Picker Product')->sole();
    expect($product->size_chart_source)->toBe($this->scope)
        ->and($product->size_chart)->toBeNull();

    // Shown even though the product has no Size option, and the ignored custom rows are not used
    $this->get(route('product.details', $product->slug))
        ->assertSee('View Size Chart')
        ->assertSee('Leg Opening')
        ->assertDontSee('>99<', false);
});

test('admin can turn the size chart off for a product', function () {
    SizeChartService::saveForScope($this->scope, SizeChartService::standardPantChart());

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), sizeChartProductPayload($this->category->id, ['size_chart_source' => 'none']))
        ->assertRedirect(route('admin.products.index'));

    $product = Product::where('name', 'Chart Picker Product')->sole();
    expect($product->size_chart_source)->toBe('none');

    $this->get(route('product.details', $product->slug))
        ->assertSuccessful()
        ->assertDontSee('View Size Chart');
});

test('auto and empty custom selections are stored as auto', function (string $source) {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), sizeChartProductPayload($this->category->id, [
            'size_chart_source' => $source,
            'size_chart' => [['size' => '', 'chest' => '', 'length' => '']],
        ]))
        ->assertRedirect(route('admin.products.index'));

    $product = Product::where('name', 'Chart Picker Product')->sole();
    expect($product->size_chart_source)->toBeNull()
        ->and($product->size_chart)->toBeNull();
})->with(['auto', 'custom']);

test('switching a product from custom to auto drops its own rows', function () {
    $product = ($this->sizedProduct)(['size_chart' => [['size' => 'M', 'chest' => '41.25', 'length' => '27']], 'size_chart_source' => 'custom']);

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.products.update', $product), sizeChartProductPayload($this->category->id, [
            'name' => $product->name,
            'slug' => $product->slug,
            'size_chart_source' => 'auto',
            'size_chart' => [['size' => 'M', 'chest' => '41.25', 'length' => '27']],
        ]))
        ->assertRedirect(route('admin.products.index'));

    expect($product->fresh()->size_chart)->toBeNull()
        ->and($product->fresh()->size_chart_source)->toBeNull();
});

test('unknown size chart sources are rejected', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.products.store'), sizeChartProductPayload($this->category->id, ['size_chart_source' => 'category_999999']))
        ->assertSessionHasErrors('size_chart_source');

    expect(Product::count())->toBe(0);
});

test('a product pinned to a chart that was later removed falls back to auto', function () {
    $product = ($this->sizedProduct)(['size_chart_source' => 'category_999999']);

    $this->get(route('product.details', $product->slug))
        ->assertSee('View Size Chart')
        ->assertSee('Chest');
});

test('product forms show the size chart picker with the current selection', function () {
    SizeChartService::saveForScope($this->scope, SizeChartService::standardPantChart());
    $product = ($this->sizedProduct)(['size_chart_source' => $this->scope]);

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.products.create'))
        ->assertSuccessful()
        ->assertSee('Which size chart should this product show?')
        ->assertSee('Pants chart');

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.products.edit', $product))
        ->assertSuccessful()
        ->assertSee('<option value="'.$this->scope.'" selected', false);
});
