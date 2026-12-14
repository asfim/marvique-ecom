<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductOrderLock;
use Closure;
use Illuminate\Contracts\Cache\Lock;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

/**
 * Prevents a customer from re-ordering the same product within a fixed window after a successful order.
 *
 * A customer is matched by any of: authenticated user ID, a persistent (encrypted) guest browser cookie,
 * or — at final order submission only — the normalized phone number used on the order.
 */
class ProductOrderLockService
{
    public const LOCK_HOURS = 6;

    public const GUEST_COOKIE = 'mq_guest_id';

    public const GUEST_COOKIE_MINUTES = 60 * 24 * 365;

    public const RESTRICTION_MESSAGE = 'You have already ordered this product. You can order it again after 6 hours.';

    public function __construct(public int $lockWaitSeconds = 10) {}

    /**
     * Read the guest browser identifier, issuing a new persistent cookie when missing or malformed.
     */
    public function resolveGuestToken(Request $request): string
    {
        $token = $request->cookie(self::GUEST_COOKIE);

        if (! is_string($token) || ! Str::isUuid($token)) {
            $token = (string) Str::uuid();
            Cookie::queue(self::GUEST_COOKIE, $token, self::GUEST_COOKIE_MINUTES);
        }

        return $token;
    }

    /**
     * Active locks for the given customer, keyed by product ID (the lock expiring last wins).
     *
     * @param  array<int, mixed>  $productIds
     * @return Collection<int, ProductOrderLock>
     */
    public function activeLocksFor(array $productIds, ?int $userId, ?string $guestToken, ?string $customerPhone = null): Collection
    {
        $productIds = $this->normalizeProductIds($productIds);

        if ($productIds === [] || ($userId === null && empty($guestToken) && empty($customerPhone))) {
            return collect();
        }

        return ProductOrderLock::query()
            ->active()
            ->whereIn('product_id', $productIds)
            ->where(function ($query) use ($userId, $guestToken, $customerPhone) {
                if ($userId !== null) {
                    $query->orWhere('user_id', $userId);
                }
                if (! empty($guestToken)) {
                    $query->orWhere('guest_token', $guestToken);
                }
                if (! empty($customerPhone)) {
                    $query->orWhere('customer_phone', $customerPhone);
                }
            })
            ->with('product:id,name')
            ->orderByDesc('expires_at')
            ->get()
            ->unique('product_id')
            ->keyBy('product_id');
    }

    /**
     * Record a lock for every distinct, existing product in a newly placed order.
     *
     * @param  array<int, mixed>  $productIds
     */
    public function lockOrderedProducts(Order $order, array $productIds, ?string $guestToken): void
    {
        $existingProductIds = Product::whereIn('id', $this->normalizeProductIds($productIds))->pluck('id');
        $orderedAt = $order->created_at ?? now();

        foreach ($existingProductIds as $productId) {
            ProductOrderLock::create([
                'product_id' => $productId,
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'guest_token' => $guestToken,
                'customer_phone' => $order->customer_phone,
                'ordered_at' => $orderedAt,
                'expires_at' => $orderedAt->copy()->addHours(self::LOCK_HOURS),
            ]);
        }
    }

    /**
     * Run the callback while holding atomic locks for every customer identity, so that simultaneous
     * checkout requests from the same customer are processed one at a time.
     *
     * @template TReturn
     *
     * @param  array<int, string|null>  $identityKeys
     * @param  Closure(): TReturn  $callback
     * @return TReturn
     *
     * @throws LockTimeoutException
     */
    public function whileHoldingCustomerLocks(array $identityKeys, Closure $callback): mixed
    {
        $cacheKeys = collect($identityKeys)
            ->filter()
            ->map(fn (string $identity) => 'checkout-customer-lock:'.sha1($identity))
            ->unique()
            ->sort()
            ->values();

        /** @var array<int, Lock> $acquired */
        $acquired = [];

        try {
            foreach ($cacheKeys as $cacheKey) {
                $lock = Cache::lock($cacheKey, 20);
                $lock->block($this->lockWaitSeconds);
                $acquired[] = $lock;
            }

            return $callback();
        } finally {
            foreach (array_reverse($acquired) as $lock) {
                $lock->release();
            }
        }
    }

    /**
     * Shape locks for the storefront. Remaining time is computed on the server so the client
     * never depends on the device clock.
     *
     * @param  Collection<int, ProductOrderLock>  $locks
     * @return array<int, array{product_id: int, product_name: string|null, expires_at: string, remaining_seconds: int}>
     */
    public function present(Collection $locks): array
    {
        $now = now();

        return $locks->values()->map(fn (ProductOrderLock $lock) => [
            'product_id' => (int) $lock->product_id,
            'product_name' => $lock->product?->name,
            'expires_at' => $lock->expires_at->toIso8601String(),
            'remaining_seconds' => max(0, (int) ceil($now->diffInSeconds($lock->expires_at, false))),
        ])->all();
    }

    /**
     * @param  array<int, mixed>  $productIds
     * @return array<int, int>
     */
    private function normalizeProductIds(array $productIds): array
    {
        return collect($productIds)
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->values()
            ->all();
    }
}
