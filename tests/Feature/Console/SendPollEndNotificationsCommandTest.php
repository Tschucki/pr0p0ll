<?php

declare(strict_types=1);

use App\Enums\NotificationType as NotificationTypeEnum;
use App\Jobs\SendCreatePostReminderEmailNotification;
use App\Jobs\SendCreatePostReminderPr0grammNotification;
use App\Jobs\SendOwnPollClosedEmailNotification;
use App\Jobs\SendOwnPollClosedPr0grammNotification;
use App\Models\NotificationChannel;
use App\Models\NotificationType;
use App\Models\Polls\Poll;
use App\Models\User;
use App\Notifications\Email\CreatePostReminderEmailNotification;
use App\Notifications\Pr0gramm\CreatePostReminderPr0grammNotification;
use App\Notifications\Pr0gramm\OwnPollClosedPr0grammNotification;
use Database\Seeders\NotificationChannelSeeder;
use Database\Seeders\NotificationTypeSeeder;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;

function enableNotification(User $user, string $route, NotificationTypeEnum $type): void
{
    (new NotificationChannelSeeder)->run();
    (new NotificationTypeSeeder)->run();

    $user->notificationSettings()->create([
        'notification_channel_id' => NotificationChannel::where('route', $route)->sole()->getKey(),
        'notification_type_id' => NotificationType::where('identifier', $type)->sole()->getKey(),
        'enabled' => true,
    ]);
}

it('meldet eine beendete Umfrage genau einmal', function (): void {
    Queue::fake();
    $poll = makeOpenPoll();

    $this->artisan('app:send-poll-end-notifications')->assertSuccessful();
    Queue::assertNothingPushed();

    $poll->update(['closes_at' => now()->subMinute()]);
    $this->artisan('app:send-poll-end-notifications')->assertSuccessful();
    $this->artisan('app:send-poll-end-notifications')->assertSuccessful();

    Queue::assertPushed(SendOwnPollClosedEmailNotification::class, 1);
    Queue::assertPushed(SendOwnPollClosedPr0grammNotification::class, 1);
    Queue::assertNotPushed(SendCreatePostReminderEmailNotification::class);
});

it('erinnert eine Woche nach Ende einmalig an den Post', function (): void {
    Queue::fake();
    makeOpenPoll(aAttributes: ['closes_at' => now()->subDays(8)]);
    makeOpenPoll(aAttributes: ['closes_at' => now()->subDays(8), 'original_content_link' => 'https://pr0gramm.com/new/1']);

    $this->artisan('app:send-poll-end-notifications')->assertSuccessful();
    $this->artisan('app:send-poll-end-notifications')->assertSuccessful();

    Queue::assertPushed(SendCreatePostReminderEmailNotification::class, 1);
    Queue::assertPushed(SendCreatePostReminderPr0grammNotification::class, 1);
});

it('ignoriert deaktivierte Umfragen', function (): void {
    Queue::fake();
    makeOpenPoll(aAttributes: ['closes_at' => now()->subDays(8), 'approved' => false]);

    $this->artisan('app:send-poll-end-notifications')->assertSuccessful();

    Queue::assertNothingPushed();
});

// Regression: Der Job verschickte die Nachricht für genehmigte Umfragen.
it('verschickt beim Umfrageende die passende pr0gramm-Nachricht', function (): void {
    Notification::fake();
    $user = User::factory()->create();
    enableNotification($user, 'pr0gramm', NotificationTypeEnum::OWNPOLLHASENDED);

    (new SendOwnPollClosedPr0grammNotification(Poll::find(makeClosedPoll($user)->getKey()), $user))->handle();

    Notification::assertSentTo($user, OwnPollClosedPr0grammNotification::class);
});

it('verschickt Erinnerungen nur auf aktivierten Kanälen', function (): void {
    Notification::fake();
    $user = User::factory()->create();
    enableNotification($user, 'mail', NotificationTypeEnum::CREATEPOSTREMINDER);
    $poll = Poll::find(makeClosedPoll($user)->getKey());

    (new SendCreatePostReminderEmailNotification($poll, $user))->handle();
    (new SendCreatePostReminderPr0grammNotification($poll, $user))->handle();

    Notification::assertSentOnDemand(CreatePostReminderEmailNotification::class);
    Notification::assertNotSentTo($user, CreatePostReminderPr0grammNotification::class);
});

it('verschickt keine Erinnerung, wenn der Post inzwischen existiert', function (): void {
    Notification::fake();
    $user = User::factory()->create();
    enableNotification($user, 'mail', NotificationTypeEnum::CREATEPOSTREMINDER);
    $poll = makeClosedPoll($user);
    $poll->update(['original_content_link' => 'https://pr0gramm.com/new/1']);

    (new SendCreatePostReminderEmailNotification(Poll::find($poll->getKey()), $user))->handle();

    Notification::assertNothingSent();
});
