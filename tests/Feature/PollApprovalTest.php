<?php

declare(strict_types=1);

use App\Filament\Resources\MyPollResource\Pages\ViewMyPoll;
use App\Jobs\SendParticipatedPollResultPublishedEmailNotification;
use App\Jobs\SendPollAcceptedTelegramNotification;
use App\Jobs\SendPollDeclinedEmailNotification;
use App\Jobs\SendResultPublishedTelegramNotification;
use App\Models\NotificationChannel;
use App\Models\NotificationType;
use App\Models\Polls\MyPoll;
use App\Models\Polls\Poll;
use App\Models\User;
use App\Notifications\PollNeedsReviewNotification;
use App\Notifications\Telegram\NewPollAvailableTelegramNotification;
use Database\Seeders\NotificationChannelSeeder;
use Database\Seeders\NotificationTypeSeeder;
use Filament\Facades\Filament;
use Filament\Notifications\DatabaseNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;

beforeEach(function () {
    (new NotificationChannelSeeder)->run();
    (new NotificationTypeSeeder)->run();
    Queue::fake();
    $this->owner = User::factory()->create(['admin' => false]);
    $this->poll = Poll::find(makeDraftPoll($this->owner, ['in_review' => true])->getKey());
});

it('veröffentlicht eine genehmigte Umfrage und entfernt den alten Ablehnungsgrund', function (): void {
    $this->poll->deny('Bitte Rechtschreibung prüfen');
    expect($this->poll->refresh())->admin_notes->toBe('Bitte Rechtschreibung prüfen')->closes_at->toBeNull();
    Queue::assertPushed(SendPollDeclinedEmailNotification::class);

    $this->poll->approve();

    expect($this->poll->refresh()->isVisibleForPublic())->toBeTrue()
        ->and($this->poll->admin_notes)->toBeNull()
        ->and($this->poll->closes_at->isFuture())->toBeTrue();
});

it('setzt das Enddatum beim Deaktivieren zurück', function (): void {
    $this->poll->approve();
    $this->poll->disable('Spam');

    expect($this->poll->refresh())->closes_at->toBeNull()->approved->toBeFalse();
});

// Regression: Der Unique-Lock galt für alle Umfragen, die zweite Freigabe ging im Kanal verloren.
it('meldet zwei kurz nacheinander genehmigte Umfragen im Telegram-Kanal', function (): void {
    $secondPoll = Poll::find(makeDraftPoll($this->owner, ['in_review' => true])->getKey());

    $this->poll->approve();
    $secondPoll->approve();

    Queue::assertPushed(SendPollAcceptedTelegramNotification::class, 2);
});

it('escaped Markdown in der Telegram-Nachricht', function (): void {
    config(['services.telegram-bot-api.channel' => '1']);
    $this->poll->update(['title' => 'Wie_findet ihr *das*?', 'closes_at' => now()]);

    $aPayload = (new NewPollAvailableTelegramNotification($this->poll))->toTelegram(new stdClass)->toArray();

    expect($aPayload['text'])->toContain('Wie\_findet ihr \*das\*?');
});

it('hinterlässt dem Ersteller einen Hinweis im Panel', function (): void {
    Notification::fake();
    $this->poll->deny('Zu <b>ungenau</b>');

    Notification::assertSentTo($this->owner, DatabaseNotification::class, fn ($notification): bool => $notification->data['title'] === 'Deine Umfrage wurde abgelehnt'
        && str_contains($notification->data['body'], 'Zu &lt;b&gt;ungenau'));
});

it('benachrichtigt Admins über die Queue, wenn eine Umfrage eingereicht wird', function (): void {
    Notification::fake();
    Filament::setCurrentPanel(Filament::getPanel('pr0p0ll'));
    $admin = User::factory()->create(['admin' => true]);
    $draft = makeDraftPoll($this->owner);

    Livewire::actingAs($this->owner)
        ->test(ViewMyPoll::class, ['record' => $draft->getKey()])
        ->callAction('submit_for_review')
        ->assertHasNoErrors();

    Notification::assertSentTo($admin, PollNeedsReviewNotification::class);
    expect(new PollNeedsReviewNotification($this->poll))->toBeInstanceOf(ShouldQueue::class);
});

it('verschickt Benachrichtigungen, wenn der Ersteller den Post selbst verlinkt', function (): void {
    Filament::setCurrentPanel(Filament::getPanel('pr0p0ll'));
    $poll = makeClosedPoll($this->owner);
    $participant = User::factory()->create();
    $poll->participants()->attach($participant);
    $participant->updateNotificationSettings([NotificationChannel::where('route', 'mail')->value('id') => NotificationType::pluck('id')->mapWithKeys(fn (int $id): array => [$id => true])->all()]);

    $component = Livewire::actingAs($this->owner)->test(ViewMyPoll::class, ['record' => $poll->getKey()]);
    $component->callAction('add_original_content', ['original_content_link' => 'https://pr0gramm.com.example.org/new/1'])
        ->assertHasActionErrors(['original_content_link']);
    $component->setActionData(['original_content_link' => 'https://pr0gramm.com/new/123'])->callMountedAction();

    expect(MyPoll::withoutGlobalScopes()->find($poll->getKey())->original_content_link)->toBe('https://pr0gramm.com/new/123');
    Queue::assertPushed(SendResultPublishedTelegramNotification::class);
    Queue::assertPushed(SendParticipatedPollResultPublishedEmailNotification::class);
});
