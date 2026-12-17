<?php

namespace App\Filament\Resources;

use App\Enums\TrackColor;
use App\Filament\Resources\TrackResource\Pages;
use App\Models\Track;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class TrackResource extends Resource
{
    protected static ?string $model = Track::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationGroup = 'Мероприятия';

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'трек';

    protected static ?string $pluralModelLabel = 'треки';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Название')
                ->required()
                ->maxLength(60)
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
            Forms\Components\TextInput::make('slug')
                ->label('Код для URL-фильтра')
                ->required()
                ->alphaDash()
                ->maxLength(60)
                ->unique(ignoreRecord: true),
            Forms\Components\Select::make('color')
                ->label('Цвет бейджа')
                ->options(TrackColor::options())
                ->default(TrackColor::Sky->value)
                ->required(),
            Forms\Components\Textarea::make('description')
                ->label('Описание')
                ->rows(2),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Трек')
                    ->badge()
                    ->color(fn (Track $record) => $record->color?->filamentColor() ?? 'gray'),
                Tables\Columns\TextColumn::make('slug')->label('Код'),
                Tables\Columns\TextColumn::make('talks_count')->label('Доклады')->counts('talks'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageTracks::route('/'),
        ];
    }
}
