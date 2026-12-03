<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected ?array $cachedPermissionSlugs = null;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_demo' => 'boolean',
            'tags' => 'array',
            'two_factor_enabled' => 'boolean',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
        ];
    }

    public function customerGroup(): BelongsTo
    {
        return $this->belongsTo(CustomerGroup::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(CustomerAddress::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(AdminActivityLog::class);
    }

    public function dashboardPreference(): HasOne
    {
        return $this->hasOne(DashboardPreference::class);
    }

    public function isStaff(): bool
    {
        if ($this->is_admin) {
            return true;
        }

        return $this->relationLoaded('roles')
            ? $this->roles->isNotEmpty()
            : $this->roles()->exists();
    }

    public function isSuperAdmin(): bool
    {
        if (! $this->is_admin) {
            return false;
        }

        return $this->roles->contains('slug', 'super-admin') || $this->roles()->doesntExist();
    }

    public function hasRole(string|array $slugs): bool
    {
        $slugs = (array) $slugs;

        return $this->roles->whereIn('slug', $slugs)->isNotEmpty();
    }

    public function hasPermission(string $permissionSlug): bool
    {
        if ($this->status !== 'active' || ! $this->isStaff()) {
            return false;
        }

        if ($this->isSuperAdmin()) {
            return true;
        }

        if ($this->cachedPermissionSlugs === null) {
            $this->loadMissing('roles.permissions');
            $this->cachedPermissionSlugs = $this->roles
                ->flatMap(fn (Role $role) => $role->permissions->pluck('slug'))
                ->unique()
                ->values()
                ->all();
        }

        if (in_array($permissionSlug, $this->cachedPermissionSlugs, true)) {
            return true;
        }

        // Module wildcard e.g. products.manage grants products.*
        if (str_contains($permissionSlug, '.')) {
            [$module] = explode('.', $permissionSlug, 2);
            if (in_array("{$module}.manage", $this->cachedPermissionSlugs, true)) {
                return true;
            }
        }

        return false;
    }

    public function totalSpent(): float
    {
        return (float) $this->orders()
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->sum('grand_total');
    }
}
