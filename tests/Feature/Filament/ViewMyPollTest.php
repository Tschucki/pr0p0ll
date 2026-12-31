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
