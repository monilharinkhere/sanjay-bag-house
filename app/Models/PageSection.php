<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'is_demo' => 'boolean',
            'content' => 'array',
            'design' => 'array',
            'published_snapshot' => 'array',
        ];
    }

    public function resolvedData(bool $previewDraft = false): array
    {
        if (! $previewDraft && $this->status === 'draft' && ! empty($this->published_snapshot)) {
            return $this->published_snapshot;
        }

        return [
            'layout_variant' => $this->layout_variant,
            'content' => $this->content ?? [],
            'design' => $this->design ?? [],
        ];
    }
}
