<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Inertia\Testing\AssertableInertia;

beforeEach(fn () => Cache::flush());

it('zeigt nur offene, genehmigte Umfragen und keine Ersteller', function (): void {
    $owner = User::factory()->create(['name' => 'GeheimerErsteller']);
    $late = makeOpenPoll($owner, ['title' => 'Endet spät', 'closes_at' => now()->addWeeks(2), 'target_group' => [['type' => 'gender', 'data' => ['gender' => 'F']]]]);
    $soon = makeOpenPoll($owner, ['title' => 'Endet bald', 'closes_at' => now()->addDay()]);
    addQuestion($soon, 'toggle');
    makeDraftPoll($owner);
    makeDraftPoll($owner, ['in_review' => true]);
    makeClosedPoll($owner);

    $this->get(route('frontend.landing'))
        ->assertOk()
        ->assertDontSee('GeheimerErsteller')
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Frontend/Landing', false)
            ->has('openPolls', 2)
            ->where('openPolls.0.title', 'Endet bald')
            ->where('openPolls.0.questionCount', '1 Frage')
            ->where('openPolls.0.url', fn (string $url): bool => str_ends_with($url, "/umfragen/{$soon->getKey()}/teilnehmen"))
            ->where('openPolls.0.hasTargetGroup', false)
            ->where('openPolls.1.title', 'Endet spät')
            ->where('openPolls.1.hasTargetGroup', true)
            ->where('latestResult', null));
});

it('zeigt die Antworten der zuletzt auf pr0gramm veröffentlichten Umfrage', function (): void {
    $poll = makeClosedPoll();
    $poll->update(['original_content_link' => 'https://pr0gramm.com/new/1']);
    addAnswer(addQuestion($poll, 'text'), 'Freitext bleibt intern');
    $question = addQuestion($poll, 'radio', [['title' => 'Salami'], ['title' => 'Hawaii']]);
    foreach (['Hawaii', 'Hawaii', 'Salami'] as $value) {
        addAnswer($question, $value);
    }

    $this->get(route('frontend.landing'))
        ->assertDontSee('Freitext bleibt intern')
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->where('latestResult.poll', 'Test Umfrage')
            ->where('latestResult.url', 'https://pr0gramm.com/new/1')
            ->where('latestResult.options.0.label', 'Hawaii')
            ->where('latestResult.options.0.formatted', '67 %')
            ->has('latestResult.options', 2));
});

it('zeigt keine Fragen, die im Post ausgeblendet wurden', function (): void {
    $poll = makeClosedPoll();
    $question = addQuestion($poll, 'toggle');
    addAnswer($question, true);
    $poll->update([
        'original_content_link' => 'https://pr0gramm.com/new/1',
        'result_post_config' => ['questions' => [$question->getKey() => ['display' => false]]],
    ]);

    $this->get(route('frontend.landing'))->assertInertia(fn (AssertableInertia $page) => $page->where('latestResult', null));
});

it('verrät keine Ergebnisse, bevor der Post veröffentlicht ist', function (): void {
    addAnswer(addQuestion(makeClosedPoll(), 'toggle'), true);

    $this->get(route('frontend.landing'))->assertInertia(fn (AssertableInertia $page) => $page->where('latestResult', null));
});
