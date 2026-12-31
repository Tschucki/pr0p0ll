<x-filament-panels::page>
    {{-- Das Panel-CSS enthält keine Tailwind-Utilities, daher der Abstand direkt am Element. --}}
    <form wire:submit="save" style="display: grid; row-gap: 1.5rem">
        {{ $this->form }}

        <x-filament::actions :actions="$this->getFormActions()" />
    </form>
</x-filament-panels::page>
