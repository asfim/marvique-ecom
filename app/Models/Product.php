<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $fillable = [
        'name', 'category_id', 'sub_category_id', 'brand_id', 'buy_price', 'price',
        'discount_type', 'discount_value', 'discount_start_date', 'discount_expiry_date',
        'stock', 'sales_count', 'slug', 'sku', 'variants', 'image', 'images', 'video_path', 'youtube_url',
        'is_active', 'is_featured', 'is_new_arrival', 'is_free_shipping',
        'short_description', 'description', 'specifications', 'size_chart', 'size_chart_source',
    ];

    protected function casts(): array
    {
        return [
            'variants' => 'array',
            'images' => 'array',
            'specifications' => 'array',
            'size_chart' => 'array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_new_arrival' => 'boolean',
            'is_free_shipping' => 'boolean',
            'discount_start_date' => 'datetime',
            'discount_expiry_date' => 'datetime',
        ];
    }

    public function getHasActiveDiscountAttribute(): bool
    {
        if (! $this->discount_type || $this->discount_value <= 0) {
            return false;
        }

        $now = now();

        if ($this->discount_start_date && $this->discount_start_date->gt($now)) {
            return false;
        }

        if ($this->discount_expiry_date && $this->discount_expiry_date->lt($now)) {
            return false;
        }

        return true;
    }

    public function getHasAnyDiscountAttribute(): bool
    {
        if ($this->has_active_discount) {
            return true;
        }

        if (is_array($this->variants)) {
            $now = now();
            foreach ($this->variants as $variant) {
                if (isset($variant['combo']) && ! empty($variant['discount_type']) && (float) ($variant['discount'] ?? 0) > 0) {
                    $startDate = ! empty($variant['discount_start']) ? Carbon::parse($variant['discount_start']) : null;
                    $endDate = ! empty($variant['discount_end']) ? Carbon::parse($variant['discount_end']) : null;

                    $isActive = true;
                    if ($startDate && $startDate->gt($now)) {
                        $isActive = false;
                    }
                    if ($endDate && $endDate->lt($now)) {
                        $isActive = false;
                    }

                    if ($isActive) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    public function scopeFrontendActive($query)
    {
        return $query->where('is_active', true);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function landingPage(): HasOne
    {
        return $this->hasOne(ProductLandingPage::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    protected static function booted()
    {
        static::creating(function (Product $product) {
            if (empty($product->slug)) {
                $product->slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $product->name)));
            }
        });

        static::updating(function (Product $product) {
            if (empty($product->slug)) {
                $product->slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $product->name)));
            }
        });
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function getAverageRatingAttribute(): float
    {
        return round($this->reviews_avg_rating ?? 0, 1);
    }

    public function getReviewsCountAttribute(): int
    {
        return (int) ($this->reviews_count ?? 0);
    }

    public function getIsVariableAttribute(): bool
    {
        return count($this->attribute_groups) > 0;
    }

    /**
     * @return array<string, list<string>>
     */
    public function getAttributeGroupsAttribute(): array
    {
        if (! is_array($this->variants) || empty($this->variants)) {
            return [];
        }

        $groups = [];

        foreach ($this->variants as $variant) {
            if (! is_array($variant)) {
                continue;
            }

            if (isset($variant['active']) && ! $variant['active']) {
                continue;
            }

            if (isset($variant['combo']) && is_array($variant['combo'])) {
                foreach ($variant['combo'] as $attrName => $attrValue) {
                    $attrName = trim((string) $attrName);
                    $attrValue = trim((string) $attrValue);
                    if ($attrName !== '' && $attrValue !== '') {
                        $groups[$attrName] ??= [];
                        if (! in_array($attrValue, $groups[$attrName], true)) {
                            $groups[$attrName][] = $attrValue;
                        }
                    }
                }
            } elseif (! empty($variant['label']) && ! empty($variant['value'])) {
                $attrName = trim((string) $variant['label']);
                $attrValue = trim((string) $variant['value']);
                $groups[$attrName] ??= [];
                if (! in_array($attrValue, $groups[$attrName], true)) {
                    $groups[$attrName][] = $attrValue;
                }
            }
        }

        return $groups;
    }

    public function getEffectivePriceAttribute(): float
    {
        $basePrice = (float) $this->price;
        $computedBase = $this->applyDiscount($basePrice, $this->discount_type, (float) $this->discount_value, $this->has_active_discount);

        $variantPrices = [];
        if (is_array($this->variants)) {
            $now = now();
            foreach ($this->variants as $variant) {
                if (! is_array($variant) || ! isset($variant['combo'])) {
                    continue;
                }
                if (isset($variant['active']) && ! $variant['active']) {
                    continue;
                }
                $vPrice = isset($variant['price']) && (float) $variant['price'] > 0 ? (float) $variant['price'] : $basePrice;
                $vDiscountType = $variant['discount_type'] ?? null;
                $vDiscountVal = (float) ($variant['discount'] ?? 0);
                $vActive = ! empty($vDiscountType) && $vDiscountVal > 0;
                if ($vActive) {
                    if (! empty($variant['discount_start']) && Carbon::parse($variant['discount_start'])->gt($now)) {
                        $vActive = false;
                    }
                    if (! empty($variant['discount_end']) && Carbon::parse($variant['discount_end'])->lt($now)) {
                        $vActive = false;
                    }
                }
                $variantPrices[] = $this->applyDiscount($vPrice, $vDiscountType, $vDiscountVal, $vActive);
            }
        }

        if (! empty($variantPrices)) {
            return min($variantPrices);
        }

        return $computedBase;
    }

    public function getRegularPriceAttribute(): float
    {
        $basePrice = (float) $this->price;

        $variantPrices = [];
        if (is_array($this->variants)) {
            foreach ($this->variants as $variant) {
                if (! is_array($variant) || ! isset($variant['combo'])) {
                    continue;
                }
                if (isset($variant['active']) && ! $variant['active']) {
                    continue;
                }
                if (isset($variant['price']) && (float) $variant['price'] > 0) {
                    $variantPrices[] = (float) $variant['price'];
                }
            }
        }

        if (! empty($variantPrices)) {
            return min($variantPrices);
        }

        return $basePrice;
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        if (! empty($this->image)) {
            return $this->resolveImageUrl($this->image);
        }

        if (is_array($this->variants)) {
            foreach ($this->variants as $variant) {
                if (! is_array($variant) || empty($variant['image'])) {
                    continue;
                }
                if (isset($variant['active']) && ! $variant['active']) {
                    continue;
                }

                return $this->resolveImageUrl((string) $variant['image']);
            }
            foreach ($this->variants as $variant) {
                if (is_array($variant) && ! empty($variant['image'])) {
                    return $this->resolveImageUrl((string) $variant['image']);
                }
            }
        }

        if (is_array($this->images)) {
            foreach ($this->images as $img) {
                if (! empty($img)) {
                    return $this->resolveImageUrl((string) $img);
                }
            }
        }

        return asset('frontend/images/hodie-1.jpeg');
    }

    /**
     * @return list<string>
     */
    public function getGalleryImageUrlsAttribute(): array
    {
        $urls = [];

        if (! empty($this->image)) {
            $urls[] = $this->resolveImageUrl($this->image);
        }

        if (is_array($this->images)) {
            foreach ($this->images as $img) {
                if (! empty($img)) {
                    $url = $this->resolveImageUrl((string) $img);
                    if (! in_array($url, $urls, true)) {
                        $urls[] = $url;
                    }
                }
            }
        }

        if (is_array($this->variants)) {
            foreach ($this->variants as $variant) {
                if (is_array($variant) && ! empty($variant['image'])) {
                    $url = $this->resolveImageUrl((string) $variant['image']);
                    if (! in_array($url, $urls, true)) {
                        $urls[] = $url;
                    }
                }
            }
        }

        if (empty($urls)) {
            $urls[] = asset('frontend/images/hodie-1.jpeg');
        }

        return $urls;
    }

    public function getVideoUrlAttribute(): ?string
    {
        if (empty($this->video_path)) {
            return null;
        }

        return $this->resolveImageUrl((string) $this->video_path);
    }

    public function getYoutubeVideoIdAttribute(): ?string
    {
        $url = trim((string) ($this->youtube_url ?? ''));
        if ($url === '') {
            return null;
        }

        if (preg_match('/(?:youtube\.com\/(?:watch\?.*?v=|embed\/|shorts\/|v\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/i', $url, $matches)) {
            return $matches[1];
        }

        if (preg_match('/^[A-Za-z0-9_-]{11}$/', $url)) {
            return $url;
        }

        return null;
    }

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        $id = $this->youtube_video_id;
        if (! $id) {
            return null;
        }

        return "https://www.youtube.com/embed/{$id}?autoplay=1&mute=1&loop=1&playlist={$id}&playsinline=1&rel=0&modestbranding=1";
    }

    public function getYoutubeThumbnailUrlAttribute(): ?string
    {
        $id = $this->youtube_video_id;

        return $id ? "https://img.youtube.com/vi/{$id}/hqdefault.jpg" : null;
    }

    public function getHasVideoAttribute(): bool
    {
        return $this->video_url !== null || $this->youtube_embed_url !== null;
    }

    private function resolveImageUrl(string $path): string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset('storage/'.ltrim($path, '/'));
    }

    private function applyDiscount(float $price, ?string $type, float $value, bool $isActive): float
    {
        if (! $isActive || $value <= 0) {
            return $price;
        }

        if ($type === 'percent') {
            return max(0.0, round($price - ($price * ($value / 100)), 2));
        }

        if (in_array($type, ['fixed', 'flat'], true)) {
            return max(0.0, round($price - $value, 2));
        }

        return $price;
    }
}
