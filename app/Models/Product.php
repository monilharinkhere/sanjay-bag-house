<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'sale_starts_at' => 'datetime',
            'sale_ends_at' => 'datetime',
            'regular_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'tax_rate_override' => 'decimal:2',
            'manage_stock' => 'boolean',
            'allow_backorders' => 'boolean',
            'attributes_config' => 'array',
            'specifications' => 'array',
            'tags' => 'array',
            'sort_order' => 'integer',
            'is_featured' => 'boolean',
            'is_new' => 'boolean',
            'is_trending' => 'boolean',
            'is_demo' => 'boolean',
            'rating_avg' => 'decimal:2',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function primaryCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'primary_category_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class)->withPivot('sort_order');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order');
    }

    public function activeVariants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->where('is_active', true)->orderBy('sort_order');
    }

    public function relations(): HasMany
    {
        return $this->hasMany(ProductRelation::class);
    }

    public function relatedProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_relations', 'product_id', 'related_product_id')
            ->withPivot('relation_type', 'sort_order')
            ->wherePivot('relation_type', 'related')
            ->orderByPivot('sort_order');
    }

    public function upsellProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_relations', 'product_id', 'related_product_id')
            ->withPivot('relation_type', 'sort_order')
            ->wherePivot('relation_type', 'upsell')
            ->orderByPivot('sort_order');
    }

    public function crossSellProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_relations', 'product_id', 'related_product_id')
            ->withPivot('relation_type', 'sort_order')
            ->wherePivot('relation_type', 'cross_sell')
            ->orderByPivot('sort_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(ProductReview::class)->where('status', 'approved')->latest();
    }

    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class)->latest('created_at');
    }

    public function scopePublishedForStorefront(Builder $query): Builder
    {
        return $query
            ->where(function (Builder $q) {
                $q->where('products.status', 'published')
                    ->orWhere(function (Builder $sq) {
                        $sq->where('products.status', 'scheduled')
                            ->whereNotNull('products.published_at')
                            ->where('products.published_at', '<=', now());
                    });
            })
            ->whereIn('products.visibility', ['visible', 'catalog']);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $this->scopePublishedForStorefront($query);
    }

    public function isOnSale(): bool
    {
        if ($this->sale_price === null || (float) $this->sale_price <= 0 || (float) $this->sale_price >= (float) $this->regular_price) {
            return false;
        }
        $now = now();
        if ($this->sale_starts_at && $now->lt($this->sale_starts_at)) {
            return false;
        }
        if ($this->sale_ends_at && $now->gt($this->sale_ends_at)) {
            return false;
        }

        return true;
    }

    public function effectivePrice(): float
    {
        return $this->isOnSale() ? (float) $this->sale_price : (float) $this->regular_price;
    }

    public function discountPercent(): int
    {
        if (! $this->isOnSale() || (float) $this->regular_price <= 0) {
            return 0;
        }

        return (int) round((1 - ((float) $this->sale_price / (float) $this->regular_price)) * 100);
    }

    public function availableStock(): int
    {
        if (! $this->manage_stock) {
            return 9999;
        }

        if ($this->product_type === 'variable' && $this->relationLoaded('variants') && $this->variants->isNotEmpty()) {
            return max(0, (int) $this->variants->where('is_active', true)->sum(fn ($v) => max(0, $v->stock_quantity - $v->reserved_quantity)));
        }

        return max(0, (int) $this->stock_quantity - (int) $this->reserved_quantity);
    }

    public function isInStock(): bool
    {
        if (! $this->manage_stock || $this->allow_backorders) {
            return true;
        }

        return $this->availableStock() > 0;
    }

    public function primaryImageUrl(): string
    {
        $p = $this->featured_image;
        if (! $p && $this->relationLoaded('images') && $this->images->isNotEmpty()) {
            $p = $this->images->first()->path;
        }

        if (! $p) {
            return '/images/placeholder-product.svg';
        }

        if (str_starts_with($p, '/storage/')) {
            return '/uploads/'.ltrim(substr($p, strlen('/storage/')), '/');
        }

        $url = str_starts_with($p, '/') || str_starts_with($p, 'http')
            ? $p
            : '/uploads/'.ltrim($p, '/');

        if (str_starts_with($url, '/demo-assets/') && ! str_contains($url, '?')) {
            $full = public_path(ltrim($url, '/'));
            if (is_file($full)) {
                $url .= '?v='.filemtime($full);
            }
        }

        return $url;
    }

    public function cutoutImageUrl(): string
    {
        $p = $this->featured_image;
        if (! $p && $this->relationLoaded('images') && $this->images->isNotEmpty()) {
            $p = $this->images->first()->path;
        }

        if ($p && str_starts_with($p, '/demo-assets/')) {
            $stem = pathinfo(parse_url($p, PHP_URL_PATH) ?: $p, PATHINFO_FILENAME);
            $cutoutRel = "demo-assets/cutouts/{$stem}.png";
            $cutoutFull = public_path($cutoutRel);
            if (is_file($cutoutFull)) {
                return '/'.$cutoutRel.'?v='.filemtime($cutoutFull);
            }
        }

        return $this->primaryImageUrl();
    }

    public function secondaryImageUrl(): ?string
    {
        if ($this->relationLoaded('images') && $this->images->count() > 1) {
            $p = $this->images->get(1)->path;
            if (str_starts_with($p, '/storage/')) {
                return '/uploads/'.ltrim(substr($p, strlen('/storage/')), '/');
            }

            return str_starts_with($p, '/') || str_starts_with($p, 'http')
                ? $p
                : '/uploads/'.ltrim($p, '/');
        }

        return null;
    }

    public function refreshRatingStats(): void
    {
        $stats = $this->reviews()->where('status', 'approved')
            ->selectRaw('COUNT(*) as cnt, COALESCE(AVG(rating), 0) as avg_rating')
            ->first();

        $this->update([
            'rating_count' => (int) ($stats->cnt ?? 0),
            'rating_avg' => round((float) ($stats->avg_rating ?? 0), 2),
        ]);
    }
}
