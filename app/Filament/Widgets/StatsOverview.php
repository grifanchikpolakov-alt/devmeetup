<?php

namespace App\Filament\Widgets;

use App\Enums\UserRole;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Models\Video;
use App\Models\WaitlistEntry;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected static ?string $pollingInterval = '30s';

    public static function canView(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    protected function getStats(): array
    {
        $next = Event::query()->published()->upcoming()->withCount('activeRegistrations')->first();

        // регистрации по дням за 14 дней — для мини-графика
        $trend = collect(range(13, 0))->map(fn (int $daysAgo) => Registration::query()
            ->whereDate('created_at', now()->subDays($daysAgo)->toDateString())
            ->count())
            ->all();

        $attended = Registration::query()->active()->whereNotNull('attended_at')->count();
        $pastActive = Registration::query()->active()
            ->whereHas('event', fn ($q) => $q->where('starts_at', '<', now()))
            ->count();

        return [
            Stat::make('Ближайший митап', $next ? "{$next->seatsTaken()} / {$next->capacity}" : '—')
                ->description($next ? $next->full_title.' · свободно '.$next->seatsLeft() : 'Не запланирован')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color($next && $next->isFull() ? 'danger' : 'success'),
            Stat::make('Регистраций всего', Registration::query()->active()->count())
                ->description('за 14 дней: '.array_sum($trend))
                ->chart($trend)
                ->color('primary'),
            Stat::make('В листе ожидания', WaitlistEntry::query()->waiting()->count())
                ->description('переведено автоматически: '.WaitlistEntry::query()->where('status', 'promoted')->count())
                ->descriptionIcon('heroicon-m-queue-list')
                ->color('warning'),
            Stat::make('Доходимость', $pastActive ? round($attended / $pastActive * 100).'%' : '—')
                ->description("пришли {$attended} из {$pastActive}")
                ->descriptionIcon('heroicon-m-check-badge'),
            Stat::make('Участники', User::query()->where('role', UserRole::Participant)->count())
                ->description('спикеров: '.User::query()->where('role', UserRole::Speaker)->count()),
            Stat::make('Видеозаписи', Video::query()->published()->count())
                ->description('в архиве'),
        ];
    }
}
