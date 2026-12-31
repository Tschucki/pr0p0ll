<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\NotificationType;
use App\Models\Polls\Poll;
use App\Models\User;
use App\Notifications\Pr0gramm\CreatePostReminderPr0grammNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendCreatePostReminderPr0grammNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 15;

    public int $backoff = 120;

    public function __construct(private Poll $poll, private User $user) {}

    public function handle(): void
    {
        // Zwischen Dispatch und Ausführung kann der Post bereits verlinkt worden sein.
        if ($this->poll->original_content_link !== null) {
            return;
        }

        $type = NotificationType::where('identifier', \App\Enums\NotificationType::CREATEPOSTREMINDER)->first();

        if ($type !== null && in_array('pr0gramm', $this->user->getNotificationRoutesForType($type), true)) {
            $this->user->notify(new CreatePostReminderPr0grammNotification($this->poll));
        }
    }
}
