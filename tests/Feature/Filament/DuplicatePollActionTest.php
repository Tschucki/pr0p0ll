<?php

declare(strict_types=1);

use App\Filament\Resources\MyPollResource\Pages\EditMyPoll;
use App\Filament\Resources\MyPollResource\Pages\ListMyPolls;
use App\Models\Polls\MyPoll;
use App\Models\User;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('pr0p0ll'));
    $this->owner = User::factory()->create();
});

it('kopiert eine Umfrage mit Fragen in einen neuen Entwurf', function (): void {
    $poll = makeClosedPoll($this->owner);
    $poll->update(['title' => str_repeat('ä', 255), 'original_content_link' => 'https://pr0gramm.com/new/1', 'target_group' => [['type' => 'gender', 'data' => ['gender' => 'F']]]]);
    addAnswer(addQuestion($poll, 'radio', [['title' => 'Ja'], ['title' => 'Nein']]), 'Ja');
    addQuestion($poll, 'text');
    $aOriginalQuestionIds = $poll->questions()->pluck('id')->all();

    Livewire::actingAs($this->owner)->test(ListMyPolls::class)->callTableAction('duplicate', $poll)->assertRedirect();

    $copy = MyPoll::whereKeyNot($poll->getKey())->sole();

    expect($copy)
        ->title->toEndWith('(Kopie)')
        ->user_id->toBe($this->owner->getKey())
        ->original_content_link->toBeNull()
        ->closes_at->toBeNull()
        ->and($copy->refresh()->isApproved())->toBeFalse()
        ->and($copy->target_group)->toEqual($poll->target_group)
        ->and($copy->questions->pluck('title')->all())->toBe($poll->questions()->pluck('title')->all())
        ->and($copy->questions->pluck('id')->intersect($aOriginalQuestionIds))->toBeEmpty()
        ->and($copy->answers()->count())->toBe(0)
        ->and($poll->questions()->pluck('id')->all())->toBe($aOriginalQuestionIds);

    Livewire::test(EditMyPoll::class, ['record' => $copy->getKey()])->assertSuccessful();
});

it('zeigt in der Übersicht den passenden Status', function (array $aAttributes, string $label): void {
    makeDraftPoll($this->owner, $aAttributes);

    Livewire::actingAs($this->owner)->test(ListMyPolls::class)->assertSee($label);
})->with([
    'Entwurf' => [[], 'Entwurf'],
    'in Prüfung' => [['in_review' => true], 'In Überprüfung'],
    'abgelehnt' => [['admin_notes' => 'Bitte Fehler korrigieren'], 'Abgelehnt'],
    'öffentlich' => [['approved' => true, 'visible_to_public' => true, 'published_at' => now()], 'Öffentlich sichtbar'],
    'beendet' => [['approved' => true, 'visible_to_public' => true, 'published_at' => now()->subYear()], 'Beendet'],
]);
