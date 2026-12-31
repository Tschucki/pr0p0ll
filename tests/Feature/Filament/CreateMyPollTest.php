<?php

declare(strict_types=1);

use App\Filament\Resources\MyPollResource\Pages\CreateMyPoll;
use App\Models\Polls\MyPoll;
use App\Models\QuestionType;
use App\Models\User;
use App\Notifications\PollNeedsReviewNotification;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('pr0p0ll'));
    ensureQuestionTypes();
    $this->user = User::factory()->create(['admin' => false]);
});

function questionItem(string $component, string $title, array $aOptions = []): array
{
    $type = QuestionType::where('component', $component)->firstOrFail();

    return [
        'type' => (string) $type->getKey(),
        'data' => array_filter([
            'question_type_id' => $type->getKey(),
            'title' => $title,
            'description' => null,
            'options' => $aOptions !== [] ? array_map(fn (string $option): array => ['title' => $option, 'helperText' => null], $aOptions) : null,
        ], fn (mixed $value): bool => $value !== null) + ['description' => null],
    ];
}

it('öffnet die Seite zum Erstellen einer Umfrage', function (): void {
    $this->actingAs($this->user)
        ->get('/pr0p0ll/my-polls/create')
        ->assertOk()
        ->assertSee('Eigene Umfrage erstellen');
});

// Regression: Der Fragen-Builder warf seit dem Filament-5-Upgrade einen TypeError, sobald eine Frage hinzugefügt wurde.
it('rendert den Fragen-Builder ohne vorhandenen Record', function (): void {
    Livewire::actingAs($this->user)
        ->test(CreateMyPoll::class)
        ->fillForm(['questions' => [questionItem('toggle', 'Schmeckt Pizza?')]])
        ->assertOk()
        ->assertSee('Schmeckt Pizza?');
});

it('erstellt eine Umfrage mit Fragen als Entwurf', function (): void {
    Livewire::actingAs($this->user)
        ->test(CreateMyPoll::class)
        ->fillForm([
            'title' => 'Pizza-Umfrage',
            'description' => 'Es geht um Pizza',
            'closes_after' => '+3 weeks',
            'questions' => [
                questionItem('toggle', 'Schmeckt Pizza?'),
                questionItem('radio', 'Welche Pizza?', ['Salami', 'Hawaii']),
            ],
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertRedirect();

    $poll = MyPoll::withoutGlobalScopes()->sole();

    expect($poll->title)->toBe('Pizza-Umfrage')
        ->and($poll->user_id)->toBe($this->user->getKey())
        ->and($poll->isApproved())->toBeFalse()
        ->and($poll->isInReview())->toBeFalse()
        ->and($poll->questions->pluck('title')->all())->toBe(['Schmeckt Pizza?', 'Welche Pizza?'])
        ->and($poll->questions->last()->options)->toHaveCount(2);
});

it('verlangt Titel und mindestens eine Frage', function (): void {
    Livewire::actingAs($this->user)
        ->test(CreateMyPoll::class)
        ->fillForm(['title' => null, 'questions' => []])
        ->call('create')
        ->assertHasFormErrors(['title' => 'required', 'questions' => 'required']);

    expect(MyPoll::withoutGlobalScopes()->count())->toBe(0);
});

it('speichert und reicht die Umfrage in einem Schritt ein', function (): void {
    Notification::fake();
    $admin = User::factory()->create(['admin' => true]);

    Livewire::actingAs($this->user)
        ->test(CreateMyPoll::class)
        ->fillForm(['title' => 'Pizza-Umfrage', 'questions' => [questionItem('toggle', 'Schmeckt Pizza?')]])
        ->call('createAndSubmit')
        ->assertHasNoFormErrors()
        ->assertRedirect();

    expect(MyPoll::withoutGlobalScopes()->sole()->isInReview())->toBeTrue();
    Notification::assertSentTo($admin, PollNeedsReviewNotification::class);
});

it('reicht unvollständige Umfragen nicht ein', function (): void {
    Livewire::actingAs($this->user)
        ->test(CreateMyPoll::class)
        ->fillForm(['title' => 'Ohne Fragen'])
        ->call('createAndSubmit')
        ->assertHasFormErrors(['questions'])
        ->assertNotNotified('Zur Prüfung freigegeben');

    expect(MyPoll::withoutGlobalScopes()->count())->toBe(0);
});

it('lehnt doppelte Antwortmöglichkeiten ab', function (): void {
    Livewire::actingAs($this->user)
        ->test(CreateMyPoll::class)
        ->fillForm(['title' => 'Doppelt', 'questions' => [questionItem('radio', 'Welche Pizza?', ['Salami', 'Salami'])]])
        ->call('create')
        ->assertHasErrors();

    expect(MyPoll::withoutGlobalScopes()->count())->toBe(0);
});
