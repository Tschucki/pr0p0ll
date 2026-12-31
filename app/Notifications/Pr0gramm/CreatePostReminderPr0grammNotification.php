<?php

declare(strict_types=1);

namespace App\Notifications\Pr0gramm;

use App\Models\Polls\Poll;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Pr0gramm\Pr0grammChannel;

class CreatePostReminderPr0grammNotification extends Notification
{
    use Queueable;

    public function __construct(private Poll $poll) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [Pr0grammChannel::class];
    }

    public function toPr0gramm(object $notifiable): string
    {
        $url = route('filament.pr0p0ll.resources.umfragen.pr0post', ['record' => $this->poll->getKey()]);

        return 'Hallo, deine Umfrage "'.$this->poll->title.'" ist seit einer Woche beendet, aber es gibt noch keinen Post dazu.'."\n".'Hier kannst du ihn erstellen: '.$url;
    }
}
