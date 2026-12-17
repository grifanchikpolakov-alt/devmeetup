<?php

namespace App\Filament\Resources;

use App\Enums\UserRole;
use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Система';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'пользователь';

    protected static ?string $pluralModelLabel = 'пользователи';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label('Имя и фамилия')->required()->maxLength(120),
            Forms\Components\TextInput::make('email')->label('Email')->email()->required()->unique(ignoreRecord: true),
            Forms\Components\Select::make('role')
                ->label('Роль')
                ->options(UserRole::options())
                ->default(UserRole::Participant->value)
                ->required()
                // нельзя снять роль администратора с самого себя
                ->disabled(fn (?User $record) => $record?->is(auth()->user())),
            Forms\Components\TextInput::make('position')->label('Должность')->maxLength(120),
            Forms\Components\TextInput::make('company')->label('Компания')->maxLength(120),
            Forms\Components\TextInput::make('password')
                ->label('Пароль')
                ->password()
                ->revealable()
                ->rule(Password::min(8))
                ->dehydrateStateUsing(fn (string $state) => Hash::make($state))
                ->dehydrated(fn (?string $state) => filled($state))
                ->required(fn (string $operation) => $operation === 'create')
                ->helperText(fn (string $operation) => $operation === 'edit' ? 'Оставьте пустым, чтобы не менять.' : null),
            Forms\Components\FileUpload::make('avatar')
                ->label('Аватар')
                ->image()
                ->avatar()
                ->disk('public')
                ->directory('avatars')
                ->maxSize(2048),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Пользователь')
                    ->description(fn (User $record) => $record->email)
                    ->searchable(['name', 'email']),
                Tables\Columns\TextColumn::make('role')
                    ->label('Роль')
                    ->badge()
                    ->formatStateUsing(fn (UserRole $state) => $state->label())
                    ->color(fn (UserRole $state) => $state->color()),
                Tables\Columns\TextColumn::make('company')->label('Компания')->toggleable(),
                Tables\Columns\TextColumn::make('active_registrations_count')
                    ->label('Регистрации')
                    ->counts('activeRegistrations'),
                Tables\Columns\TextColumn::make('created_at')->label('Создан')->date('d.m.Y')->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')->label('Роль')->options(UserRole::options()),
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
            'index' => Pages\ManageUsers::route('/'),
        ];
    }
}
