<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoRedirect extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'last_hit_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }
}
