<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Polls\Poll;
use App\Notifications\Telegram\NewPollAvailableTelegramNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;

class SendPollAcceptedTelegramNotification implements ShouldBeUnique, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private Poll $poll;

    public int $tries = 15;

    public int $backoff = 120;

    // Falls ein Worker abstürzt, darf der Lock nicht ewig bestehen bleiben.
    public int $uniqueFor = 3600;

    /**
     * Create a new job instance.
     */
    public function __construct(Poll $poll)
    {
        $this->poll = $poll;
    }

    // Ohne eigene ID gilt der Lock für alle Umfragen, und eine zweite Freigabe kurz danach geht verloren.
    public function uniqueId(): string
    {
        return (string) $this->poll->getKey();
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (blank(config('services.telegram-bot-api.channel'))) {
            return;
        }

        Notification::route('telegram', config('services.telegram-bot-api.channel'))->notify(new NewPollAvailableTelegramNotification($this->poll));
    }
}
