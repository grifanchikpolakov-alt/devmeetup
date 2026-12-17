<?php

namespace App\Models;

use App\Enums\RegistrationStatus;
use App\Enums\UserRole;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'position',
        'company',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $attributes = [
        'role' => 'participant',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    // ---- Доступ к Filament -------------------------------------------------

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isAdmin() || $this->isSpeaker();
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isSpeaker(): bool
    {
        return $this->role === UserRole::Speaker;
    }

    // ---- Связи -------------------------------------------------------------

    public function speaker(): HasOne
    {
        return $this->hasOne(Speaker::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function activeRegistrations(): HasMany
    {
        return $this->registrations()->where('status', RegistrationStatus::Registered);
    }

    public function waitlistEntries(): HasMany
    {
        return $this->hasMany(WaitlistEntry::class);
    }

    public function favoriteTalks(): BelongsToMany
    {
        return $this->belongsToMany(Talk::class, 'favorites')->withTimestamps();
    }

    // ---- Хелперы -----------------------------------------------------------

    public function hasFavorited(Talk $talk): bool
    {
        return $this->favoriteTalks()->whereKey($talk->getKey())->exists();
    }

    protected function initials(): Attribute
    {
        return Attribute::get(fn () => Str::of($this->name)
            ->explode(' ')
            ->filter()
            ->take(2)
            ->map(fn (string $part) => Str::upper(Str::substr($part, 0, 1)))
            ->implode(''));
    }

    protected function firstName(): Attribute
    {
        return Attribute::get(fn () => Str::of($this->name)->explode(' ')->first());
    }

    protected function avatarUrl(): Attribute
    {
        return Attribute::get(fn () => $this->avatar ? Storage::disk('public')->url($this->avatar) : null);
    }
}
