<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function mediaFile(): BelongsTo
    {
        return $this->belongsTo(MediaFile::class);
    }

    public function url(): string
    {
        if (str_starts_with($this->path, '/storage/')) {
            return '/uploads/'.ltrim(substr($this->path, strlen('/storage/')), '/');
        }

        return str_starts_with($this->path, '/') || str_starts_with($this->path, 'http')
            ? $this->path
            : '/uploads/'.ltrim($this->path, '/');
    }
}
