<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\EventResource;
use App\Models\Event;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class UpcomingEvents extends BaseWidget
{
    protected static ?string $heading = 'Ближайшие мероприятия';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Event::query()
                ->upcoming()
                ->withCount(['activeRegistrations', 'waitingEntries as waiting_count']))
            ->paginated(false)
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Мероприятие')
                    ->description(fn (Event $record) => $record->subtitle),
                Tables\Columns\TextColumn::make('starts_at')->label('Дата')->dateTime('d.m.Y H:i'),
                Tables\Columns\TextColumn::make('location')->label('Место'),
                Tables\Columns\TextColumn::make('active_registrations_count')
                    ->label('Занято мест')
                    ->formatStateUsing(fn (Event $record, $state) => "{$state} / {$record->capacity}")
                    ->badge()
                    ->color(fn (Event $record) => $record->isFull() ? 'danger' : 'success'),
                Tables\Columns\TextColumn::make('waiting_count')->label('В очереди')->badge()->color('warning'),
                Tables\Columns\IconColumn::make('is_published')->label('На сайте')->boolean(),
            ])
            ->recordUrl(fn (Event $record) => EventResource::getUrl('edit', ['record' => $record]));
    }
}
