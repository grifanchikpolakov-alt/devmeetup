<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TalkResource\Pages;
use App\Models\Talk;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

/**
 * Доклады. Администратор видит все, спикер — только свои
 * (getEloquentQuery + TalkPolicy) и не может менять мероприятие и состав спикеров.
 */
class TalkResource extends Resource
{
    protected static ?string $model = Talk::class;

    protected static ?string $navigationIcon = 'heroicon-o-microphone';

    protected static ?string $navigationGroup = 'Мероприятия';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'доклад';

    protected static ?string $pluralModelLabel = 'доклады';

    protected static ?string $recordTitleAttribute = 'title';

    private static function isAdmin(): bool
    {
        /** @var User|null $user */
        $user = auth()->user();

        return (bool) $user?->isAdmin();
    }

    public static function getNavigationLabel(): string
    {
        return static::isAdmin() ? 'Доклады' : 'Мои доклады';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('event_id')
                        ->label('Мероприятие')
                        ->relationship('event', 'title', fn (Builder $query) => $query->orderByDesc('starts_at'))
                        ->getOptionLabelFromRecordUsing(fn ($record) => $record->full_title)
                        ->searchable()
                        ->preload()
                        ->required()
                        ->disabled(fn () => ! static::isAdmin())
                        ->hidden(fn ($livewire) => $livewire instanceof RelationManager),
                    Forms\Components\Select::make('track_id')
                        ->label('Трек')
                        ->relationship('track', 'name')
                        ->preload(),
                    Forms\Components\TextInput::make('title')
                        ->label('Название доклада')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Forms\Components\DateTimePicker::make('starts_at')
                        ->label('Начало')
                        ->seconds(false)
                        ->native(false)
                        ->displayFormat('d.m.Y H:i')
                        ->required(),
                    Forms\Components\TextInput::make('duration_minutes')
                        ->label('Длительность, мин')
                        ->numeric()
                        ->minValue(5)
                        ->maxValue(240)
                        ->default(40)
                        ->required(),
                    Forms\Components\Select::make('speakers')
                        ->label('Спикеры')
                        ->relationship('speakers', 'name')
                        ->multiple()
                        ->searchable()
                        ->preload()
                        ->disabled(fn () => ! static::isAdmin())
                        ->columnSpanFull(),
                    Forms\Components\MarkdownEditor::make('description')
                        ->label('Описание')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('starts_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('starts_at')
                    ->label('Начало')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Доклад')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('speakers.name')
                    ->label('Спикеры')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('event.title')
                    ->label('Мероприятие')
                    ->sortable(),
                Tables\Columns\TextColumn::make('track.name')
                    ->label('Трек')
                    ->badge()
                    ->color(fn (Talk $record) => $record->track?->color?->filamentColor() ?? 'gray'),
                Tables\Columns\TextColumn::make('favorited_by_count')
                    ->label('В избранном')
                    ->counts('favoritedBy')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('event_id')
                    ->label('Мероприятие')
                    ->relationship('event', 'title'),
                Tables\Filters\SelectFilter::make('track_id')
                    ->label('Трек')
                    ->relationship('track', 'name'),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);

        /** @var User|null $user */
        $user = auth()->user();

        // Спикер видит только свои доклады
        if ($user && ! $user->isAdmin()) {
            $query->presentedBy($user);
        }

        return $query;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTalks::route('/'),
            'create' => Pages\CreateTalk::route('/create'),
            'edit' => Pages\EditTalk::route('/{record}/edit'),
        ];
    }
}
