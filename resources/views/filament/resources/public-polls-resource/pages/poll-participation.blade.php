<x-filament-panels::page>
    @if($description = $this->getDescription())
        <x-filament::section>
            <div class="fi-prose">
                {{ $description }}
            </div>
        </x-filament::section>
    @endif

    {{-- Das Panel-CSS enthält keine Tailwind-Utilities, daher der Abstand direkt am Element. --}}
    <form wire:submit="participate" style="display: grid; row-gap: 1.5rem">
        {{ $this->form }}

        <x-filament::actions :actions="$this->getFormActions()" />
    </form>
</x-filament-panels::page>
