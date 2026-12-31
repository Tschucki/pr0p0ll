<?php

declare(strict_types=1);

use App\Models\AnswerTypes\BoolAnswer;
use App\Models\AnswerTypes\ColorAnswer;
use App\Models\AnswerTypes\DateAnswer;
use App\Models\AnswerTypes\DateTimeAnswer;
use App\Models\AnswerTypes\MultipleChoiceAnswer;
use App\Models\AnswerTypes\NumberAnswer;
use App\Models\AnswerTypes\SingleOptionAnswer;
use App\Models\AnswerTypes\TextAnswer;
use App\Models\AnswerTypes\TimeAnswer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Entfernt aus dem Altbestand alles, worüber sich Antworten einem Account zuordnen lassen: gemeinsames Profil mit
// Freitexten, volles Geburtsdatum, genaue Zeitstempel und die gemeinsame Reihenfolge der IDs. Gemischt wird nur die
// Account-Seite (Teilnahmen und Freitexte), das genügt und spart das Umnummerieren aller Antworten.
//
// Der alte Stand liegt danach vollständig in den Tabellen anonymity_backup_*. Sie enthalten die alten Verknüpfungen
// weiterhin und müssen gelöscht werden, sobald die Ergebnisse geprüft sind.
return new class extends Migration
{
    // Gleicher Wertebereich wie App\Models\Concerns\HasRandomId. RAND() allein liefert nur rund 30 Bit.
    private const string RANDOM_ID = '(1 + FLOOR(RAND() * 8388607)) * 1073741824 + FLOOR(RAND() * 1073741824)';

    // Profile ab dieser ID stammen schon vom neuen Code (Teilnahmen während des Deployments) und sind bereits getrennt.
    private const int FIRST_RANDOM_ID = 1073741824;

    private const string BACKUP_PREFIX = 'anonymity_backup_';

    private const array ANSWER_TYPES = [
        BoolAnswer::class,
        ColorAnswer::class,
        DateAnswer::class,
        DateTimeAnswer::class,
        MultipleChoiceAnswer::class,
        NumberAnswer::class,
        SingleOptionAnswer::class,
        TextAnswer::class,
        TimeAnswer::class,
    ];

    public function up(): void
    {
        if (DB::table('anonymous_users')->doesntExist()) {
            return;
        }

        // CREATE TABLE committet implizit, muss also vor der Transaktion passieren.
        foreach ($this->backedUpTables() as $table) {
            DB::statement('CREATE TABLE IF NOT EXISTS '.self::BACKUP_PREFIX."{$table} LIKE {$table}");
        }

        // Backup und Umbau werden gemeinsam committet. Ein gefülltes Backup heißt also, dass der Umbau schon durch ist.
        if (DB::table(self::BACKUP_PREFIX.'anonymous_users')->exists()) {
            return;
        }

        DB::transaction(function (): void {
            $this->backUp();
            $aBefore = $this->fingerprint();

            $this->linkProfilesToPolls();
            $this->reduceBirthdaysToAge();
            $this->separateTextAnswers();
            $this->shuffleAccountSide();
            $this->reduceTimestamps();

            if ($this->fingerprint() !== $aBefore) {
                throw new RuntimeException('Die Antworten haben sich beim Entkoppeln verändert, die Migration wurde zurückgerollt.');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable(self::BACKUP_PREFIX.'anonymous_users')) {
            return;
        }

        if ($this->participationsChangedSinceBackup()) {
            throw new RuntimeException('Seit dem Backup haben sich Teilnahmen geändert, sie gingen beim Zurückrollen verloren. Der alte Stand liegt in den Tabellen '.self::BACKUP_PREFIX.'*.');
        }

        Schema::withoutForeignKeyConstraints(fn () => DB::transaction(function (): void {
            foreach (array_diff($this->backedUpTables(), ['polls']) as $table) {
                DB::table($table)->delete();
                DB::statement("INSERT INTO {$table} SELECT * FROM ".self::BACKUP_PREFIX.$table);
            }

            DB::statement('UPDATE polls JOIN '.self::BACKUP_PREFIX.'polls AS backup ON backup.id = polls.id
                SET polls.result_post_config = backup.result_post_config');
        }));

        foreach ($this->backedUpTables() as $table) {
            Schema::drop(self::BACKUP_PREFIX.$table);
        }
    }

    /**
     * Teilnahmen zuerst: In dieser Reihenfolge schreibt auch PollParticipationService, das vermeidet Deadlocks.
     *
     * @return array<int, string>
     */
    private function backedUpTables(): array
    {
        return [
            'participants_2_polls',
            'anonymous_users',
            ...array_map(fn (string $type): string => (new $type)->getTable(), self::ANSWER_TYPES),
            'answers',
            'polls',
        ];
    }

    // INSERT ... SELECT sperrt die Quelltabellen bis zum Commit, während des Umbaus kommt also nichts Neues dazu.
    private function backUp(): void
    {
        foreach ($this->backedUpTables() as $table) {
            DB::statement('INSERT INTO '.self::BACKUP_PREFIX."{$table} SELECT * FROM {$table}");
        }
    }

    private function participationsChangedSinceBackup(): bool
    {
        $backup = self::BACKUP_PREFIX.'participants_2_polls';
        $unchanged = DB::table('participants_2_polls')
            ->join($backup, fn (JoinClause $join): JoinClause => $join
                ->on($backup.'.participant_id', '=', 'participants_2_polls.participant_id')
                ->on($backup.'.poll_id', '=', 'participants_2_polls.poll_id'))
            ->count();

        return $unchanged !== DB::table($backup)->count()
            || $unchanged !== DB::table('participants_2_polls')->count()
            || DB::table('answers')->count() !== DB::table(self::BACKUP_PREFIX.'answers')->count();
    }

    private function linkProfilesToPolls(): void
    {
        DB::statement('UPDATE anonymous_users
            JOIN (SELECT anonymous_user_id, MIN(poll_id) AS poll_id FROM answers WHERE anonymous_user_id < '.self::FIRST_RANDOM_ID.' GROUP BY anonymous_user_id) AS participations
                ON participations.anonymous_user_id = anonymous_users.id
            SET anonymous_users.poll_id = participations.poll_id');
    }

    // Das Alter bei der Teilnahme bleibt gleich, Tag und Monat der Geburt gehen verloren.
    private function reduceBirthdaysToAge(): void
    {
        DB::statement("UPDATE anonymous_users
            SET birthday = DATE_SUB(DATE_FORMAT(COALESCE(created_at, NOW()), '%Y-%m-01'), INTERVAL TIMESTAMPDIFF(YEAR, birthday, COALESCE(created_at, NOW())) YEAR)
            WHERE birthday IS NOT NULL");
    }

    private function separateTextAnswers(): void
    {
        $this->withIdMap('SELECT DISTINCT anonymous_user_id AS id FROM answers WHERE anonymous_user_id < '.self::FIRST_RANDOM_ID.' AND answerable_type = ?', [TextAnswer::class], function (): void {
            DB::statement('INSERT INTO anonymous_users (id, birthday, nationality, gender, region)
                SELECT id_map.new_id, birthday, nationality, gender, region FROM anonymous_users JOIN id_map ON id_map.old_id = anonymous_users.id');

            DB::update('UPDATE answers JOIN id_map ON id_map.old_id = answers.anonymous_user_id
                SET answers.anonymous_user_id = id_map.new_id WHERE answers.answerable_type = ?', [TextAnswer::class]);
        });
    }

    private function shuffleAccountSide(): void
    {
        DB::statement('UPDATE participants_2_polls SET id = '.self::RANDOM_ID.", created_at = DATE_FORMAT(created_at, '%Y-%m-01'), updated_at = DATE_FORMAT(updated_at, '%Y-%m-01')");

        $this->withIdMap('SELECT id FROM answers WHERE answerable_type = ?', [TextAnswer::class], function (): void {
            $this->updateResultPostConfigs();
            DB::statement('UPDATE answers JOIN id_map ON id_map.old_id = answers.id SET answers.id = id_map.new_id');
        });

        $this->withIdMap('SELECT id FROM text_answers', [], function (): void {
            DB::update('UPDATE answers JOIN id_map ON id_map.old_id = answers.answerable_id
                SET answers.answerable_id = id_map.new_id WHERE answers.answerable_type = ?', [TextAnswer::class]);
            DB::statement('UPDATE text_answers JOIN id_map ON id_map.old_id = text_answers.id SET text_answers.id = id_map.new_id');
        });
    }

    // Die Auswahl der Freitexte für den pr0gramm-Post verweist auf deren IDs.
    private function updateResultPostConfigs(): void
    {
        foreach (DB::table('polls')->whereNotNull('result_post_config')->pluck('result_post_config', 'id') as $pollId => $config) {
            $aConfig = json_decode((string) $config, true);

            foreach ($aConfig['questions'] ?? [] as $questionId => $aQuestion) {
                if (empty($aQuestion['answers'])) {
                    continue;
                }

                $aNewIds = DB::table('id_map')->whereIn('old_id', array_keys($aQuestion['answers']))->pluck('new_id', 'old_id');
                $aConfig['questions'][$questionId]['answers'] = collect($aQuestion['answers'])
                    ->mapWithKeys(fn (mixed $isSelected, int $answerId): array => [$aNewIds[$answerId] ?? $answerId => $isSelected])
                    ->all();
            }

            DB::table('polls')->where('id', $pollId)->update(['result_post_config' => json_encode($aConfig)]);
        }
    }

    // Der Monat genügt für die Statistik.
    private function reduceTimestamps(): void
    {
        DB::statement("UPDATE answers SET created_at = DATE_FORMAT(created_at, '%Y-%m-01'), updated_at = DATE_FORMAT(updated_at, '%Y-%m-01')");

        foreach (['anonymous_users', ...array_map(fn (string $type): string => (new $type)->getTable(), self::ANSWER_TYPES)] as $table) {
            DB::table($table)->update(['created_at' => null, 'updated_at' => null]);
        }
    }

    // Temporäre Tabellen lösen in MySQL keinen impliziten Commit aus, die Transaktion bleibt also intakt.
    private function withIdMap(string $select, array $aBindings, Closure $callback): void
    {
        DB::statement('CREATE TEMPORARY TABLE id_map (old_id BIGINT UNSIGNED PRIMARY KEY, new_id BIGINT UNSIGNED NOT NULL UNIQUE)');

        try {
            DB::insert('INSERT INTO id_map (old_id, new_id) SELECT source.id, '.self::RANDOM_ID." FROM ({$select}) AS source", $aBindings);
            $callback();
        } finally {
            DB::statement('DROP TEMPORARY TABLE id_map');
        }
    }

    // Reihenfolge-unabhängige Prüfsumme je Antworttyp, muss vor und nach dem Umbau identisch sein.
    private function fingerprint(): array
    {
        $aFingerprint = [];
        foreach (self::ANSWER_TYPES as $type) {
            $table = (new $type)->getTable();
            $aFingerprint[$type] = (array) DB::table('answers')
                ->leftJoin($table, $table.'.id', '=', 'answers.answerable_id')
                ->leftJoin('anonymous_users', 'anonymous_users.id', '=', 'answers.anonymous_user_id')
                ->where('answers.answerable_type', $type)
                ->selectRaw("COUNT(*) AS total, SUM(CRC32(CONCAT_WS('|', answers.question_id, IFNULL(answers.user_id, '-'), IFNULL({$table}.answer_value, '-'), IFNULL(gender, '-'), IFNULL(nationality, '-'), IFNULL(region, '-')))) AS checksum")
                ->first();
        }

        return $aFingerprint;
    }
};
