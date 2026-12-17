<?php

namespace App\Enums;

/**
 * Цветовые схемы бейджей треков (как в макете: Backend — голубой,
 * Frontend — жёлтый, DevOps — зелёный).
 */
enum TrackColor: string
{
    case Sky = 'sky';
    case Amber = 'amber';
    case Emerald = 'emerald';
    case Violet = 'violet';
    case Rose = 'rose';
    case Slate = 'slate';

    public function label(): string
    {
        return match ($this) {
            self::Sky => 'Голубой',
            self::Amber => 'Жёлтый',
            self::Emerald => 'Зелёный',
            self::Violet => 'Фиолетовый',
            self::Rose => 'Розовый',
            self::Slate => 'Серый',
        };
    }

    /** Классы бейджа (Tailwind). Полные строки — чтобы их увидел сканер Tailwind. */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Sky => 'bg-[#E0F2FE] text-[#0369A1]',
            self::Amber => 'bg-[#FEF3C7] text-[#B45309]',
            self::Emerald => 'bg-[#DCFCE7] text-[#15803D]',
            self::Violet => 'bg-[#EDE9FE] text-[#6D28D9]',
            self::Rose => 'bg-[#FFE4E6] text-[#BE123C]',
            self::Slate => 'bg-[#F1F5F9] text-[#334155]',
        };
    }

    /** Цвет Filament для бейджей в админке */
    public function filamentColor(): string
    {
        return match ($this) {
            self::Sky => 'info',
            self::Amber => 'warning',
            self::Emerald => 'success',
            self::Violet => 'primary',
            self::Rose => 'danger',
            self::Slate => 'gray',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $c) => [$c->value => $c->label()])->all();
    }
}
