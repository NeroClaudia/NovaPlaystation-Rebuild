<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property UserRole $role
 * @property string|null $phone
 * @property string|null $username
 * @property string|null $address
 */
#[Fillable(['name', 'email', 'password', 'phone', 'username', 'address'])]
#[Hidden(['password', 'password_hash', 'recovery_pin_hash', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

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
            'two_factor_confirmed_at' => 'datetime',
            'role' => UserRole::class,
        ];
    }

    /** @return HasOne<UserIdentity, $this> */
    public function identity(): HasOne
    {
        return $this->hasOne(UserIdentity::class, 'user_id', 'id');
    }

    /** @return HasMany<Booking, $this> */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'customer_id', 'id');
    }

    /** @return HasMany<Booking, $this> */
    public function handledBookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'staff_id', 'id');
    }

    /** @return HasMany<UserIdentity, $this> */
    public function verifiedIdentities(): HasMany
    {
        return $this->hasMany(UserIdentity::class, 'identity_verified_by', 'id');
    }

    /** @return HasMany<Refund, $this> */
    public function processedRefunds(): HasMany
    {
        return $this->hasMany(Refund::class, 'refunded_by', 'id');
    }

    /** @return HasMany<RentalExtension, $this> */
    public function reviewedExtensions(): HasMany
    {
        return $this->hasMany(RentalExtension::class, 'reviewed_by', 'id');
    }

    public function isAdmin(): bool
    {
        return $this->role->isAdmin();
    }

    public function isCustomer(): bool
    {
        return $this->role->isCustomer();
    }
}
