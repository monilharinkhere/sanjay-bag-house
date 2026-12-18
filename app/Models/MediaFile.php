<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class MediaFile extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_demo' => 'boolean',
            'size_bytes' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
        ];
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(MediaFolder::class, 'folder_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function productImages(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'media_file_id');
    }

    public function url(): string
    {
        if (str_starts_with($this->path, '/storage/')) {
            return '/uploads/'.ltrim(substr($this->path, strlen('/storage/')), '/');
        }
        if (str_starts_with($this->path, 'http://') || str_starts_with($this->path, 'https://') || str_starts_with($this->path, '/')) {
            return $this->path;
        }

        return '/uploads/'.ltrim($this->path, '/');
    }

    public function webpUrl(): ?string
    {
        if (! $this->webp_path) {
            return null;
        }
        if (str_starts_with($this->webp_path, '/storage/')) {
            return '/uploads/'.ltrim(substr($this->webp_path, strlen('/storage/')), '/');
        }
        if (str_starts_with($this->webp_path, '/')) {
            return $this->webp_path;
        }

        return '/uploads/'.ltrim($this->webp_path, '/');
    }

    public function humanSize(): string
    {
        $bytes = $this->size_bytes;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1).' KB';
        }

        return $bytes.' B';
    }
}
