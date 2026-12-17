<?php

namespace App\Filament\Resources\EventResource\RelationManagers;

use App\Filament\Resources\RegistrationResource;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class RegistrationsRelationManager extends RelationManager
{
    protected static string $relationship = 'registrations';

    protected static ?string $title = 'Регистрации';

    protected static ?string $modelLabel = 'регистрация';

    protected static ?string $pluralModelLabel = 'регистрации';

    public function table(Table $table): Table
    {
        // Те же колонки и действия (отметка посещения, отмена), что и в общем списке
        return RegistrationResource::table($table, withEventColumn: false)
            ->recordTitleAttribute('ticket_code');
    }
}
