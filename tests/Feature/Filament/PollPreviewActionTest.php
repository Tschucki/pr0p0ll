<?php

declare(strict_types=1);

use App\Filament\Resources\AllPollsResource\Pages\ViewAllPolls;
use App\Models\User;
use Filament\Facades\Filament;
use Livewire\Livewire;

// Regression: Die Beschreibung wurde in der Admin-Vorschau ungefiltert als HTML ausgegeben.
it('entfernt Skripte aus der Beschreibung in der Vorschau', function (): void {
    Filament::setCurrentPanel(Filament::getPanel('pr0p0ll'));
    $poll = makeDraftPoll(aAttributes: ['in_review' => true, 'description' => 'Hallo <img src=x onerror="alert(1)"> **Welt**']);

    Livewire::actingAs(User::factory()->create(['admin' => true]))
        ->test(ViewAllPolls::class, ['record' => $poll->getKey()])
        ->mountAction('Vorschau anzeigen')
        ->assertMountedActionModalDontSeeHtml('onerror')
        ->assertMountedActionModalSeeHtml('<strong>Welt</strong>');
});
