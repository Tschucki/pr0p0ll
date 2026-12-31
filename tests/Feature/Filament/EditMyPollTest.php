<?php

declare(strict_types=1);

use App\Filament\Resources\MyPollResource\Pages\EditMyPoll;
use App\Models\User;
use App\Services\PollQuestionSyncService;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('pr0p0ll'));
    $this->user = User::factory()->create(['admin' => false]);
    $this->actingAs($this->user);
    $this->poll = makeDraftPoll($this->user);
    $this->first = addQuestion($this->poll, 'toggle');
    $this->second = addQuestion($this->poll, 'radio', [['title' => 'A'], ['title' => 'B']]);
});

it('behält bestehende Fragen beim Speichern', function (): void {
    Livewire::test(EditMyPoll::class, ['record' => $this->poll->getKey()])
        ->fillForm(['title' => 'Neuer Titel'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($this->poll->refresh()->title)->toBe('Neuer Titel')
        ->and($this->poll->questions()->pluck('id')->all())->toBe([$this->first->getKey(), $this->second->getKey()])
        ->and($this->poll->questions()->pluck('position')->all())->toBe([1, 2]);
});

it('aktualisiert, ergänzt, sortiert und entfernt Fragen', function (): void {
    $aItems = $this->poll->getBuilderData();
    $aItems[1]['data']['title'] = 'Geändert';
    $aNewItem = ['type' => $aItems[0]['type'], 'data' => ['question_type_id' => $aItems[0]['type'], 'title' => 'Neu']];

    app(PollQuestionSyncService::class)->sync($this->poll, [$aItems[1], $aNewItem]);

    expect($this->poll->questions()->pluck('title')->all())->toBe(['Geändert', 'Neu'])
        ->and($this->poll->questions()->first()->getKey())->toBe($this->second->getKey())
        ->and($this->first->fresh())->toBeNull();
});

// Regression: Die Frage-ID kam ungeprüft aus dem Client und konnte Fragen anderer Umfragen überschreiben.
it('überschreibt keine Fragen fremder Umfragen', function (): void {
    $foreignQuestion = addQuestion(makeDraftPoll(), 'toggle');
    $aItem = $this->poll->getBuilderData()[0];
    $aItem['data']['id'] = $foreignQuestion->getKey();
    $aItem['data']['title'] = 'Gekapert';

    app(PollQuestionSyncService::class)->sync($this->poll, [$aItem]);

    expect($foreignQuestion->fresh()->title)->toBe('Frage toggle')
        ->and($this->poll->questions()->sole()->title)->toBe('Gekapert');
});
