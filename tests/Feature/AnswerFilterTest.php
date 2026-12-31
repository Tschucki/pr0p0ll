<?php

declare(strict_types=1);

use App\Models\Answer;

// Regression: "Höchstalter 30" schloss 30-Jährige aus.
it('filtert Antworten nach Alter inklusive der Grenzen', function (): void {
    $question = addQuestion(makeClosedPoll(), 'text');
    addAnswer($question, 'dreißig', makeAnon(['birthday' => now()->subYears(30)->subMonth()]));
    addAnswer($question, 'einunddreißig', makeAnon(['birthday' => now()->subYears(31)]));

    expect(Answer::query()->filter(['max_age' => '30'])->count())->toBe(1)
        ->and(Answer::query()->filter(['max_age' => '31'])->count())->toBe(2)
        ->and(Answer::query()->filter(['min_age' => '31'])->count())->toBe(1);
});
