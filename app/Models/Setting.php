<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/**
 * Настройки сайта «ключ → значение». Значения по умолчанию совпадают с макетом.
 */
class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public const DEFAULTS = [
        'site_name' => 'ДевМитап',
        'site_tagline' => 'Ежемесячные митапы разработчиков',
        'site_description' => 'Ежемесячные митапы разработчиков: доклады инженеров из продуктовых команд, программа по трекам, регистрация и архив записей.',
        'footer_about' => 'Сообщество для тех, кто создаёт продукты и хочет делиться инженерной практикой.',
        'contact_email' => 'hello@devmeetup.ru',
        'cities' => "Москва · Санкт-Петербург\nКазань · Екатеринбург",
        'footer_note' => 'Сделано сообществом для сообщества',
        'hero_lead' => 'Один вечер, четыре практических доклада и разработчики, которым есть чем поделиться.',
    ];

    private const CACHE_KEY = 'site-settings';

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /** @return array<string, string|null> */
    public static function allValues(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            $stored = Schema::hasTable('settings')
                ? static::query()->pluck('value', 'key')->all()
                : [];

            return array_merge(self::DEFAULTS, array_filter($stored, fn ($v) => $v !== null));
        });
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        return static::allValues()[$key] ?? $default;
    }

    public static function put(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
