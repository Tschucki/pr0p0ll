<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AnonymousUser;
use App\Models\AnswerTypes\MultipleChoiceAnswer;
use App\Models\AnswerTypes\TextAnswer;
use App\Models\Polls\PublicPoll;
use App\Models\Question;
use App\Models\User;
use Carbon\CarbonInterface;
use DomainException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class PollParticipationService
{
    private const string ALREADY_PARTICIPATED = 'Du hast an dieser Umfrage bereits teilgenommen.';

    // Liefert den Grund, warum der User nicht (mehr) teilnehmen darf. null = Teilnahme möglich.
    public function getBlockedReason(PublicPoll $poll, User $user): ?string
    {
        return match (true) {
            ! $poll->isVisibleForPublic() => 'Die Umfrage ist nicht öffentlich.',
            $poll->hasEnded() => 'Die Umfrage ist beendet.',
            $poll->userParticipated($user) => self::ALREADY_PARTICIPATED,
            ! $poll->userIsWithinTargetGroup($user) => 'Du gehörst nicht zur Zielgruppe dieser Umfrage.',
            default => null,
        };
    }

    /**
     * @param  array<int|string, mixed>  $aAnswers  Antworten, indiziert nach Question-ID
     *
     * @throws DomainException wenn die Teilnahme nicht möglich ist
     */
    public function participate(PublicPoll $poll, User $user, array $aAnswers, ?int $rating = null): void
    {
        $blockedReason = $this->getBlockedReason($poll, $user);
        if ($blockedReason !== null) {
            throw new DomainException($blockedReason);
        }

        $aQuestions = $poll->questions()->with('questionType')->get()->keyBy(fn (Question $question): int => $question->getKey());

        if (collect($aAnswers)->keys()->diff($aQuestions->keys())->isNotEmpty()) {
            throw new DomainException('Du hast mehr beantwortet, als es Fragen gibt...');
        }

        $aGivenAnswers = collect($aAnswers)->filter(fn (mixed $answer): bool => $answer !== null && $answer !== '' && $answer !== []);

        if ($aGivenAnswers->isEmpty()) {
            throw new DomainException('Beantworte bitte mindestens eine Frage.');
        }

        try {
            DB::transaction(function () use ($poll, $user, $aQuestions, $aGivenAnswers, $rating): void {
                // Zuerst die Teilnahme: Der Unique-Key verhindert doppelte Abgaben, bevor Antworten entstehen.
                $poll->participants()->attach($user->getKey(), ['rating' => $rating]);

                $anonymousUser = $user->createAnonymousUser($poll);
                $textAuthor = null;

                foreach ($aGivenAnswers as $questionId => $answer) {
                    $question = $aQuestions->get($questionId);

                    if ($question->answerType() instanceof TextAnswer) {
                        // Freitext bleibt für die Moderation mit dem Account verknüpft (siehe FAQ). Das eigene Profil verhindert,
                        // dass darüber auch die übrigen Antworten zuzuordnen sind.
                        $textAuthor ??= $user->createAnonymousUser();
                        $this->storeAnswer($question, $answer, $textAuthor, now(), $user);

                        continue;
                    }

                    // Der Monat reicht für die Statistik, der genaue Zeitpunkt würde zur Teilnahme des Accounts führen.
                    $this->storeAnswer($question, $answer, $anonymousUser, now()->startOfMonth());
                }
            });
        } catch (UniqueConstraintViolationException) {
            throw new DomainException(self::ALREADY_PARTICIPATED);
        }
    }

    private function storeAnswer(Question $question, mixed $answer, AnonymousUser $anonymousUser, CarbonInterface $answeredAt, ?User $user = null): void
    {
        $answerType = $question->answerType();
        $aValues = $answerType instanceof MultipleChoiceAnswer ? array_unique((array) $answer) : [$answer];

        foreach ($aValues as $value) {
            $createdAnswer = $question->answerType()->create(['answer_value' => $value]);

            $question->answers()->create([
                'answerable_id' => $createdAnswer->getKey(),
                'answerable_type' => $createdAnswer::class,
                'user_id' => $user?->getKey(),
                'poll_id' => $question->poll_id,
                'anonymous_user_id' => $anonymousUser->getKey(),
                'created_at' => $answeredAt,
                'updated_at' => $answeredAt,
            ]);
        }
    }
}
