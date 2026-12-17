<?php

namespace App\Models;

use App\Enums\WaitlistStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WaitlistEntry extends Model
{
    /** @use HasFactory<\Database\Factories\WaitlistEntryFactory> */
    use HasFactory;

    protected $fillable = [
        'event_id',
        'user_id',
        'track_id',
        'company',
        'status',
        'queued_at',
        'promoted_at',
    ];

    protected $attributes = [
        'status' => 'waiting',
    ];

    protected function casts(): array
    {
        return [
            'status' => WaitlistStatus::class,
            'queued_at' => 'datetime',
            'promoted_at' => 'datetime',
        ];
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

    public function scopeWaiting(Builder $query): void
    {
        $query->where('status', WaitlistStatus::Waiting);
    }

    public function isWaiting(): bool
    {
        return $this->status === WaitlistStatus::Waiting;
    }

    /** Позиция в очереди (1 — следующий на освободившееся место) */
    public function position(): ?int
    {
        if (! $this->isWaiting()) {
            return null;
        }

        return static::query()
            ->where('event_id', $this->event_id)
            ->waiting()
            ->where(fn (Builder $q) => $q
                ->where('queued_at', '<', $this->queued_at)
                ->orWhere(fn (Builder $q) => $q->where('queued_at', $this->queued_at)->where('id', '<', $this->id)))
            ->count() + 1;
    }
}
