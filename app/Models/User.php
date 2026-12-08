<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// NOTE: 'role' is deliberately NOT fillable, so it can never be set through
// mass assignment (e.g. User::create($request->all())).
#[Fillable(['name', 'organization', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_COOP  = 'coop';
    public const ROLE_BUYER = 'buyer';

    /** Every role in the system => display label. */
    public const ROLES = [
        self::ROLE_COOP  => 'Cooperative Manager',
        self::ROLE_BUYER => 'Institutional Buyer',
        self::ROLE_ADMIN => 'System Admin (MAO)',
    ];

    /** Roles a visitor may pick on the PUBLIC registration form (never admin). */
    public const PUBLIC_ROLES = [
        self::ROLE_COOP  => 'Cooperative Manager',
        self::ROLE_BUYER => 'Institutional Buyer',
    ];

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
        ];
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /** Route name of this user's own dashboard, e.g. "coop.dashboard". */
    public function dashboardRoute(): string
    {
        if ($this->role === self::ROLE_ADMIN) {
            return 'admin.users';
        }

        return array_key_exists($this->role, self::ROLES)
            ? $this->role . '.dashboard'
            : 'login';
    }
}