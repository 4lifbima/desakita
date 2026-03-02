<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username', 'name', 'email', 'password', 'role', 'is_active'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function hasRole($role)
    {
        return $this->role === $role;
    }

    public function hasAnyRole($roles)
    {
        return in_array($this->role, $roles);
    }

    public function isAdmin()
    {
        return in_array($this->role, ['super_admin', 'admin_desa', 'kepala_desa', 'staff']);
    }

    public function getRoleLabelAttribute()
    {
        $labels = [
            'super_admin' => 'Super Admin',
            'admin_desa' => 'Admin Desa',
            'kepala_desa' => 'Kepala Desa',
            'staff' => 'Staff',
            'masyarakat' => 'Masyarakat',
        ];
        return $labels[$this->role] ?? $this->role;
    }
}
