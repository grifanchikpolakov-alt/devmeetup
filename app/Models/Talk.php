<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * Доклад.
 */
class Talk extends Model
{
    /** @use HasFactory<\Database\Factories\TalkFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'event_id',
        'track_id',
        'title',
        'slug',
        'description',
        'starts_at',
        'duration_minutes',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'duration_minutes' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Talk $talk) {
            if (blank($talk->slug)) {
                $talk->slug = Str::slug($talk->title).'-'.Str::lower(Str::random(5));
            }
        });
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function track(): BelongsTo
    {
        return $this->belongsTo(Track::class);
    }

    public function speakers(): BelongsToMany
    {
        return $this->belongsToMany(Speaker::class)->withPivot('sort');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class);
    }

    public function video(): HasOne
    {
        return $this->hasOne(Video::class)->where('is_published', true)->latest('published_at');
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    /** Доклады, которые читает данный пользователь-спикер */
    public function scopePresentedBy(Builder $query, User $user): void
    {
        $query->whereHas('speakers', fn (Builder $q) => $q->where('user_id', $user->getKey()));
    }

    public function isPresentedBy(User $user): bool
    {
        return $this->speakers()->where('user_id', $user->getKey())->exists();
    }

    /** «Анна Ковалёва» или «Анна Ковалёва, Илья Морозов» */
    public function speakerNames(): string
    {
        return $this->speakers->pluck('name')->implode(', ');
    }

    public function timeLabel(): string
    {
        return $this->starts_at->format('H:i');
    }
}
