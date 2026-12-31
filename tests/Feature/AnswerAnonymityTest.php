<?php

declare(strict_types=1);

use App\Filament\Exports\AnswerExporter;
use App\Models\AnonymousUser;
use App\Models\Answer;
use App\Models\AnswerTypes\TextAnswer;
use App\Models\Polls\MyPoll;
use App\Models\Polls\PublicPoll;
use App\Models\Question;
use App\Models\User;
use App\Services\PollDemographicsService;
use App\Services\PollParticipationService;
use App\Services\PollResultService;
use App\Support\ResultPostConfig;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Altbestand: ein gemeinsames Profil je Teilnahme, volles Geburtsdatum, sekundengenaue Zeitstempel, fortlaufende IDs.
function insertLegacyAnswers(MyPoll $poll, User $user, array $aQuestions): void
{
    // Die Migration legt Backup-Tabellen an, was jede Transaktion committet. Deshalb läuft der Test ohne die übliche
    // Transaktion und die Datenbank wird für den nächsten Test neu aufgebaut.
    RefreshDatabaseState::$migrated = false;
    DB::commit();

    $aTextIds = [];
    foreach ([['Foo', 'A', true], ['foo', 'B', false], [null, 'B', null], ['Nur Text', null, null]] as $index => [$text, $radio, $toggle]) {
        $aStamps = ['created_at' => '2025-03-1'.$index.' 08:15:42', 'updated_at' => '2025-03-1'.$index.' 08:15:42'];
        DB::table('anonymous_users')->insert(['id' => $index + 1, 'birthday' => '1990-06-20', 'nationality' => 'germany', 'gender' => $index === 0 ? 'M' : 'F', 'region' => 'bavaria', ...$aStamps]);

        foreach (['text' => $text, 'radio' => $radio, 'toggle' => $toggle] as $name => $value) {
            if ($value === null) {
                continue;
            }
            $type = $aQuestions[$name]->answerType();
            DB::table($type->getTable())->insert(['id' => $index + 1, 'answer_value' => $value, ...$aStamps]);
            $id = count($aTextIds) * 10 + ['text' => 1, 'radio' => 2, 'toggle' => 3][$name] + $index * 100;
            DB::table('answers')->insert([
                'id' => $id, 'poll_id' => $poll->getKey(), 'question_id' => $aQuestions[$name]->getKey(),
                'user_id' => $name === 'text' ? $user->getKey() : null, 'anonymous_user_id' => $index + 1,
                'answerable_type' => $type::class, 'answerable_id' => $index + 1, ...$aStamps,
            ]);
            if ($name === 'text') {
                $aTextIds[] = $id;
            }
        }
    }
    // Für den Post ist nur "foo" abgewählt.
    $poll->update(['result_post_config' => ['questions' => [$aQuestions['text']->getKey() => ['answers' => [$aTextIds[0] => true, $aTextIds[1] => false, $aTextIds[2] => true]]]]]);
    $poll->participants()->attach($user->getKey(), ['rating' => 5, 'created_at' => '2025-03-10 08:15:42']);
}

function anonymityMigration(): Migration
{
    return require database_path('migrations/2026_12_31_150100_decouple_answers_from_accounts.php');
}

function dumpAnswerTables(string $prefix = ''): array
{
    return collect(['participants_2_polls', 'anonymous_users', 'text_answers', 'single_option_answers', 'bool_answers', 'answers', 'polls'])
        ->mapWithKeys(fn (string $table): array => [$table => DB::table($prefix.$table)->orderBy('id')->get()->map(fn (object $row): array => (array) $row)->all()])
        ->all();
}

beforeEach(function (): void {
    $this->travelTo('2026-06-17 14:35:12');
    $this->user = User::factory()->create(['birthday' => '1990-06-20', 'gender' => 'F', 'nationality' => 'germany', 'region' => 'bavaria']);
    $this->poll = makeOpenPoll();
    $this->text = addQuestion($this->poll, 'text');
    $this->radio = addQuestion($this->poll, 'radio', [['title' => 'A'], ['title' => 'B']]);
    $this->toggle = addQuestion($this->poll, 'toggle');

    $this->participate = fn (array $aAnswers) => app(PollParticipationService::class)
        ->participate(PublicPoll::findOrFail($this->poll->getKey()), $this->user, $aAnswers);
});

