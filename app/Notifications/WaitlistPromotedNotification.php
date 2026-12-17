<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WaitlistPromotedNotification extends Notification
{
    use Queueable;

    public function __construct(public Event $event) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Место освободилось — вы зарегистрированы на {$this->event->full_title}")
            ->greeting("Здравствуйте, {$notifiable->name}!")
            ->line("На {$this->event->full_title} освободилось место, и мы перевели вас из листа ожидания в участники.")
            ->line('Когда: '.$this->event->dateLabel())
            ->line('Где: '.$this->event->location)
            ->action('Открыть билет', route('account'))
            ->line('Если планы изменились, отмените регистрацию в личном кабинете — место получит следующий в очереди.');
    }
}
