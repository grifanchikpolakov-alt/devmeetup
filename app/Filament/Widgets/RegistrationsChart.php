<?php

namespace App\Filament\Widgets;

use App\Models\Registration;
use App\Models\WaitlistEntry;
use Filament\Widgets\ChartWidget;

class RegistrationsChart extends ChartWidget
{
    protected static ?string $heading = 'Регистрации за 30 дней';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $maxHeight = '260px';

    public static function canView(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    protected function getData(): array
    {
        $days = collect(range(29, 0))->map(fn (int $d) => now()->subDays($d)->startOfDay());
        $from = $days->first();

        $registrations = Registration::query()
            ->where('created_at', '>=', $from)
            ->selectRaw('date(created_at) as day, count(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $waitlist = WaitlistEntry::query()
            ->where('queued_at', '>=', $from)
            ->selectRaw('date(queued_at) as day, count(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        return [
            'datasets' => [
                [
                    'label' => 'Регистрации',
                    'data' => $days->map(fn ($d) => (int) ($registrations[$d->toDateString()] ?? 0))->all(),
                    'borderColor' => '#2563EB',
                    'backgroundColor' => 'rgba(37, 99, 235, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Лист ожидания',
                    'data' => $days->map(fn ($d) => (int) ($waitlist[$d->toDateString()] ?? 0))->all(),
                    'borderColor' => '#F59E0B',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.08)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $days->map(fn ($d) => $d->format('d.m'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
