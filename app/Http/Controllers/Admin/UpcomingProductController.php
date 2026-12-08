<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\HomepageSetting;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class UpcomingProductController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view-products|manage-homepage-settings,admin'),
        ];
    }

    public function index(): View
    {
        $products = Product::frontendActive()
            ->with('category')
            ->latest()
            ->get();

        $savedIds = HomepageSetting::get('upcoming_product_ids', []);
        $boundIds = is_array($savedIds)
            ? array_values(array_unique(array_map('intval', $savedIds)))
            : [];

        $boundProducts = collect();
        if ($boundIds !== []) {
            $byId = $products->keyBy('id');
            foreach ($boundIds as $id) {
                if ($byId->has($id)) {
                    $boundProducts->push($byId->get($id));
                }
            }
        }

        return view('backend.upcoming-products.index', compact('products', 'boundIds', 'boundProducts'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_ids' => ['nullable', 'array'],
            'product_ids.*' => ['integer', 'exists:products,id'],
            'order' => ['nullable', 'array'],
            'order.*' => ['nullable', 'integer', 'min:1'],
        ]);

        $selectedIds = array_values(array_unique(array_map('intval', $validated['product_ids'] ?? [])));
        $orderMap = $validated['order'] ?? [];

        usort($selectedIds, function (int $a, int $b) use ($orderMap): int {
            $orderA = isset($orderMap[$a]) && $orderMap[$a] !== '' ? (int) $orderMap[$a] : PHP_INT_MAX;
            $orderB = isset($orderMap[$b]) && $orderMap[$b] !== '' ? (int) $orderMap[$b] : PHP_INT_MAX;

            return $orderA <=> $orderB;
        });

        HomepageSetting::set('upcoming_product_ids', $selectedIds);
        ActivityLog::log('homepage_updated', 'Updated bound Upcoming Releases products ('.count($selectedIds).' selected)');

        return redirect()
            ->route('admin.upcoming-products.index')
            ->with('success', count($selectedIds) > 0
                ? 'Upcoming Releases products bound successfully ('.count($selectedIds).' products).'
                : 'Cleared custom Upcoming Releases binding — showing automatic latest releases.');
    }
}
