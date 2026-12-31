<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Polls\MyPoll;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

// Kopiert Inhalt, Zielgruppe und Fragen in einen neuen Entwurf. Status, Teilnehmer und Antworten bleiben außen vor.
class PollDuplicationService
{
    public function __construct(private readonly PollQuestionSyncService $questionSync) {}

    public function duplicate(MyPoll $poll, User $owner): MyPoll
    {
        return DB::transaction(function () use ($poll, $owner): MyPoll {
            $copy = MyPoll::create([
                ...$poll->only(['description', 'category_id', 'closes_after', 'not_anonymous', 'target_group']),
                'title' => Str::limit($poll->title, 240, '').' (Kopie)',
                'user_id' => $owner->getKey(),
            ]);

            $this->questionSync->sync($copy, $poll->getBuilderData());

            return $copy;
        });
    }
}
