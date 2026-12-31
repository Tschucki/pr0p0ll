<?php

declare(strict_types=1);

use App\Filament\Resources\AllPollsResource;
use App\Filament\Resources\AllPollsResource\Pages\ListAllPolls;
use App\Models\Polls\Poll;
use App\Models\User;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('pr0p0ll'));
    $this->actingAs(User::factory()->create(['admin' => true]));
});

it('zeigt Admins zuerst die Umfragen in Prüfung', function (): void {
    $inReview = Poll::find(makeDraftPoll(aAttributes: ['in_review' => true])->getKey());
    $running = Poll::find(makeOpenPoll()->getKey());

    Livewire::test(ListAllPolls::class)
        ->assertCanSeeTableRecords([$inReview])
        ->assertCanNotSeeTableRecords([$running])
        ->set('activeTab', 'laufend')
        ->assertCanSeeTableRecords([$running])
        ->assertCanNotSeeTableRecords([$inReview]);

    expect(AllPollsResource::getNavigationBadge())->toBe('1');
});

it('zeigt alle Umfragen, wenn nichts zu prüfen ist', function (): void {
    $running = Poll::find(makeOpenPoll()->getKey());

    Livewire::test(ListAllPolls::class)->assertSet('activeTab', 'alle')->assertCanSeeTableRecords([$running]);

    expect(AllPollsResource::getNavigationBadge())->toBeNull();
});
