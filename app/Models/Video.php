<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

/**
 * Видеозапись доклада: ссылка на хостинг (YouTube / VK Видео / Rutube)
 * или загруженный файл.
 */
class Video extends Model
{
    /** @use HasFactory<\Database\Factories\VideoFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'talk_id',
        'title',
        'url',
        'file',
        'thumbnail',
        'duration_seconds',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'duration_seconds' => 'integer',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function talk(): BelongsTo
    {
        return $this->belongsTo(Talk::class);
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)
            ->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    protected function displayTitle(): Attribute
    {
        return Attribute::get(fn () => $this->title ?: $this->talk?->title);
    }

    protected function thumbnailUrl(): Attribute
    {
        return Attribute::get(function () {
            if ($this->thumbnail) {
                return Storage::disk('public')->url($this->thumbnail);
            }

            if ($id = $this->youtubeId()) {
                return "https://i.ytimg.com/vi/{$id}/hqdefault.jpg";
            }

            return null;
        });
    }

    protected function fileUrl(): Attribute
    {
        return Attribute::get(fn () => $this->file ? Storage::disk('public')->url($this->file) : null);
    }

    /** «44:20» */
    protected function durationLabel(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->duration_seconds) {
                return null;
            }

            $h = intdiv($this->duration_seconds, 3600);
            $m = intdiv($this->duration_seconds % 3600, 60);
            $s = $this->duration_seconds % 60;

            return $h > 0 ? sprintf('%d:%02d:%02d', $h, $m, $s) : sprintf('%d:%02d', $m, $s);
        });
    }

    /** Ссылка для <iframe>, если видео на внешнем хостинге */
    protected function embedUrl(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->url) {
                return null;
            }

            if ($id = $this->youtubeId()) {
                return "https://www.youtube-nocookie.com/embed/{$id}?autoplay=1";
            }

            // VK Видео: https://vk.com/video-123_456 или vkvideo.ru/video-123_456
            if (preg_match('~(?:vk\.com|vkvideo\.ru)/video(-?\d+)_(\d+)~', $this->url, $m)) {
                return "https://vkvideo.ru/video_ext.php?oid={$m[1]}&id={$m[2]}&autoplay=1";
            }

            // Rutube: https://rutube.ru/video/<hash>/
            if (preg_match('~rutube\.ru/video/([a-f0-9]{32})~', $this->url, $m)) {
                return "https://rutube.ru/play/embed/{$m[1]}";
            }

            return null;
        });
    }

    public function youtubeId(): ?string
    {
        if ($this->url && preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/|live/))([\w-]{11})~', $this->url, $m)) {
            return $m[1];
        }

        return null;
    }

    /** Данные для модального плеера (Alpine) */
    public function playerPayload(): array
    {
        return [
            'title' => $this->display_title,
            'embed' => $this->embed_url,
            'file' => $this->file_url,
            'link' => $this->url,
        ];
    }
}
