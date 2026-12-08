<?php

namespace App\Models;

use App\Services\BulkSmsService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Log;

class Order extends Model
{
    protected static function booted(): void
    {
        static::saving(function (Order $order) {
            if ($order->isDirty('order_status') && $order->order_status === 'cancelled' && $order->cancel_request_status === 'pending') {
                $order->cancel_request_status = 'approved';
            }

            if ($order->isDirty('order_status') && in_array($order->order_status, ['cancelled', 'returned'], true) && $order->cancel_request_status !== 'approved') {
                $order->is_fraud = true;
                if (empty($order->fraud_reason)) {
                    $order->fraud_reason = 'Order Cancellation / Return: Order marked as '.ucfirst($order->order_status).'.';
                }
            }
        });

        static::created(function (Order $order) {
            $decreasing = ['confirmed', 'delivered'];
            if (in_array($order->order_status, $decreasing)) {
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->decrement('stock', $item->quantity);
                    }
                }
            }
        });

        static::updated(function (Order $order) {
            if ($order->isDirty('order_status')) {
                $oldStatus = $order->getOriginal('order_status');
                $newStatus = $order->order_status;

                $decreasing = ['confirmed', 'delivered'];

                $wasDecreased = in_array($oldStatus, $decreasing);
                $shouldBeDecreased = in_array($newStatus, $decreasing);

                if (! $wasDecreased && $shouldBeDecreased) {
                    foreach ($order->items as $item) {
                        if ($item->product) {
                            $item->product->decrement('stock', $item->quantity);
                        }
                    }
                } elseif ($wasDecreased && ! $shouldBeDecreased) {
                    foreach ($order->items as $item) {
                        if ($item->product) {
                            $item->product->increment('stock', $item->quantity);
                        }
                    }
                }
            }

            if ($order->isDirty('order_status') && $order->order_status === 'delivered') {
                try {
                    $settings = HomepageSetting::get('sms_settings', []);
                    if (! empty($settings['enabled'])) {
                        $message = strtr($settings['message_template'] ?? '', [
                            '{customer_name}' => $order->customer_name,
                            '{invoice_no}' => $order->invoice_no,
                            '{total_amount}' => number_format($order->total, 2),
                            '{order_status}' => $order->order_status,
                        ]);

                        $sms = new BulkSmsService;
                        $sms->send($order->customer_phone, $message);
                    }
                } catch (\Exception $e) {
                    Log::error('Failed to process order delivered SMS: '.$e->getMessage());
                }
            }
        });

        static::deleting(function (Order $order) {
            $decreasing = ['confirmed', 'delivered'];
            if (in_array($order->order_status, $decreasing)) {
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->increment('stock', $item->quantity);
                    }
                }
            }
        });
    }

    protected $fillable = [
        'user_id',
        'ip_address',
        'is_fraud',
        'fraud_reason',
        'invoice_no',
        'customer_name',
        'customer_phone',
        'customer_address',
        'order_notes',
        'shipping_method',
        'shipping_cost',
        'payment_method',
        'payment_status',
        'order_status',
        'cancel_request_status',
        'cancel_reason',
        'cancel_requested_at',
        'coupon_code',
        'discount_amount',
        'subtotal',
        'tax',
        'total',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_content',
    ];

    protected function casts(): array
    {
        return [
            'is_fraud' => 'boolean',
            'cancel_requested_at' => 'datetime',
        ];
    }

    public function canRequestCancel(): bool
    {
        return in_array($this->order_status, ['pending', 'confirmed'], true) && $this->cancel_request_status === null;
    }

    public function isIpBlocked(): bool
    {
        if (empty($this->ip_address)) {
            return false;
        }

        return BlockedIp::isBlocked($this->ip_address);
    }

    public function isFlaggedAsFraud(): bool
    {
        return (bool) $this->is_fraud || $this->isIpBlocked();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateInvoiceNo(): string
    {
        $prefix = 'INV-'.date('Ymd').'-';
        $lastOrder = self::where('invoice_no', 'like', $prefix.'%')
            ->orderBy('id', 'desc')
            ->first();

        if ($lastOrder) {
            $lastNumber = (int) str_replace($prefix, '', $lastOrder->invoice_no);

            return $prefix.str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        }

        return $prefix.'0001';
    }
}
