<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Answer;
use App\Models\Polls\Poll;
use App\Models\Question;
use App\Models\QuestionType;
use App\Models\User;
use App\Services\PlausibleService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Flowframe\Trend\Trend;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Number;
use Throwable;

class StatsOverview extends BaseWidget
{
    // Die Zahlen sind ohnehin gecacht, der Standard von 5 Sekunden erzeugt nur Last.
    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $aCounts = Cache::remember('dashboard_counts', now()->addHour(), fn (): array => [
            'polls' => Poll::where('approved', true)->count(),
            'users' => User::count(),
            'answers' => Answer::count(),
            'questions' => Question::count(),
            'types' => QuestionType::active()->get()->map(fn (QuestionType $type): array => [
                'title' => $type->title,
                'count' => Answer::where('answerable_type', $type->answerType()->getMorphClass())->count(),
            ])->all(),
            'trends' => [
                'polls' => $this->monthlyTrend(Poll::where('approved', true)),
                'users' => $this->monthlyTrend(User::query()),
                'answers' => $this->monthlyTrend(Answer::query()),
            ],
        ]);

        return [
            Stat::make('Umfragen', $this->format($aCounts['polls']))->chart($aCounts['trends']['polls'])->chartColor('primary'),
            Stat::make('Benutzer', $this->format($aCounts['users']))->chart($aCounts['trends']['users'])->chartColor('primary'),
            Stat::make('Antworten', $this->format($aCounts['answers']))->chart($aCounts['trends']['answers'])->chartColor('primary'),
            Stat::make('Fragen', $this->format($aCounts['questions'])),
            ...$this->getVisitorStats(),
            ...array_map(fn (array $aType): Stat => Stat::make('Antworten '.$aType['title'], $this->format($aType['count'])), $aCounts['types']),
            Stat::make('Noch eine Idee?', 'Schreib mir!')->url('https://pr0gramm.com/inbox/messages/PimmelmannJones')->openUrlInNewTab(),
        ];
    }

    /**
     * Ist Plausible nicht erreichbar, fehlen die Besucherzahlen einfach. Der Fehlschlag wird mitgecacht, damit nicht
     * jeder Dashboard-Aufruf auf den Timeout wartet.
     *
     * @return array<int, Stat>
     */
    private function getVisitorStats(): array
    {
        $aVisitors = Cache::remember('dashboard_visitors', now()->addMinute(), function (): array {
            try {
                $plausible = app(PlausibleService::class);
                $aAggregates = $plausible->aggregates(period: 'day', metrics: ['visitors']);

                return [
                    'Aktuelle Besucher' => $plausible->realtime(),
                    'Heutige Besucher' => (int) ($aAggregates['visitors']['value'] ?? 0),
                ];
            } catch (Throwable $exception) {
                Log::warning('Plausible nicht erreichbar.', ['message' => $exception->getMessage()]);

                return [];
            }
        });

        return collect($aVisitors)
            ->map(fn (int $count, string $label): Stat => Stat::make($label, $this->format($count)))
            ->values()
            ->all();
    }

    /**
     * @return array<int, int>
     */
    private function monthlyTrend(Builder $query): array
    {
        return Trend::query($query)
            ->between(start: now()->subMonths(11)->startOfMonth(), end: now()->endOfMonth())
            ->perMonth()
            ->count()
            ->pluck('aggregate')
            ->map(fn (mixed $count): int => (int) $count)
            ->all();
    }

    private function format(int $number): string
    {
        return (string) Number::format(number: $number, precision: 0, locale: 'de');
    }
}
