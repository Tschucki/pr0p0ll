<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Abstracts\Poll;
use App\Models\Question;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

// Übersetzt den State des Fragen-Builders in Question-Models. Wird beim Erstellen und Bearbeiten genutzt.
class PollQuestionSyncService
{
    /**
     * @param  array<int|string, array{id?: int|string|null, type?: string, data: array<string, mixed>}>  $aBuilderItems
     *
     * @throws ValidationException
     */
    public function sync(Poll $poll, array $aBuilderItems): void
    {
        $aQuestions = $this->validate($aBuilderItems);

        DB::transaction(function () use ($poll, $aQuestions): void {
            // IDs kommen aus dem Client-State und dürfen nur Fragen dieser Umfrage treffen.
            $aExistingQuestions = $poll->questions()->get()->keyBy(fn (Question $question): int => $question->getKey());
            $aKeptIds = [];

            foreach ($aQuestions as $aQuestion) {
                // pull() statt get(): Eine doppelt vorkommende ID darf keine zweite Frage überschreiben.
                $question = $aExistingQuestions->pull((int) ($aQuestion['id'] ?? 0)) ?? $poll->questions()->make();
                unset($aQuestion['id']);

                $question->fill($aQuestion)->save();
                $aKeptIds[] = $question->getKey();
            }

            $poll->questions()->whereNotIn('id', $aKeptIds)->delete();
        });

        $poll->unsetRelation('questions');
    }

    /**
     * @throws ValidationException
     */
    public function validate(array $aBuilderItems): array
    {
        return Validator::make($this->mapBuilderItems($aBuilderItems), [
            '*.id' => 'nullable|integer',
            '*.title' => 'required|string|max:255',
            '*.description' => 'nullable|string',
            '*.question_type_id' => 'required|exists:question_types,id',
            '*.position' => 'required|integer',
            '*.options' => 'array|present',
            '*.options.*.title' => 'required|string|max:255',
            '*.options.*.helperText' => 'nullable|string|max:255',
        ])->validated();
    }

    private function mapBuilderItems(array $aBuilderItems): array
    {
        return collect($aBuilderItems)->values()->map(fn (array $aItem, int $index): array => [
            'id' => $aItem['data']['id'] ?? null,
            'title' => $aItem['data']['title'] ?? null,
            'description' => $aItem['data']['description'] ?? null,
            'question_type_id' => $aItem['data']['question_type_id'] ?? $aItem['type'] ?? null,
            'position' => $index + 1,
            'options' => collect($aItem['data']['options'] ?? [])
                ->filter(fn (array $aOption): bool => filled($aOption['title'] ?? null))
                ->map(fn (array $aOption): array => [
                    'title' => $aOption['title'],
                    'helperText' => $aOption['helperText'] ?? null,
                ])
                ->values()
                ->all(),
        ])->all();
    }
}
