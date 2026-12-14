<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A temporary per-customer purchase restriction on a product, created when an order is placed.
 */
class ProductOrderLock extends Model
{
    use MassPrunable;

    protected $fillable = [
        'product_id',
        'order_id',
        'user_id',
        'guest_token',
        'customer_phone',
        'ordered_at',
        'expires_at',
    ];

    /**
     * @return array{ordered_at: 'datetime', expires_at: 'datetime'}
     */
    protected function casts(): array
    {
        return [
            'ordered_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Locks that have not expired and whose order is still a successfully placed order
     * (not cancelled, and without a failed or cancelled payment).
     *
     * @param  Builder<ProductOrderLock>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('expires_at', '>', now())
            ->whereHas('order', function (Builder $orderQuery) {
                $orderQuery->where('order_status', '!=', 'cancelled')
                    ->whereNotIn('payment_status', ['failed', 'cancelled']);
            });
    }

    /**
     * Expired locks are kept for a day for auditing, then pruned.
     *
     * @return Builder<ProductOrderLock>
     */
    public function prunable(): Builder
    {
        return static::where('expires_at', '<=', now()->subDay());
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
