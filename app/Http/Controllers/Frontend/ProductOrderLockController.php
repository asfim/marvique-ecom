<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\ProductOrderLockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductOrderLockController extends Controller
{
    /**
     * Report which of the given cart products are temporarily restricted for the current customer.
     */
    public function check(Request $request, ProductOrderLockService $lockService): JsonResponse
    {
        $validated = $request->validate([
            'product_ids' => 'required|array|max:100',
            'product_ids.*' => 'integer',
        ]);

        $locks = $lockService->activeLocksFor(
            $validated['product_ids'],
            auth()->id(),
            $lockService->resolveGuestToken($request),
        );

        return response()->json([
            'success' => true,
            'message' => ProductOrderLockService::RESTRICTION_MESSAGE,
            'restricted_products' => $lockService->present($locks),
        ]);
    }
}
