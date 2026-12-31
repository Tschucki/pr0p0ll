<?php

declare(strict_types=1);

use App\Filament\Resources\PublicPollsResource\Pages\PollParticipation;
use App\Models\AnonymousUser;
use App\Models\Answer;
use App\Models\User;
use Filament\Facades\Filament;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('pr0p0ll'));
    $this->user = User::factory()->create(['admin' => false, 'birthday' => now()->subYears(30)]);
    $this->poll = makeOpenPoll();
    $this->toggle = addQuestion($this->poll, 'toggle');
    $this->radio = addQuestion($this->poll, 'radio', [['title' => 'Salami'], ['title' => 'Hawaii']]);
    $this->checkbox = addQuestion($this->poll, 'checkbox-list', [['title' => 'A'], ['title' => 'B'], ['title' => 'C']]);
    $this->text = addQuestion($this->poll, 'text');
});

function participationForm(User $user, int $pollId): Testable
{
    return Livewire::actingAs($user)->test(PollParticipation::class, ['record' => $pollId]);
}

it('speichert alle Antworttypen und die Bewertung', function (): void {
    participationForm($this->user, $this->poll->getKey())
        ->fillForm([
            (string) $this->toggle->getKey() => '0',
            (string) $this->radio->getKey() => 'Hawaii',
            (string) $this->checkbox->getKey() => ['A', 'C'],
            (string) $this->text->getKey() => 'Ananas ist super',
            'rating' => 4,
        ])
        ->call('participate')
        ->assertHasNoFormErrors()
        ->assertRedirect(route('filament.pr0p0ll.resources.umfragen.index'));

    expect($this->toggle->answers()->sole()->answerable->answer_value)->toBeFalse()
        ->and($this->radio->answers()->sole()->answerable->answer_value)->toBe('Hawaii')
        ->and($this->checkbox->answers->map->answerable->pluck('answer_value')->all())->toEqualCanonicalizing(['A', 'C'])
        ->and($this->text->answers()->sole()->user_id)->toBe($this->user->getKey())
        ->and($this->radio->answers()->sole()->user_id)->toBeNull()
        ->and(AnonymousUser::whereNotNull('poll_id')->count())->toBe(1)
        ->and($this->poll->participants()->sole()->pivot->rating)->toBe(4);
});

// Regression: Ein zweiter offener Tab konnte die Antworten doppelt speichern.
it('speichert keine zweite Teilnahme aus einem anderen Tab', function (): void {
    $aAnswers = [(string) $this->toggle->getKey() => '1'];
    $firstTab = participationForm($this->user, $this->poll->getKey())->fillForm($aAnswers);
    $secondTab = participationForm($this->user, $this->poll->getKey())->fillForm($aAnswers);

    $firstTab->call('participate');
    $secondTab->call('participate')->assertNotified('Antworten nicht gespeichert')->assertNoRedirect();

    expect(Answer::count())->toBe(1)
        ->and(AnonymousUser::count())->toBe(1)
        ->and($this->poll->participants()->count())->toBe(1);
});

it('speichert nichts, wenn die Umfrage währenddessen endet', function (): void {
    $component = participationForm($this->user, $this->poll->getKey())
        ->fillForm([(string) $this->toggle->getKey() => '1']);

    $this->travel(4)->weeks();
    $component->call('participate')->assertNotified('Antworten nicht gespeichert');

    expect(Answer::count())->toBe(0);
});

it('verlangt mindestens eine Antwort', function (): void {
    participationForm($this->user, $this->poll->getKey())
        ->call('participate')
        ->assertNotified('Antworten nicht gespeichert');

    expect($this->poll->participants()->count())->toBe(0);
});

it('lehnt Antworten ab, die nicht zur Auswahl stehen', function (): void {
    participationForm($this->user, $this->poll->getKey())
        ->fillForm([(string) $this->radio->getKey() => 'Manipuliert'])
        ->call('participate')
        ->assertHasFormErrors([(string) $this->radio->getKey()]);

    expect(Answer::count())->toBe(0);
});

it('leitet mit Hinweis zur Übersicht, wenn keine Teilnahme möglich ist', function (Closure $prepare): void {
    $prepare($this);

    $this->actingAs($this->user)
        ->get(route('filament.pr0p0ll.resources.umfragen.teilnehmen', ['record' => $this->poll->getKey()]))
        ->assertRedirect(route('filament.pr0p0ll.resources.umfragen.index'));
})->with([
    'bereits teilgenommen' => [fn ($test) => $test->poll->participants()->attach($test->user)],
    'beendet' => [fn ($test) => $test->travel(4)->weeks()],
    'außerhalb der Zielgruppe' => [fn ($test) => $test->poll->update(['target_group' => [['type' => 'min_age', 'data' => ['min_age' => 99]]]])],
]);

it('zeigt Eckdaten und die Beschreibung als bereinigtes Markdown', function (): void {
    $this->poll->update(['description' => '**Wichtig** <script>alert(1)</script>']);

    participationForm($this->user, $this->poll->getKey())
        ->assertSeeHtml('<strong>Wichtig</strong>')
        ->assertDontSeeHtml('<script>alert(1)</script>')
        ->assertSee('von '.$this->poll->user->name)
        ->assertSee('4 Fragen');
});

it('verrät den Ersteller anonymer Umfragen nicht', function (): void {
    $this->poll->update(['not_anonymous' => false]);

    participationForm($this->user, $this->poll->getKey())->assertDontSee($this->poll->user->name);
});

it('schlägt nach der Teilnahme die nächste offene Umfrage vor', function (): void {
    $next = makeOpenPoll(aAttributes: ['title' => 'Die nächste Umfrage']);
    $aAnswers = [(string) $this->toggle->getKey() => '1'];

    $component = participationForm($this->user, $this->poll->getKey())->fillForm($aAnswers)->call('participate')->assertNotified('Antworten abgegeben');
    $notification = $component->instance()->getSavedNotification()->toArray();

    expect($notification['actions'][0]['url'])->toEndWith("/umfragen/{$next->getKey()}/teilnehmen")
        ->and($notification['actions'][0]['label'])->toContain('Die nächste Umfrage');
});
