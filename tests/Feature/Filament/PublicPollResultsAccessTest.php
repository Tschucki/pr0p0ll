<?php

declare(strict_types=1);

use App\Filament\Pages\PollResults;
use App\Filament\Resources\PublicPollsResource;
use App\Models\Polls\PublicPoll;
use App\Models\User;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('pr0p0ll'));
});

it('allows a non-admin stranger to view public results', function () {
    $poll = makeClosedPoll();
    $publicPoll = PublicPoll::findOrFail($poll->getKey());

    $this->actingAs(User::factory()->create(['admin' => false]));

    expect(PublicPollsResource::canViewResults($publicPoll))->toBeTrue();
});

it('denies a non-admin stranger when results are not public', function () {
    $poll = makeClosedPoll(resultsPublic: false);
    $publicPoll = PublicPoll::findOrFail($poll->getKey());

    $this->actingAs(User::factory()->create(['admin' => false]));

    expect(PublicPollsResource::canViewResults($publicPoll))->toBeFalse();
});

it('allows the poll owner to view non-public results', function () {
    $owner = User::factory()->create(['admin' => false]);
    $poll = makeClosedPoll($owner, resultsPublic: false);
    $publicPoll = PublicPoll::findOrFail($poll->getKey());

    $this->actingAs($owner);

    expect(PublicPollsResource::canViewResults($publicPoll))->toBeTrue();
});

it('allows an admin to view non-public results', function () {
    $poll = makeClosedPoll(resultsPublic: false);
    $publicPoll = PublicPoll::findOrFail($poll->getKey());

    $this->actingAs(User::factory()->create(['admin' => true]));

    expect(PublicPollsResource::canViewResults($publicPoll))->toBeTrue();
});

it('mounts the results page for a non-admin when results are public', function () {
    $poll = makeClosedPoll();

    Livewire::actingAs(User::factory()->create(['admin' => false]))
        ->test(PollResults::class, ['record' => $poll->getKey()])
        ->assertOk();
});

it('returns 403 on the results page for a non-admin when results are not public', function () {
    $poll = makeClosedPoll(resultsPublic: false);

    Livewire::actingAs(User::factory()->create(['admin' => false]))
        ->test(PollResults::class, ['record' => $poll->getKey()])
        ->assertForbidden();
});

// Der Export enthält einzelne Antworten mit Alter, Geschlecht, Nationalität und Region.
it('offers the export only to the owner and admins', function (string $viewer, bool $isVisible) {
    $owner = User::factory()->create(['admin' => false]);
    $poll = makeClosedPoll($owner);
    $user = match ($viewer) {
        'owner' => $owner,
        'admin' => User::factory()->create(['admin' => true]),
        'stranger' => User::factory()->create(['admin' => false]),
    };

    $page = Livewire::actingAs($user)->test(PollResults::class, ['record' => $poll->getKey()])->assertOk();

    if ($isVisible) {
        $page->assertActionVisible('export');

        return;
    }

    // Auch ein direkter Aufruf am Button vorbei darf nichts auslösen.
    $page->assertActionHidden('export')
        ->call('mountAction', 'export')
        ->assertSet('mountedActions', []);
})->with([
    'owner' => ['owner', true],
    'admin' => ['admin', true],
    'stranger' => ['stranger', false],
]);
