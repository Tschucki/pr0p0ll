<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Jobs\SendCreatePostReminderEmailNotification;
use App\Jobs\SendCreatePostReminderPr0grammNotification;
use App\Jobs\SendOwnPollClosedEmailNotification;
use App\Jobs\SendOwnPollClosedPr0grammNotification;
use App\Models\Polls\Poll;
use App\Services\PollOwnerNotifier;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;

class SendPollEndNotifications extends Command
{
    protected $signature = 'app:send-poll-end-notifications';

    protected $description = 'Benachrichtigt Ersteller über beendete Umfragen und erinnert sie nach einer Woche an den pr0-Post.';

    public function handle(PollOwnerNotifier $ownerNotifier): int
    {
        $ended = $this->processOnce(
            Poll::query()->where('closes_at', '<=', now()),
            'end_notification_sent_at',
            function (Poll $poll) use ($ownerNotifier): void {
                $ownerNotifier->ended($poll);
                SendOwnPollClosedEmailNotification::dispatch($poll, $poll->user);
                SendOwnPollClosedPr0grammNotification::dispatch($poll, $poll->user);
            },
        );

        $reminded = $this->processOnce(
            Poll::query()
                ->where('closes_at', '<=', now()->subWeek())
                ->whereNull('original_content_link')
                ->whereNull('result_post_uploaded_at'),
            'post_reminder_sent_at',
            function (Poll $poll): void {
                SendCreatePostReminderEmailNotification::dispatch($poll, $poll->user);
                SendCreatePostReminderPr0grammNotification::dispatch($poll, $poll->user);
            },
        );

        $this->info("{$ended} beendete Umfragen gemeldet, {$reminded} Erinnerungen verschickt.");

        return self::SUCCESS;
    }

    // Setzt den Marker vor dem Dispatch, damit parallele oder abgebrochene Läufe nichts doppelt verschicken.
    private function processOnce(Builder $query, string $markerColumn, callable $dispatch): int
    {
        $count = 0;

        $query
            ->where('approved', true)
            ->whereNull($markerColumn)
            ->with('user')
            ->lazyById()
            ->each(function (Poll $poll) use ($markerColumn, $dispatch, &$count): void {
                $isClaimed = Poll::whereKey($poll->getKey())->whereNull($markerColumn)->update([$markerColumn => now()]) === 1;

                if (! $isClaimed) {
                    return;
                }

                $dispatch($poll);
                $count++;
            });

        return $count;
    }
}
