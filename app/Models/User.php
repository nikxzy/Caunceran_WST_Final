<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use App\Http\Filters\V1\QueryFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Permissions\V1\Abilities;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

   protected $fillable = [
    'name',
    'email',
    'password',
    'is_manager',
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
        // Returns true/false instead of 1/0
        'is_manager' => 'boolean',
    ];
}

    /**
     * The products written by this user (one user has many products).
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

   public function getJWTCustomClaims()
{
    return [
        'abilities' => Abilities::getAbilities($this),
    ];
}
    public function scopeFilter(Builder $builder, QueryFilter $filters): Builder
{
    return $filters->apply($builder);
}
public function tokenCan(string $ability): bool
{
    try {
        // Read the "abilities" claim of the token sent with this request
        $abilities = auth('api')->payload()->get('abilities') ?? [];
    } catch (\Throwable $e) {
        // No token, or an unreadable one: no abilities
        return false;
    }

    return in_array($ability, $abilities);
}
}