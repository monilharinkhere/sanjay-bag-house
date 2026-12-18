<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_visible' => 'boolean',
            'is_demo' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    public function primaryProducts(): HasMany
    {
        return $this->hasMany(Product::class, 'primary_category_id');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }

    public function imageUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }
        if (str_starts_with($this->image_path, '/storage/')) {
            return '/uploads/'.ltrim(substr($this->image_path, strlen('/storage/')), '/');
        }

        return str_starts_with($this->image_path, '/') || str_starts_with($this->image_path, 'http')
            ? $this->image_path
            : '/uploads/'.ltrim($this->image_path, '/');
    }

    public function cutoutImageUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, '/demo-assets/')) {
            $stem = pathinfo(parse_url($this->image_path, PHP_URL_PATH) ?: $this->image_path, PATHINFO_FILENAME);
            $cutoutRel = "demo-assets/cutouts/{$stem}.png";
            $cutoutFull = public_path($cutoutRel);
            if (is_file($cutoutFull)) {
                return '/'.$cutoutRel.'?v='.filemtime($cutoutFull);
            }
        }

        return $this->imageUrl();
    }

    public function bannerUrl(): ?string
    {
        $p = $this->banner_path ?: $this->image_path;
        if (! $p) {
            return null;
        }
        if (str_starts_with($p, '/storage/')) {
            return '/uploads/'.ltrim(substr($p, strlen('/storage/')), '/');
        }

        return str_starts_with($p, '/') || str_starts_with($p, 'http')
            ? $p
            : '/uploads/'.ltrim($p, '/');
    }

    public function breadcrumbs(): array
    {
        $trail = [];
        $current = $this;
        $guard = 0;
        while ($current && $guard < 10) {
            array_unshift($trail, $current);
            $current = $current->parent;
            $guard++;
        }

        return $trail;
    }
}
