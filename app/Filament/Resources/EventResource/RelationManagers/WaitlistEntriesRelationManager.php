<?php

namespace App\Filament\Resources\EventResource\RelationManagers;

use App\Filament\Resources\WaitlistEntryResource;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class WaitlistEntriesRelationManager extends RelationManager
{
    protected static string $relationship = 'waitlistEntries';

    protected static ?string $title = 'Лист ожидания';

    protected static ?string $modelLabel = 'запись';

    protected static ?string $pluralModelLabel = 'лист ожидания';

    public function table(Table $table): Table
    {
        return WaitlistEntryResource::table($table, withEventColumn: false);
    }
}
