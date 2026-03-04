<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'plan_type',
        'plan_ends_at',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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
            'plan_ends_at' => 'datetime',
            'is_admin' => 'boolean',
        ];
    }

    public function readingStats(): HasMany
    {
        return $this->hasMany(ReadingStat::class);
    }

    public function dailyPracticeUsages(): HasMany
    {
        return $this->hasMany(DailyPracticeUsage::class);
    }

    public function subscriptionPayments(): HasMany
    {
        return $this->hasMany(SubscriptionPayment::class);
    }

    public function hasActiveSubscription(): bool
    {
        if (! in_array($this->plan_type, ['monthly', 'yearly'], true)) {
            return false;
        }

        if (! $this->plan_ends_at instanceof Carbon) {
            return false;
        }

        return $this->plan_ends_at->isFuture();
    }
}
