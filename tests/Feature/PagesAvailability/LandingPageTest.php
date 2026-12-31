<?php

declare(strict_types=1);

use App\Models\User;
use Inertia\Testing\AssertableInertia;

it('zeigt keine echten Umfragen, Fragen oder Ergebnisse', function (): void {
    $owner = User::factory()->create(['name' => 'GeheimerErsteller']);
    $open = makeOpenPoll($owner, ['title' => 'Echte offene Umfrage', 'closes_at' => now()->addDay()]);
    addQuestion($open, 'toggle')->update(['title' => 'Echte Frage']);
    $closed = makeClosedPoll($owner);
    $closed->update(['title' => 'Echte beendete Umfrage', 'original_content_link' => 'https://pr0gramm.com/new/1']);
    addAnswer(addQuestion($closed, 'text'), 'Echte Antwort');

    $response = $this->get(route('frontend.landing'))->assertOk();

    foreach (['Echte offene Umfrage', 'Echte Frage', 'Echte beendete Umfrage', 'Echte Antwort', 'GeheimerErsteller', 'pr0gramm.com/new/1'] as $text) {
        $response->assertDontSee($text);
    }
});

it('zählt nur genehmigte, laufende Umfragen als offen', function (): void {
    makeOpenPoll(aAttributes: ['closes_at' => now()->addDay()]);
    makeDraftPoll();
    makeDraftPoll(aAttributes: ['in_review' => true]);
    makeClosedPoll();

    $this->get(route('frontend.landing'))
        ->assertInertia(fn (AssertableInertia $page) => $page->component('Frontend/Landing', false)->where('openPollCount', 1));
});
