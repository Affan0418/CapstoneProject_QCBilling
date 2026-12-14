<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public const ROLE_REGION = 'region';
    public const ROLE_BRANCH = 'admin_branch';
    public const ROLE_AGENCY = 'agency';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'branch_id',
        'agency_id',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Relasi
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    // Helper pengecekan role (berguna di Controller & Blade)
    public function isRegion(): bool
    {
        return $this->role === self::ROLE_REGION;
    }

    public function isBranch(): bool
    {
        return $this->role === self::ROLE_BRANCH;
    }

    public function isAgency(): bool
    {
        return $this->role === self::ROLE_AGENCY;
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }
}