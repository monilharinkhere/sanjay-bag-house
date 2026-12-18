<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class Brand extends Model
{
    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::saving(function (Brand $brand): void {
            if ($brand->isDirty('is_active') && ! $brand->isDirty('is_visible')) {
                $brand->is_visible = (bool) $brand->is_active;
            } elseif ($brand->isDirty('is_visible') && ! $brand->isDirty('is_active')) {
                $brand->is_active = (bool) $brand->is_visible;
            } elseif ($brand->is_visible === null && $brand->is_active !== null) {
                $brand->is_visible = (bool) $brand->is_active;
            }
        });
    }

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'is_visible' => 'boolean',
            'is_demo' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeVisible(Builder $query): Builder
    {
        if (Schema::hasColumn('brands', 'is_visible')) {
            return $query->where('brands.is_visible', true);
        }

        return $query->where('brands.is_active', true);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function logoUrl(): ?string
    {
        if (! $this->logo_path) {
            return null;
        }
        if (str_starts_with($this->logo_path, '/storage/')) {
            return '/uploads/'.ltrim(substr($this->logo_path, strlen('/storage/')), '/');
        }

        return str_starts_with($this->logo_path, '/') || str_starts_with($this->logo_path, 'http')
            ? $this->logo_path
            : '/uploads/'.ltrim($this->logo_path, '/');
    }
}
