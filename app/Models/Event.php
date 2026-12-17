<?php

namespace App\Models;

use App\Enums\RegistrationStatus;
use App\Enums\WaitlistStatus;
use App\Observers\EventObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Мероприятие (митап).
 *
 * @property int $capacity
 * @property \Illuminate\Support\Carbon $starts_at
 */
#[ObservedBy(EventObserver::class)]
class Event extends Model
{
    /** @use HasFactory<\Database\Factories\EventFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'number',
        'title',
        'subtitle',
        'slug',
        'excerpt',
        'description',
        'starts_at',
        'ends_at',
        'city',
        'venue',
        'address',
        'capacity',
        'poster',
        'registration_open',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'number' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'capacity' => 'integer',
            'registration_open' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ---- Связи -------------------------------------------------------------

    public function talks(): HasMany
    {
        return $this->hasMany(Talk::class)->orderBy('starts_at');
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

    public function waitingEntries(): HasMany
    {
        return $this->waitlistEntries()
            ->where('status', WaitlistStatus::Waiting)
            ->orderBy('queued_at')
            ->orderBy('id');
    }

    public function videos(): HasManyThrough
    {
        return $this->hasManyThrough(Video::class, Talk::class);
    }

    /** Спикеры всех докладов мероприятия */
    public function speakersQuery(): Builder
    {
        return Speaker::query()
            ->published()
            ->whereHas('talks', fn (Builder $q) => $q->where('event_id', $this->getKey()));
    }

    // ---- Скоупы ------------------------------------------------------------

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function scopeUpcoming(Builder $query): void
    {
        $query->where('starts_at', '>=', now()->startOfDay())->orderBy('starts_at');
    }

    public function scopePast(Builder $query): void
    {
        $query->where('starts_at', '<', now()->startOfDay())->orderByDesc('starts_at');
    }

    public static function nextUpcoming(): ?self
    {
        return static::query()->published()->upcoming()->first();
    }

    // ---- Места -------------------------------------------------------------

    /** Занятые места (использует withCount, если он был загружен). */
    public function seatsTaken(): int
    {
        return (int) ($this->attributes['active_registrations_count']
            ?? $this->activeRegistrations()->count());
    }

    public function seatsLeft(): int
    {
        return max(0, $this->capacity - $this->seatsTaken());
    }

    public function isFull(): bool
    {
        return $this->seatsLeft() === 0;
    }

    public function isPast(): bool
    {
        return $this->starts_at->isPast();
    }

    public function acceptsRegistrations(): bool
    {
        return $this->is_published && $this->registration_open && ! $this->isPast();
    }

    public function fillRatio(): float
    {
        return $this->capacity > 0 ? min(1, $this->seatsTaken() / $this->capacity) : 1;
    }

    // ---- Представление -----------------------------------------------------

    /** «ДевМитап #42 · Весна» */
    protected function fullTitle(): Attribute
    {
        return Attribute::get(fn () => $this->subtitle ? "{$this->title} · {$this->subtitle}" : $this->title);
    }

    /** «Москва, лофт «Код»» */
    protected function location(): Attribute
    {
        return Attribute::get(fn () => collect([$this->city, $this->venue])->filter()->implode(', '));
    }

    protected function posterUrl(): Attribute
    {
        return Attribute::get(fn () => $this->poster ? Storage::disk('public')->url($this->poster) : null);
    }

    /** «18 апреля 2026 · 18:00» */
    public function dateLabel(bool $withYear = true): string
    {
        $format = $withYear ? 'j F Y' : 'j F';

        return $this->starts_at->translatedFormat($format).' · '.$this->starts_at->format('H:i');
    }

    /** Описание (markdown) → безопасный HTML */
    public function descriptionHtml(): string
    {
        return Str::markdown((string) $this->description, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }
}
