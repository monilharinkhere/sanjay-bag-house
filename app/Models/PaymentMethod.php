<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $guarded = ['id'];

    protected $hidden = ['config'];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'is_sandbox' => 'boolean',
            'min_order_amount' => 'decimal:2',
            'max_order_amount' => 'decimal:2',
            'extra_fee' => 'decimal:2',
            'config' => 'encrypted:array',
        ];
    }

    public function publicKey(): ?string
    {
        $cfg = $this->config ?? [];

        return match ($this->driver) {
            'razorpay' => $cfg['key_id'] ?? config('services.razorpay.key_id'),
            'stripe' => $cfg['publishable_key'] ?? config('services.stripe.publishable_key'),
            default => null,
        };
    }

    public function isConfiguredForLiveUse(): bool
    {
        if (in_array($this->driver, ['cod', 'manual'], true)) {
            return true;
        }
        $cfg = $this->config ?? [];

        return match ($this->driver) {
            'razorpay' => ! empty($cfg['key_id']) && ! empty($cfg['key_secret']),
            'stripe' => ! empty($cfg['publishable_key']) && ! empty($cfg['secret_key']),
            default => false,
        };
    }
}
