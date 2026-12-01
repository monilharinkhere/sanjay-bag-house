<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerAddress extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_default_shipping' => 'boolean',
            'is_default_billing' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function formatted(): string
    {
        return collect([
            $this->recipient_name,
            $this->company,
            $this->line1,
            $this->line2,
            "{$this->city}, {$this->state} {$this->postal_code}",
            $this->country_code,
        ])->filter()->implode(', ');
    }
}
