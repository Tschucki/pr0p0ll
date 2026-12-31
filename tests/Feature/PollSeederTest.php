<?php

declare(strict_types=1);

use App\Models\Polls\Poll;
use App\Models\User;
use Database\Seeders\PollSeeder;
use Database\Seeders\QuestionTypeSeeder;

// Regression: Zog der Seeder denselben Benutzer für zwei Fragen einer Umfrage, brach er am Unique-Key der Teilnahmen ab.
it('legt Umfragen auch mit nur einem Benutzer an', function (): void {
    User::factory()->create(['id' => 1]);

    $this->seed([QuestionTypeSeeder::class, PollSeeder::class]);

    expect(Poll::count())->toBeGreaterThan(0)
        ->and(Poll::has('participants', '>', 1)->exists())->toBeFalse();
});
