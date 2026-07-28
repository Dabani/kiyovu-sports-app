<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',
        'password',
        'national_id',
        'date_of_birth',
        'gender_id',
        'base_role_id',
        'district_id',
        'sector',
        'cell',
        'village',
        'account_status_id',
        'preferred_language_id',
        'profile_photo_path',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'phone_verified_at' => 'datetime',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // --- Relationships ------------------------------------------------

    public function baseRole(): BelongsTo
    {
        return $this->belongsTo(BaseRole::class);
    }

    public function accountStatus(): BelongsTo
    {
        return $this->belongsTo(AccountStatus::class);
    }

    public function gender(): BelongsTo
    {
        return $this->belongsTo(Gender::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function preferredLanguage(): BelongsTo
    {
        return $this->belongsTo(Language::class, 'preferred_language_id');
    }

    public function positions(): HasMany
    {
        return $this->hasMany(UserPosition::class);
    }

    public function activePositions(): HasMany
    {
        return $this->positions()
            ->whereHas('status', fn($q) => $q->where('code', 'active'))
            ->where('start_date', '<=', now())
            ->where(fn($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', now()));
    }

    public function permissionOverrides(): HasMany
    {
        return $this->hasMany(UserPermissionOverride::class);
    }

    // --- Auth: allow login by phone OR email --------------------------

    /**
     * Laravel's default auth guard looks up by a single field. We resolve
     * the identifier (email or phone) before passing to Auth::attempt().
     * See App\Http\Controllers\Auth\LoginController.
     */
    public static function findForLogin(string $identifier): ?self
    {
        return static::query()
            ->where(function ($query) use ($identifier) {
                $query->where('phone', $identifier)
                    ->orWhere('email', $identifier);
            })
            ->first();
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }
}
