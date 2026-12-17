<?php

namespace App\Filament\Resources\EventResource\Pages;

use App\Filament\Resources\EventResource;
use App\Services\WaitlistService;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditEvent extends EditRecord
{
    protected static string $resource = EventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('fill_from_waitlist')
                ->label('Заполнить места из очереди')
                ->icon('heroicon-o-arrow-up-circle')
                ->color('warning')
                ->requiresConfirmation()
                ->action(function (WaitlistService $waitlist) {
                    $count = $waitlist->fillFreeSeats($this->record);

                    Notification::make()
                        ->title($count ? "Переведено из листа ожидания: {$count}" : 'Свободных мест или ожидающих нет')
                        ->success()
                        ->send();
                }),
            Actions\Action::make('view_site')
                ->label('Открыть на сайте')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->url(fn () => route('events.show', $this->record))
                ->openUrlInNewTab(),
            Actions\DeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
