<?php

namespace App\Filament\Resources;

use App\Enums\RegistrationOutcome;
use App\Enums\RegistrationStatus;
use App\Filament\Resources\RegistrationResource\Pages;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Services\RegistrationService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Регистрации: отметка посещения, отмена (с автопереводом из листа ожидания).
 */
class RegistrationResource extends Resource
{
    protected static ?string $model = Registration::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationGroup = 'Участники';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'регистрация';

    protected static ?string $pluralModelLabel = 'регистрации';

    public static function getNavigationBadge(): ?string
    {
        $count = Registration::query()->active()
            ->whereHas('event', fn (Builder $query) => $query->where('starts_at', '>=', now()->startOfDay()))
            ->count();

        return $count ? (string) $count : null;
    }

    /** Форма создания: админ регистрирует участника вручную (лимит мест учитывается) */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('event_id')
                ->label('Мероприятие')
                ->options(fn () => Event::query()->orderByDesc('starts_at')->get()->mapWithKeys(fn (Event $e) => [$e->id => $e->full_title]))
                ->searchable()
                ->required(),
            Forms\Components\Select::make('user_id')
                ->label('Участник')
                ->searchable()
                ->getSearchResultsUsing(fn (string $search) => User::query()
                    ->where(fn (Builder $query) => $query->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                    ->limit(30)
                    ->get()
                    ->mapWithKeys(fn (User $u) => [$u->id => "{$u->name} ({$u->email})"]))
                ->getOptionLabelUsing(fn ($value) => User::find($value)?->name)
                ->required(),
            Forms\Components\Select::make('track_id')
                ->label('Интересующий трек')
                ->relationship('track', 'name'),
            Forms\Components\TextInput::make('company')
                ->label('Компания')
                ->maxLength(120),
            Forms\Components\Toggle::make('force')
                ->label('Зарегистрировать сверх лимита мест')
                ->helperText('Без отметки при отсутствии мест участник попадёт в лист ожидания.')
                ->dehydrated(),
        ])->columns(1);
    }

    public static function table(Table $table, bool $withEventColumn = true): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'event', 'track']))
            ->defaultSort('created_at', 'desc')
            ->columns(array_values(array_filter([
                Tables\Columns\TextColumn::make('ticket_code')
                    ->label('Билет')
                    ->searchable()
                    ->copyable()
                    ->fontFamily('mono'),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Участник')
                    ->description(fn (Registration $record) => $record->user?->email)
                    ->searchable(['name', 'email']),
                $withEventColumn ? Tables\Columns\TextColumn::make('event.title')->label('Мероприятие')->sortable() : null,
                Tables\Columns\TextColumn::make('track.name')
                    ->label('Трек')
                    ->badge()
                    ->color(fn (Registration $record) => $record->track?->color?->filamentColor() ?? 'gray')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('company')
                    ->label('Компания')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->formatStateUsing(fn (RegistrationStatus $state) => $state->label())
                    ->color(fn (RegistrationStatus $state) => $state->color()),
                Tables\Columns\IconColumn::make('attended_at')
                    ->label('Пришёл')
                    ->boolean()
                    ->getStateUsing(fn (Registration $record) => $record->hasAttended()),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Дата регистрации')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(),
            ])))
            ->filters(array_values(array_filter([
                $withEventColumn ? Tables\Filters\SelectFilter::make('event_id')->label('Мероприятие')->relationship('event', 'title') : null,
                Tables\Filters\SelectFilter::make('status')
                    ->label('Статус')
                    ->options(RegistrationStatus::options()),
                Tables\Filters\TernaryFilter::make('attended')
                    ->label('Посещение')
                    ->trueLabel('Пришли')
                    ->falseLabel('Не пришли')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('attended_at'),
                        false: fn (Builder $query) => $query->whereNull('attended_at'),
                    ),
            ])))
            ->actions([
                Tables\Actions\Action::make('attend')
                    ->label(fn (Registration $record) => $record->hasAttended() ? 'Снять отметку' : 'Отметить посещение')
                    ->icon(fn (Registration $record) => $record->hasAttended() ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle')
                    ->color(fn (Registration $record) => $record->hasAttended() ? 'gray' : 'success')
                    ->visible(fn (Registration $record) => $record->isActive() && auth()->user()->can('markAttendance', $record))
                    ->action(fn (Registration $record, RegistrationService $service) => $service->markAttended($record, ! $record->hasAttended())),
                Tables\Actions\Action::make('cancel')
                    ->label('Отменить')
                    ->icon('heroicon-o-no-symbol')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalDescription('Место освободится, и первый участник из листа ожидания будет зарегистрирован автоматически.')
                    ->visible(fn (Registration $record) => $record->isActive() && auth()->user()->can('cancel', $record))
                    ->action(fn (Registration $record, RegistrationService $service) => $service->cancel($record)),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('attend')
                        ->label('Отметить посещение')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn (Collection $records, RegistrationService $service) => $records
                            ->filter->isActive()
                            ->each(fn (Registration $r) => $service->markAttended($r)))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('cancel')
                        ->label('Отменить регистрации')
                        ->icon('heroicon-o-no-symbol')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn (Collection $records, RegistrationService $service) => $records->each(fn (Registration $r) => $service->cancel($r)))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    /** Создание через сервис — чтобы соблюдался лимит мест */
    public static function createViaService(array $data): Registration
    {
        $event = Event::query()->findOrFail($data['event_id']);
        $user = User::query()->findOrFail($data['user_id']);

        $outcome = app(RegistrationService::class)->register($event, $user, [
            'track_id' => $data['track_id'] ?? null,
            'company' => $data['company'] ?? null,
        ], force: (bool) ($data['force'] ?? false));

        Notification::make()
            ->title($outcome->message())
            ->{$outcome === RegistrationOutcome::Registered ? 'success' : 'warning'}()
            ->send();

        return Registration::query()->firstOrNew(['event_id' => $event->id, 'user_id' => $user->id]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageRegistrations::route('/'),
        ];
    }
}
