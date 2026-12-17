<?php

namespace App\Filament\Resources\EventResource\RelationManagers;

use App\Filament\Resources\TalkResource;
use App\Models\Talk;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class TalksRelationManager extends RelationManager
{
    protected static string $relationship = 'talks';

    protected static ?string $title = 'Программа';

    protected static ?string $modelLabel = 'доклад';

    protected static ?string $pluralModelLabel = 'доклады';

    public function form(Form $form): Form
    {
        return TalkResource::form($form);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->defaultSort('starts_at')
            ->columns([
                Tables\Columns\TextColumn::make('starts_at')->label('Время')->dateTime('H:i'),
                Tables\Columns\TextColumn::make('title')->label('Доклад')->searchable(),
                Tables\Columns\TextColumn::make('speakers.name')->label('Спикеры')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('track.name')
                    ->label('Трек')
                    ->badge()
                    ->color(fn (Talk $record) => $record->track?->color?->filamentColor() ?? 'gray'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
