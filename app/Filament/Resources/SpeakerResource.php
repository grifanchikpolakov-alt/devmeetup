<?php

namespace App\Filament\Resources;

use App\Enums\UserRole;
use App\Filament\Resources\SpeakerResource\Pages;
use App\Models\Speaker;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class SpeakerResource extends Resource
{
    protected static ?string $model = Speaker::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Мероприятия';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'спикер';

    protected static ?string $pluralModelLabel = 'спикеры';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(2)->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Имя и фамилия')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                Forms\Components\TextInput::make('slug')
                    ->label('Адрес страницы (slug)')
                    ->required()
                    ->alphaDash()
                    ->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('position')
                    ->label('Должность')
                    ->placeholder('Backend Lead'),
                Forms\Components\TextInput::make('company')
                    ->label('Компания'),
                Forms\Components\Select::make('track_id')
                    ->label('Основной трек')
                    ->relationship('track', 'name'),
                Forms\Components\Select::make('user_id')
                    ->label('Аккаунт спикера')
                    ->helperText('Пользователь с ролью «Спикер» сможет редактировать свои доклады в админке.')
                    ->relationship('user', 'name', fn (Builder $query) => $query->where('role', UserRole::Speaker->value))
                    ->searchable()
                    ->preload()
                    ->unique(ignoreRecord: true),
            ]),
            Forms\Components\FileUpload::make('photo')
                ->label('Фото')
                ->image()
                ->avatar()
                ->imageEditor()
                ->imageCropAspectRatio('1:1')
                ->disk('public')
                ->directory('speakers')
                ->maxSize(4096),
            Forms\Components\Textarea::make('bio')
                ->label('О спикере')
                ->rows(4),
            Forms\Components\Repeater::make('links')
                ->label('Ссылки')
                ->schema([
                    Forms\Components\TextInput::make('label')->label('Название')->required(),
                    Forms\Components\TextInput::make('url')->label('URL')->url()->required(),
                ])
                ->columns(2)
                ->defaultItems(0)
                ->collapsible(),
            Forms\Components\Grid::make(2)->schema([
                Forms\Components\TextInput::make('sort')->label('Порядок')->numeric()->default(0),
                Forms\Components\Toggle::make('is_published')->label('Показывать на сайте')->default(true)->inline(false),
            ]),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->label('')
                    ->disk('public')
                    ->square(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Спикер')
                    ->description(fn (Speaker $record) => trim("{$record->position} · {$record->company}", ' ·'))
                    ->searchable(['name', 'company']),
                Tables\Columns\TextColumn::make('track.name')
                    ->label('Трек')
                    ->badge()
                    ->color(fn (Speaker $record) => $record->track?->color?->filamentColor() ?? 'gray'),
                Tables\Columns\TextColumn::make('talks_count')
                    ->label('Доклады')
                    ->counts('talks'),
                Tables\Columns\TextColumn::make('user.email')
                    ->label('Аккаунт')
                    ->placeholder('—')
                    ->toggleable(),
                Tables\Columns\IconColumn::make('is_published')
                    ->label('На сайте')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('track_id')->label('Трек')->relationship('track', 'name'),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getRecordRouteKeyName(): ?string
    {
        return 'id';
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSpeakers::route('/'),
        ];
    }
}