it('trennt Freitexte von den übrigen Antworten derselben Teilnahme', function (): void {
    ($this->participate)([$this->text->getKey() => 'Mein Text', $this->radio->getKey() => 'A', $this->toggle->getKey() => true]);

    $text = $this->text->answers()->sole();
    $radio = $this->radio->answers()->sole();
    $toggle = $this->toggle->answers()->sole();

    expect($text->user_id)->toBe($this->user->getKey())
        ->and($radio->user_id)->toBeNull()
        ->and($toggle->user_id)->toBeNull()
        ->and($toggle->anonymous_user_id)->toBe($radio->anonymous_user_id)
        ->and($text->anonymous_user_id)->not->toBe($radio->anonymous_user_id)
        ->and($text->anonymousUser->poll_id)->toBeNull()
        ->and($radio->anonymousUser->poll_id)->toBe($this->poll->getKey());
});

it('speichert anonyme Antworten ohne Geburtsdatum, genauen Zeitpunkt und fortlaufende IDs', function (): void {
    ($this->participate)([$this->radio->getKey() => 'A']);

    $answer = $this->radio->answers()->sole();
    $profile = $answer->anonymousUser;

    expect($profile->birthday->toDateString())->toBe('1991-06-01')
        ->and($profile->age)->toBe($this->user->birthday->age)
        ->and(DB::table('anonymous_users')->value('created_at'))->toBeNull()
        ->and(DB::table('single_option_answers')->value('created_at'))->toBeNull()
        ->and($answer->created_at->toDateTimeString())->toBe('2026-06-01 00:00:00')
        ->and(min($answer->getKey(), $answer->answerable_id, $profile->getKey()))->toBeGreaterThanOrEqual(2 ** 30);
});

it('zählt jeden Teilnehmer in der Demografie genau einmal', function (array $aAnswers): void {
    ($this->participate)(collect($aAnswers)->mapWithKeys(fn (mixed $value, string $question): array => [$this->{$question}->getKey() => $value])->all());

    expect((new PollDemographicsService($this->poll))->get()['total'])->toBe(1);
})->with([
    'mit Freitext' => [['text' => 'Mein Text', 'radio' => 'A']],
    'nur Freitext' => [['text' => 'Mein Text']],
    'ohne Freitext' => [['radio' => 'A']],
]);

it('exportiert Freitexte ohne Teilnehmerdaten', function (): void {
    ($this->participate)([$this->text->getKey() => 'Mein Text', $this->radio->getKey() => 'A']);

    $aColumns = collect(AnswerExporter::getColumns())->mapWithKeys(fn ($column): array => [$column->getName() => $column->getLabel()])->all();
    $exporter = new AnswerExporter(new Export, $aColumns, []);
    $export = fn (Question $question): array => array_combine(array_values($aColumns), $exporter($question->answers()->sole()));

    expect($export($this->text))->toMatchArray(['Answer_Value' => 'Mein Text', 'Participator_ID' => null, 'Participator_Age' => null, 'Participator_Region' => null])
        ->and($export($this->radio))->toMatchArray(['Answer_Value' => 'A', 'Participator_Age' => 35, 'Participator_Region' => 'bavaria'])
        ->and($aColumns)->not->toContain('Created_At');
});

