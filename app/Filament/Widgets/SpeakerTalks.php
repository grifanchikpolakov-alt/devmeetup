<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\TalkResource;
use App\Models\Talk;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

/** Дашборд спикера: его доклады */
class SpeakerTalks extends BaseWidget
{
    protected static ?string $heading = 'Мои доклады';

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return (bool) auth()->user()?->isSpeaker();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Talk::query()->presentedBy(auth()->user())->with(['event', 'track'])->withCount('favoritedBy'))
            ->defaultSort('starts_at', 'desc')
            ->paginated(false)
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Доклад')->wrap(),
                Tables\Columns\TextColumn::make('event.title')->label('Мероприятие'),
                Tables\Columns\TextColumn::make('starts_at')->label('Начало')->dateTime('d.m.Y H:i'),
                Tables\Columns\TextColumn::make('favorited_by_count')->label('В избранном у участников'),
            ])
            ->recordUrl(fn (Talk $record) => TalkResource::getUrl('edit', ['record' => $record]));
    }
}
