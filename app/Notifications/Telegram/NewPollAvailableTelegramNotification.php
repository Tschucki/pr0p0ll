<?php

declare(strict_types=1);

namespace App\Notifications\Telegram;

use App\Models\Polls\Poll;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;
use NotificationChannels\Telegram\TelegramChannel;
use NotificationChannels\Telegram\TelegramMessage;

class NewPollAvailableTelegramNotification extends Notification
{
    use Queueable;

    private Poll $poll;

    /**
     * Create a new notification instance.
     */
    public function __construct(Poll $poll)
    {
        $this->poll = $poll;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [
            TelegramChannel::class,
        ];
    }

    public function toTelegram($notifiable): TelegramMessage
    {
        $url = route('filament.pr0p0ll.resources.umfragen.teilnehmen', [
            'record' => $this->poll,
        ]);

        return TelegramMessage::create()
            ->to(config('services.telegram-bot-api.channel'))
            ->line('*📊 Neue Umfrage verfügbar!*'."\n")
            ->line('*Titel:* '.TelegramMessage::escapeLegacyMarkdown($this->poll->title)."\n")
            ->when($this->poll->description, function (TelegramMessage $message): void {
                $message->line('*Beschreibung:* '.TelegramMessage::escapeLegacyMarkdown(Str::limit($this->poll->description, 1000))."\n");
            })
            ->when($this->poll->category, function (TelegramMessage $message): void {
                $message->line('*Kategorie:* '.TelegramMessage::escapeLegacyMarkdown($this->poll->category->title)."\n");
            })
            ->when($this->poll->not_anonymous, function (TelegramMessage $message): void {
                $pr0UserName = $this->poll->user->name;
                $message->line("*Benutzer:* [{$pr0UserName}](https://pr0gramm.com/user/".rawurlencode($pr0UserName).")\n");
            })
            ->line('*Endet am:* '.$this->poll->closes_at?->timezone('Europe/Berlin')->format('d.m.Y H:i')." Uhr\n")
            ->line("*URL:* [{$url}]({$url})")
            ->button('Jetzt teilnehmen', $url);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
