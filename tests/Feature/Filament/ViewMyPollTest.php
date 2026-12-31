<?php

declare(strict_types=1);

use App\Filament\Resources\MyPollResource\Pages\ViewMyPoll;
use App\Models\User;
use Filament\Facades\Filament;
use Livewire\Livewire;

// Regression: Angezeigt wurde immer die volle Laufzeit ab heute, nicht das tatsächliche Ende.
it('zeigt für veröffentlichte Umfragen das tatsächliche Enddatum in deutscher Zeit', function (): void {
    Filament::setCurrentPanel(Filament::getPanel('pr0p0ll'));
    $owner = User::factory()->create();
    $poll = makeOpenPoll($owner, ['closes_at' => '2036-07-01 20:30:00']);

    Livewire::actingAs($owner)->test(ViewMyPoll::class, ['record' => $poll->getKey()])->assertSee('01.07.2036 22:30 Uhr');
});

it('bietet nur für laufende Umfragen einen Link zum Teilen an', function (): void {
    Filament::setCurrentPanel(Filament::getPanel('pr0p0ll'));
    $owner = User::factory()->create();
    $open = makeOpenPoll($owner);
    $closed = makeClosedPoll($owner);

    Livewire::actingAs($owner)->test(ViewMyPoll::class, ['record' => $open->getKey()])->assertSee("/umfragen/{$open->getKey()}/teilnehmen");
    Livewire::actingAs($owner)->test(ViewMyPoll::class, ['record' => $closed->getKey()])->assertDontSee('Link zum Teilen');
});

it('zeigt die durchschnittliche Bewertung', function (): void {
    Filament::setCurrentPanel(Filament::getPanel('pr0p0ll'));
    $owner = User::factory()->create();
    $poll = makeOpenPoll($owner);

    Livewire::actingAs($owner)->test(ViewMyPoll::class, ['record' => $poll->getKey()])->assertSee('Noch keine');

    foreach ([4, 5, null] as $rating) {
        $poll->participants()->attach(User::factory()->create(), ['rating' => $rating]);
    }

    Livewire::actingAs($owner)->test(ViewMyPoll::class, ['record' => $poll->getKey()])->assertSee('4,5 / 5');
});
