<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Collection extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'rules' => 'array',
            'is_featured' => 'boolean',
            'is_visible' => 'boolean',
            'is_demo' => 'boolean',
        ];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->withPivot('sort_order')
            ->orderByPivot('sort_order');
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

        return str_starts_with($this->image_path, '/') || str_starts_with($this->image_path, 'http')
            ? $this->image_path
            : '/storage/'.ltrim($this->image_path, '/');
    }

    public function bannerUrl(): ?string
    {
        $p = $this->banner_path ?: $this->image_path;
        if (! $p) {
            return null;
        }

        return str_starts_with($p, '/') || str_starts_with($p, 'http')
            ? $p
            : '/storage/'.ltrim($p, '/');
    }
}