it('entkoppelt den Altbestand, ohne Ergebnisse zu verändern', function (): void {
    insertLegacyAnswers($this->poll, $this->user, ['text' => $this->text, 'radio' => $this->radio, 'toggle' => $this->toggle]);

    // Freitext-IDs ändern sich absichtlich, verglichen werden nur die Inhalte.
    $results = fn (array $aFilters = []): array => collect((new PollResultService($this->poll->fresh(), $aFilters))->getQuestionResults())
        ->map(fn (array $aResult): array => [...$aResult, 'textAnswers' => collect($aResult['textAnswers'] ?? [])->pluck('value')->sort()->values()->all()])
        ->all();
    $aBefore = [$results(), $results(['gender' => 'M']), $results(['min_age' => 36])];

    anonymityMigration()->up();

    $config = ResultPostConfig::fromArray($this->poll->fresh()->result_post_config, $this->poll->fresh());
    $textProfiles = Answer::where('answerable_type', TextAnswer::class)->pluck('anonymous_user_id');
    $otherProfiles = Answer::where('answerable_type', '<>', TextAnswer::class)->pluck('anonymous_user_id');

    expect([$results(), $results(['gender' => 'M']), $results(['min_age' => 36])])->toEqual($aBefore)
        ->and((new PollDemographicsService($this->poll))->get()['total'])->toBe(4)
        ->and($textProfiles->intersect($otherProfiles))->toBeEmpty()
        ->and($otherProfiles->countBy()->values()->sort()->values()->all())->toBe([1, 2, 2])
        ->and(Answer::where('answerable_type', TextAnswer::class)->min('id'))->toBeGreaterThanOrEqual(2 ** 30)
        ->and(Answer::where('answerable_type', TextAnswer::class)->min('answerable_id'))->toBeGreaterThanOrEqual(2 ** 30)
        ->and($textProfiles->min())->toBeGreaterThanOrEqual(2 ** 30)
        ->and($this->text->answers()->get()->reject(fn (Answer $answer): bool => $config->wantsAnswer($this->text->getKey(), $answer->getKey()))->map->answerable->pluck('answer_value')->all())->toBe(['foo'])
        ->and(DB::table('participants_2_polls')->value('id'))->toBeGreaterThanOrEqual(2 ** 30)
        ->and(DB::table('participants_2_polls')->value('created_at'))->toBe('2025-03-01 00:00:00')
        ->and($this->poll->getAverageRating())->toBe(5.0)
        ->and(Answer::distinct()->pluck('created_at')->map->toDateTimeString()->all())->toBe(['2025-03-01 00:00:00'])
        ->and(AnonymousUser::distinct()->pluck('birthday')->map->toDateString()->all())->toBe(['1991-03-01'])
        ->and(DB::table('anonymous_users')->whereNotNull('created_at')->exists())->toBeFalse();
});

it('sichert den alten Stand und stellt ihn beim Zurückrollen wieder her', function (): void {
    insertLegacyAnswers($this->poll, $this->user, ['text' => $this->text, 'radio' => $this->radio, 'toggle' => $this->toggle]);
    $aLegacy = dumpAnswerTables();
    $participation = ['participant_id' => User::factory()->create()->getKey(), 'poll_id' => $this->poll->getKey()];

    anonymityMigration()->up();
    $aMigrated = dumpAnswerTables();

    // Ein zweiter Lauf darf das Backup nicht mit den umgebauten Daten überschreiben.
    anonymityMigration()->up();

    expect($aMigrated)->not->toEqual($aLegacy)
        ->and(dumpAnswerTables())->toEqual($aMigrated)
        ->and(dumpAnswerTables('anonymity_backup_'))->toEqual($aLegacy);

    // Neue Teilnahmen dürfen beim Zurückrollen nicht verloren gehen.
    DB::table('participants_2_polls')->insert($participation);
    expect(fn () => anonymityMigration()->down())->toThrow(RuntimeException::class, 'Seit dem Backup')
        ->and(Schema::hasTable('anonymity_backup_answers'))->toBeTrue();
    DB::table('participants_2_polls')->where($participation)->delete();

    anonymityMigration()->down();

    expect(dumpAnswerTables())->toEqual($aLegacy)
        ->and(Schema::hasTable('anonymity_backup_answers'))->toBeFalse();
});

it('legt ohne Altbestand kein Backup an', function (): void {
    anonymityMigration()->up();

    expect(Schema::hasTable('anonymity_backup_answers'))->toBeFalse();
});
