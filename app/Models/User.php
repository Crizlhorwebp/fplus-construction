<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'first_name',
    'last_name',
    'email',
    'password',
    'role',
    'role_id',
    'phone',
    'company_name',
    'address',
    'billing_address_1',
    'billing_city',
    'billing_state',
    'billing_postcode',
    'is_active',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The model's default attribute values.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'role' => UserRole::CLIENT->value,
        'is_active' => true,
    ];

    /**
     * Ensure newly created or updated users default to client and keep role_id synced.
     */
    protected static function booted(): void
    {
        static::saving(function (User $user): void {
            $user->role ??= UserRole::CLIENT;
            $user->is_active ??= true;

            if ($user->isDirty('role') || $user->role_id === null) {
                $roleSlug = $user->role instanceof UserRole ? $user->role->value : (string) $user->role;
                $roleId = Role::where('slug', $roleSlug)->value('id');

                if ($roleId !== null) {
                    $user->role_id = $roleId;
                }
            }
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
        ];
    }

    /**
     * Normalized role record associated with this user.
     */
    public function roleRecord(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN;
    }

    public function isStaff(): bool
    {
        return in_array($this->role, [UserRole::ADMIN, UserRole::STAFF], true);
    }

    public function isClient(): bool
    {
        return $this->role === UserRole::CLIENT;
    }

    /**
     * Determine whether the user has at least one of the given roles.
     */
    public function hasRole(UserRole|string ...$roles): bool
    {
        $currentRole = $this->role?->value;

        if ($currentRole === null) {
            return false;
        }

        $allowed = array_map(
            fn (UserRole|string $role): string => $role instanceof UserRole ? $role->value : $role,
            $roles
        );

        return in_array($currentRole, $allowed, true);
    }
}
