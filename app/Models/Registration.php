<?php

namespace App\Models;

use App\Enums\RegistrationStatus;
use App\Observers\RegistrationObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy(RegistrationObserver::class)]
class Registration extends Model
{
    /** @use HasFactory<\Database\Factories\RegistrationFactory> */
    use HasFactory;

    protected $fillable = [
        'event_id',
        'user_id',
        'track_id',
        'company',
        'status',
        'ticket_code',
        'attended_at',
        'cancelled_at',
    ];

    protected $attributes = [
        'status' => 'registered',
    ];

    protected function casts(): array
    {
        return [
            'status' => RegistrationStatus::class,
            'attended_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Registration $registration) {
            $registration->ticket_code ??= static::generateTicketCode($registration);
        });
    }

    /** DM42-0184 */
    public static function generateTicketCode(Registration $registration): string
    {
        $number = Event::query()->whereKey($registration->event_id)->value('number') ?? 0;
        $prefix = config('devmeetup.ticket_prefix', 'DM').$number.'-';

        do {
            $code = $prefix.str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        } while (static::query()->where('ticket_code', $code)->exists());

        return $code;
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function track(): BelongsTo
    {
        return $this->belongsTo(Track::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('status', RegistrationStatus::Registered);
    }

    public function isActive(): bool
    {
        return $this->status === RegistrationStatus::Registered;
    }

    public function hasAttended(): bool
    {
        return $this->attended_at !== null;
    }
}
