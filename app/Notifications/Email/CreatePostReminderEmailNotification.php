<?php

declare(strict_types=1);

namespace App\Notifications\Email;

use App\Models\Polls\Poll;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CreatePostReminderEmailNotification extends Notification
{
    use Queueable;

    public function __construct(private Poll $poll) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('📊 Teile deine Ergebnisse: '.$this->poll->title)
            ->greeting('Hallo,')
            ->line('Deine Umfrage "'.$this->poll->title.'" ist seit einer Woche beendet, aber es gibt noch keinen Post dazu.')
            ->line('Die Teilnehmer freuen sich bestimmt über die Auswertung.')
            ->action('Post erstellen', route('filament.pr0p0ll.resources.umfragen.pr0post', ['record' => $this->poll->getKey()]))
            ->line('Danke, dass du pr0p0ll nutzt.');
    }
}
