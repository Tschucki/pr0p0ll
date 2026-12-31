<x-filament-widgets::widget>
    <x-filament::section
            icon="heroicon-o-identification"
            heading="Vervollständige deine Daten"
            description="Dir fehlen noch demografische Angaben. Ohne sie kannst du an Umfragen mit passender Zielgruppe nicht teilnehmen."
    >
        <x-slot name="afterHeader">
            <x-filament::button
                    color="gray"
                    :href="route('filament.pr0p0ll.pages.benutzer-einstellungen')"
                    tag="a"
            >
                Meine Daten
            </x-filament::button>
        </x-slot>
    </x-filament::section>
</x-filament-widgets::widget>
