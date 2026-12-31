<x-filament-panels::page>
    <x-filament::section :heading="'Filter'">
        {{ $this->form }}
    </x-filament::section>

    @if ($aEvaluation = $this->getEvaluation())
        <x-results.evaluation :evaluation="$aEvaluation" />
    @else
        <x-filament::empty-state
            icon="heroicon-o-eye-slash"
            heading="Zu wenige Teilnehmer für diesen Filter"
            :description="'Gefilterte Ergebnisse gibt es erst ab ' . \App\Services\PollResultService::MIN_FILTERED_PARTICIPANTS . ' Teilnehmern, damit niemand erkannt wird. Wähle einen breiteren Filter.'"
        />
    @endif
</x-filament-panels::page>
