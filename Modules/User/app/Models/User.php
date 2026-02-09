<?php

namespace Modules\User\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Modules\Order\Models\Order;
use Modules\User\app\Enums\UserRole;

// use Modules\User\Database\Factories\UserFactory;

class User extends Authenticatable
{
    use HasFactory , HasApiTokens;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'username',
        'mobile',
        'password',
        'is_active',
        'role',
    ];

    protected $attributes = [
        'role' => UserRole::User,
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'mobile_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function orders()
    {
        return $this->hasMany(Order::class);
    }

}
