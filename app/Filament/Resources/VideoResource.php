<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VideoResource\Pages;
use App\Models\Talk;
use App\Models\Video;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VideoResource extends Resource
{
    protected static ?string $model = Video::class;

    protected static ?string $navigationIcon = 'heroicon-o-play-circle';

    protected static ?string $navigationGroup = 'Контент';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'видеозапись';

    protected static ?string $pluralModelLabel = 'видеозаписи';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('talk_id')
                ->label('Доклад')
                ->relationship('talk', 'title', fn (Builder $query) => $query->with('event')->orderByDesc('starts_at'))
                ->getOptionLabelFromRecordUsing(fn (Talk $record) => "{$record->title} — {$record->event?->title}")
                ->searchable()
                ->preload()
                ->required()
                ->columnSpanFull(),
            Forms\Components\TextInput::make('title')
                ->label('Заголовок')
                ->helperText('Если пусто — используется название доклада.')
                ->maxLength(255)
                ->columnSpanFull(),
            Forms\Components\Tabs::make('source')
                ->columnSpanFull()
                ->tabs([
                    Forms\Components\Tabs\Tab::make('Ссылка')
                        ->icon('heroicon-o-link')
                        ->schema([
                            Forms\Components\TextInput::make('url')
                                ->label('Ссылка на видео')
                                ->helperText('YouTube, VK Видео или Rutube — плеер встроится автоматически.')
                                ->url()
                                ->maxLength(500)
                                ->requiredWithout('file'),
                        ]),
                    Forms\Components\Tabs\Tab::make('Файл')
                        ->icon('heroicon-o-arrow-up-tray')
                        ->schema([
                            Forms\Components\FileUpload::make('file')
                                ->label('Видеофайл (mp4/webm)')
                                ->disk('public')
                                ->directory('videos')
                                ->acceptedFileTypes(['video/mp4', 'video/webm'])
                                ->maxSize(1024 * 1024), // 1 ГБ (проверьте upload_max_filesize в php.ini)
                        ]),
                ]),
            Forms\Components\FileUpload::make('thumbnail')
                ->label('Обложка')
                ->helperText('Для YouTube обложка подставится автоматически.')
                ->image()
                ->imageEditor()
                ->imageCropAspectRatio('16:9')
                ->disk('public')
                ->directory('video-thumbnails')
                ->maxSize(4096),
            Forms\Components\TextInput::make('duration_seconds')
                ->label('Длительность')
                ->helperText('В формате мм:сс или чч:мм:сс')
                ->placeholder('44:20')
                ->formatStateUsing(fn ($state) => $state ? (new Video(['duration_seconds' => $state]))->duration_label : null)
                ->dehydrateStateUsing(function (?string $state) {
                    if (blank($state)) {
                        return null;
                    }

                    $parts = array_map('intval', array_reverse(explode(':', $state)));

                    return ($parts[0] ?? 0) + ($parts[1] ?? 0) * 60 + ($parts[2] ?? 0) * 3600;
                })
                ->regex('/^\d{1,2}(:\d{2}){1,2}$/'),
            Forms\Components\DateTimePicker::make('published_at')
                ->label('Дата публикации')
                ->seconds(false)
                ->native(false)
                ->default(now()),
            Forms\Components\Toggle::make('is_published')
                ->label('Опубликовано')
                ->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['talk.event', 'talk.speakers']))
            ->defaultSort('published_at', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail_url')
                    ->label('')
                    ->width(96)
                    ->height(54),
                Tables\Columns\TextColumn::make('talk.title')
                    ->label('Доклад')
                    ->description(fn (Video $record) => $record->talk?->speakerNames())
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('talk.event.title')->label('Мероприятие'),
                Tables\Columns\TextColumn::make('duration_label')->label('Длит.'),
                Tables\Columns\TextColumn::make('published_at')->label('Опубликовано')->date('d.m.Y')->sortable(),
                Tables\Columns\ToggleColumn::make('is_published')->label('На сайте'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_published')->label('Опубликовано'),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageVideos::route('/'),
        ];
    }
}
