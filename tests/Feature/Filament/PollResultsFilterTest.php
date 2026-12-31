<?php

declare(strict_types=1);

use App\Filament\Pages\PollResults;
use App\Models\User;
use Filament\Facades\Filament;
use Livewire\Livewire;

const TOO_NARROW = 'Zu wenige Teilnehmer für diesen Filter';

beforeEach(function (): void {
    Filament::setCurrentPanel(Filament::getPanel('pr0p0ll'));

    $this->poll = makeClosedPoll();
    $this->question = addQuestion($this->poll, 'text');
    foreach (range(1, 5) as $index) {
        addAnswer($this->question, 'Text M'.$index, makeAnon(['gender' => 'M']));
    }
    foreach (range(1, 4) as $index) {
        addAnswer($this->question, 'Text F'.$index, makeAnon(['gender' => 'F']));
    }

    $this->results = fn (array $aFilters, ?User $user = null) => Livewire::withQueryParams($aFilters)
        ->actingAs($user ?? User::factory()->create(['admin' => false]))
        ->test(PollResults::class, ['record' => $this->poll->getKey()])
        ->assertOk();
});

it('zeigt gefilterte Ergebnisse ab fünf Teilnehmern', function (): void {
    ($this->results)(['gender' => 'M'])->assertSee('Text M1')->assertDontSee('Text F1')->assertDontSee(TOO_NARROW);
});

it('verbirgt gefilterte Ergebnisse unter fünf Teilnehmern, auch für Ersteller und Admins', function (): void {
    foreach ([null, $this->poll->user, User::factory()->create(['admin' => true])] as $user) {
        ($this->results)(['gender' => 'F'], $user)->assertSee(TOO_NARROW)->assertDontSee('Text F1');
    }
});

it('gibt verborgene Ergebnisse auch beim direkten Aufruf der Methode nicht heraus', function (): void {
    ($this->results)(['gender' => 'F'])->call('getEvaluation')->assertReturned(null);
});

it('zeigt ungefilterte Ergebnisse auch bei wenigen Teilnehmern', function (): void {
    $this->poll = makeClosedPoll();
    addAnswer(addQuestion($this->poll, 'text'), 'Einzige Antwort');

    ($this->results)([])->assertSee('Einzige Antwort')->assertDontSee(TOO_NARROW);
});

// Freitexte haben ein eigenes Profil ohne Umfrage, eine Person darf dadurch nicht doppelt zählen.
it('zählt jede Person nur einmal', function (): void {
    foreach (range(1, 4) as $index) {
        $answerType = $this->question->answerType()->create(['answer_value' => 'Freitext '.$index]);
        $this->question->answers()->create([
            'answerable_id' => $answerType->getKey(),
            'answerable_type' => $answerType::class,
            'poll_id' => $this->poll->getKey(),
            'anonymous_user_id' => makeAnon(['gender' => 'F'])->getKey(),
        ]);
    }

    ($this->results)(['gender' => 'F'])->assertSee(TOO_NARROW)->assertDontSee('Freitext 1');
});
