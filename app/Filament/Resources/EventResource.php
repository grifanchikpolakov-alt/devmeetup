<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Filament\Resources\EventResource\RelationManagers;
use App\Models\Event;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Мероприятия';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'мероприятие';

    protected static ?string $pluralModelLabel = 'мероприятия';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Основное')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('number')
                        ->label('Номер митапа')
                        ->numeric()
                        ->minValue(1)
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (Set $set, ?string $state, string $operation) {
                            if ($operation === 'create' && $state) {
                                $set('title', "ДевМитап #{$state}");
                                $set('slug', "devmitap-{$state}");
                            }
                        }),
                    Forms\Components\TextInput::make('title')
                        ->label('Название')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('subtitle')
                        ->label('Подзаголовок')
                        ->placeholder('Весна')
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Set $set, Forms\Get $get, ?string $state, string $operation) => $operation === 'create' && $state
                            ? $set('slug', Str::slug("devmitap-{$get('number')}-{$state}"))
                            : null),
                    Forms\Components\TextInput::make('slug')
                        ->label('Адрес страницы (slug)')
                        ->helperText('Человекопонятный URL: /events/devmitap-42-vesna')
                        ->required()
                        ->alphaDash()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),
                    Forms\Components\Textarea::make('excerpt')
                        ->label('Короткое описание (лид и SEO description)')
                        ->rows(2)
                        ->maxLength(500)
                        ->columnSpanFull(),
                    Forms\Components\MarkdownEditor::make('description')
                        ->label('Подробное описание')
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Дата и место')
                ->columns(2)
                ->schema([
                    Forms\Components\DateTimePicker::make('starts_at')
                        ->label('Начало')
                        ->seconds(false)
                        ->native(false)
                        ->displayFormat('d.m.Y H:i')
                        ->required(),
                    Forms\Components\DateTimePicker::make('ends_at')
                        ->label('Окончание')
                        ->seconds(false)
                        ->native(false)
                        ->displayFormat('d.m.Y H:i')
                        ->after('starts_at'),
                    Forms\Components\TextInput::make('city')
                        ->label('Город')
                        ->required()
                        ->maxLength(80),
                    Forms\Components\TextInput::make('venue')
                        ->label('Площадка')
                        ->placeholder('лофт «Код»')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('address')
                        ->label('Адрес')
                        ->maxLength(255)
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Регистрация')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('capacity')
                        ->label('Количество мест')
                        ->numeric()
                        ->minValue(1)
                        ->required()
                        ->helperText('При увеличении лимита участники из листа ожидания будут зарегистрированы автоматически.'),
                    Forms\Components\Toggle::make('registration_open')
                        ->label('Регистрация открыта')
                        ->default(true)
                        ->inline(false),
                    Forms\Components\Toggle::make('is_published')
                        ->label('Опубликовано на сайте')
                        ->inline(false),
                ]),

            Forms\Components\Section::make('Афиша')
                ->schema([
                    Forms\Components\FileUpload::make('poster')
                        ->label('Фото / афиша')
                        ->image()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('posters')
                        ->maxSize(5120)
                        ->helperText('Фон карточки митапа. Рекомендуемый размер — 1200×800.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->withCount([
                'activeRegistrations',
                'waitingEntries as waiting_count',
            ]))
            ->defaultSort('starts_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('number')
                    ->label('#')
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Мероприятие')
                    ->description(fn (Event $record) => $record->subtitle)
                    ->searchable(['title', 'subtitle']),
                Tables\Columns\TextColumn::make('starts_at')
                    ->label('Дата')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('city')
                    ->label('Город')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('active_registrations_count')
                    ->label('Регистрации')
                    ->formatStateUsing(fn (Event $record, $state) => "{$state} / {$record->capacity}")
                    ->badge()
                    ->color(fn (Event $record) => $record->active_registrations_count >= $record->capacity ? 'danger' : 'success'),
                Tables\Columns\TextColumn::make('waiting_count')
                    ->label('В очереди')
                    ->badge()
                    ->color('warning'),
                Tables\Columns\IconColumn::make('registration_open')
                    ->label('Рег.')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_published')
                    ->label('На сайте')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_published')->label('Опубликовано'),
                Tables\Filters\Filter::make('upcoming')
                    ->label('Только предстоящие')
                    ->query(fn (Builder $query) => $query->where('starts_at', '>=', now()->startOfDay())),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\Action::make('view_site')
                    ->label('На сайте')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Event $record) => route('events.show', $record))
                    ->openUrlInNewTab()
                    ->visible(fn (Event $record) => $record->is_published),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\TalksRelationManager::class,
            RelationManagers\RegistrationsRelationManager::class,
            RelationManagers\WaitlistEntriesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'edit' => Pages\EditEvent::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getRecordRouteKeyName(): ?string
    {
        return 'id';
    }
}
