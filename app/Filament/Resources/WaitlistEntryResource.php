<?php

namespace App\Filament\Resources;

use App\Enums\WaitlistStatus;
use App\Filament\Resources\WaitlistEntryResource\Pages;
use App\Models\WaitlistEntry;
use App\Services\WaitlistService;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class WaitlistEntryResource extends Resource
{
    protected static ?string $model = WaitlistEntry::class;

    protected static ?string $navigationIcon = 'heroicon-o-queue-list';

    protected static ?string $navigationGroup = 'Участники';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'запись листа ожидания';

    protected static ?string $pluralModelLabel = 'лист ожидания';

    protected static ?string $navigationLabel = 'Лист ожидания';

    public static function getNavigationBadge(): ?string
    {
        $count = WaitlistEntry::query()->waiting()->count();

        return $count ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function table(Table $table, bool $withEventColumn = true): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'event', 'track']))
            ->defaultSort('queued_at')
            ->columns(array_values(array_filter([
                Tables\Columns\TextColumn::make('position')
                    ->label('№')
                    ->getStateUsing(fn (WaitlistEntry $record) => $record->position() ?? '—'),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Участник')
                    ->description(fn (WaitlistEntry $record) => $record->user?->email)
                    ->searchable(['name', 'email']),
                $withEventColumn ? Tables\Columns\TextColumn::make('event.title')->label('Мероприятие') : null,
                Tables\Columns\TextColumn::make('track.name')->label('Трек')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->formatStateUsing(fn (WaitlistStatus $state) => $state->label())
                    ->color(fn (WaitlistStatus $state) => $state->color()),
                Tables\Columns\TextColumn::make('queued_at')
                    ->label('В очереди с')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('promoted_at')
                    ->label('Переведён')
                    ->dateTime('d.m.Y H:i')
                    ->placeholder('—')
                    ->toggleable(),
            ])))
            ->filters(array_values(array_filter([
                $withEventColumn ? Tables\Filters\SelectFilter::make('event_id')->label('Мероприятие')->relationship('event', 'title') : null,
                Tables\Filters\SelectFilter::make('status')
                    ->label('Статус')
                    ->options(WaitlistStatus::options())
                    ->default(WaitlistStatus::Waiting->value),
            ])))
            ->actions([
                Tables\Actions\Action::make('fill')
                    ->label('Заполнить свободные места')
                    ->icon('heroicon-o-arrow-up-circle')
                    ->color('warning')
                    ->visible(fn (WaitlistEntry $record) => $record->isWaiting())
                    ->action(function (WaitlistEntry $record, WaitlistService $service) {
                        $count = $service->fillFreeSeats($record->event);

                        Notification::make()
                            ->title($count ? "Переведено: {$count}" : 'На мероприятии нет свободных мест')
                            ->{$count ? 'success' : 'warning'}()
                            ->send();
                    }),
                Tables\Actions\Action::make('remove')
                    ->label('Убрать из очереди')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (WaitlistEntry $record) => $record->isWaiting())
                    ->action(fn (WaitlistEntry $record, WaitlistService $service) => $service->leave($record)),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageWaitlistEntries::route('/'),
        ];
    }
}
