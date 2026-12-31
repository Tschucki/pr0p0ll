<?php

declare(strict_types=1);

namespace App\Services;

use App\Filament\Resources\PublicPollsResource;
use App\Models\Answer;
use App\Models\Polls\PublicPoll;
use App\Support\ResultPostConfig;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Number;

// Daten für die öffentliche Startseite. Alles hier ist ohne Login sichtbar, deshalb nie Ersteller oder Freitexte ausgeben.
class LandingPageService
{
    private const int OPEN_POLL_LIMIT = 6;

    private const int OPTION_LIMIT = 4;

    /**
     * @return array<int, array{id: int, title: string, category: string, questionCount: string, participantCount: string, endsIn: string, hasTargetGroup: bool, url: string}>
     */
    public function getOpenPolls(): array
    {
        return $this->publishedPolls()
            ->where('closes_at', '>', now())
            ->with('category')
            ->withCount(['questions', 'participants'])
            ->orderBy('closes_at')
            ->limit(self::OPEN_POLL_LIMIT)
            ->get()
            ->map(fn (PublicPoll $poll): array => [
                'id' => $poll->getKey(),
                'title' => $poll->title,
                'category' => $poll->category?->title ?? 'Allgemein',
                'questionCount' => $poll->questions_count === 1 ? '1 Frage' : $this->format($poll->questions_count).' Fragen',
                'participantCount' => $this->format($poll->participants_count).' Teilnehmer',
                'endsIn' => 'endet '.$poll->closes_at->diffForHumans(),
                'hasTargetGroup' => TargetGroupService::describe($poll->target_group ?? []) !== [],
                'url' => PublicPollsResource::getUrl('teilnehmen', ['record' => $poll->getKey()], panel: 'pr0p0ll'),
            ])
            ->all();
    }

    /**
     * Eine Frage aus der zuletzt auf pr0gramm veröffentlichten Auswertung.
     *
     * @return array{poll: string, question: string, options: array<int, array{label: string, percentage: float, formatted: string}>, participants: string, url: string}|null
     */
    public function getLatestResult(): ?array
    {
        $poll = $this->publishedPolls()
            ->whereNotNull('original_content_link')
            ->where('closes_at', '<=', now())
            ->latest('closes_at')
            ->first();

        if ($poll === null) {
            return null;
        }

        // Als Array gekapselt, damit auch "keine passende Frage" gecacht wird.
        return Cache::remember(
            'landing_result:'.$poll->getKey(),
            now()->addHours(6),
            fn (): array => ['result' => $this->buildResult($poll)],
        )['result'];
    }

    public function getAnswerCount(): string
    {
        return $this->format(Cache::remember('landing_answer_count', now()->addHour(), fn (): int => Answer::count()));
    }

    private function buildResult(PublicPoll $poll): ?array
    {
        $config = ResultPostConfig::fromArray($poll->result_post_config, $poll);
        $aResults = (new PollResultService($poll))->getQuestionResults();

        foreach ($poll->questions as $question) {
            $aResult = $aResults[$question->getKey()];
            $aQuestionConfig = $config->questionConfig($question->getKey());

            // Im Post ausgeblendete Fragen bleiben auch hier ausgeblendet.
            if (! $aQuestionConfig['display'] || ! in_array($aResult['type'], ['options', 'bool'], true) || $aResult['totalAnswers'] === 0) {
                continue;
            }

            return [
                'poll' => $poll->title,
                'question' => $aQuestionConfig['title'] !== '' ? $aQuestionConfig['title'] : $question->title,
                'options' => collect($aResult['options'])
                    ->sortByDesc('percentage')
                    ->take(self::OPTION_LIMIT)
                    ->map(fn (array $aOption): array => [
                        'label' => $aOption['label'],
                        'percentage' => (float) $aOption['percentage'],
                        'formatted' => Number::format($aOption['percentage'], precision: 0, locale: 'de').' %',
                    ])
                    ->values()
                    ->all(),
                'participants' => $this->format($poll->participants()->count()),
                'url' => $poll->original_content_link,
            ];
        }

        return null;
    }

    private function publishedPolls(): Builder
    {
        return PublicPoll::query()->where('approved', true)->where('in_review', false);
    }

    private function format(int $number): string
    {
        return (string) Number::format(number: $number, precision: 0, locale: 'de');
    }
}
