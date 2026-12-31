<?php

declare(strict_types=1);

use App\Filament\Resources\PublicPollsResource;
use App\Filament\Resources\PublicPollsResource\Pages\ListPublicPolls;
use App\Filament\Widgets\OpenPollsWidget;
use App\Models\Category;
use App\Models\Polls\PublicPoll;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Once;
use Livewire\Livewire;

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('pr0p0ll'));
    $this->user = User::factory()->create(['gender' => 'M']);
    $this->actingAs($this->user);
});

it('zeigt offene Umfragen der eigenen Zielgruppe, bald endende zuerst', function (): void {
    $late = makeOpenPoll(aAttributes: ['title' => 'Endet spät', 'closes_at' => now()->addWeeks(2)]);
    $soon = makeOpenPoll(aAttributes: ['title' => 'Endet bald', 'closes_at' => now()->addDay()]);
    $foreign = makeOpenPoll(aAttributes: ['title' => 'Nur Frauen', 'target_group' => [['type' => 'gender', 'data' => ['gender' => 'F']]]]);
    $participated = makeOpenPoll(aAttributes: ['title' => 'Schon erledigt']);
    $participated->participants()->attach($this->user);

    $toPublic = fn (...$aPolls) => PublicPoll::findMany(array_map(fn ($poll) => $poll->getKey(), $aPolls));

    Livewire::test(ListPublicPolls::class)
        ->assertSeeInOrder(['Endet bald', 'Endet spät'])
        ->assertCanSeeTableRecords($toPublic($soon, $late))
        ->assertCanNotSeeTableRecords($toPublic($foreign, $participated));

    expect(PublicPollsResource::getNavigationBadge())->toBe('2');
});

it('zeigt alle Zielgruppen-Kriterien an, nicht nur das erste', function (): void {
    $poll = makeOpenPoll(aAttributes: ['target_group' => [
        ['type' => 'gender', 'data' => ['gender' => 'M']],
        ['type' => 'max_age', 'data' => ['max_age' => 99]],
        ['type' => 'region', 'data' => ['region' => ['Berlin']]],
    ]]);
    $withoutTargetGroup = makeOpenPoll(aAttributes: ['target_group' => []]);

    Livewire::test(ListPublicPolls::class, ['activeTab' => 'alle'])
        ->assertTableActionHidden('target_group', PublicPoll::find($withoutTargetGroup->getKey()))
        ->mountTableAction('target_group', PublicPoll::find($poll->getKey()))
        ->assertMountedActionModalSee(['Höchstalter', '99 Jahre', 'Berlin']);
});

it('braucht für mehr Umfragen nicht mehr Datenbankabfragen', function (): void {
    $aTargetGroup = ['target_group' => [['type' => 'gender', 'data' => ['gender' => 'M']]]];
    $countQueries = function (): int {
        Once::flush();
        DB::flushQueryLog();
        DB::enableQueryLog();
        Livewire::test(ListPublicPolls::class, ['activeTab' => 'alle'])->assertSuccessful();

        return count(DB::getQueryLog());
    };

    makeOpenPoll(aAttributes: $aTargetGroup);
    $countQueries();
    $withOnePoll = $countQueries();

    foreach (range(1, 5) as $ignored) {
        makeOpenPoll(aAttributes: $aTargetGroup);
    }

    expect($countQueries())->toBe($withOnePoll);
});

it('filtert nach Kategorie und bald endenden Umfragen', function (): void {
    $category = Category::create(['title' => 'Essen', 'enabled' => true]);
    $food = PublicPoll::find(makeOpenPoll(aAttributes: ['category_id' => $category->getKey()])->getKey());
    $endsSoon = PublicPoll::find(makeOpenPoll(aAttributes: ['closes_at' => now()->addDay()])->getKey());

    Livewire::test(ListPublicPolls::class)
        ->filterTable('category_id', [$category->getKey()])
        ->assertCanSeeTableRecords([$food])
        ->assertCanNotSeeTableRecords([$endsSoon])
        ->resetTableFilters()
        ->filterTable('ends_soon')
        ->assertCanSeeTableRecords([$endsSoon])
        ->assertCanNotSeeTableRecords([$food]);
});

it('zeigt offene Umfragen auf dem Dashboard', function (): void {
    Livewire::test(OpenPollsWidget::class)->assertSee('Du bist auf dem neuesten Stand');
    Once::flush();

    $open = PublicPoll::find(makeOpenPoll()->getKey());
    $foreign = PublicPoll::find(makeOpenPoll(aAttributes: ['target_group' => [['type' => 'gender', 'data' => ['gender' => 'F']]]])->getKey());

    Livewire::test(OpenPollsWidget::class)
        ->assertCanSeeTableRecords([$open])
        ->assertCanNotSeeTableRecords([$foreign])
        ->assertSee("/umfragen/{$open->getKey()}/teilnehmen");
});
