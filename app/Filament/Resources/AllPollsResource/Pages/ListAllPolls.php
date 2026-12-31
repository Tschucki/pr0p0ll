<?php

declare(strict_types=1);

namespace App\Filament\Resources\AllPollsResource\Pages;

use App\Filament\Resources\AllPollsResource;
use App\Models\Polls\Poll;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListAllPolls extends ListRecords
{
    protected static string $resource = AllPollsResource::class;

    protected function getHeaderActions(): array
    {
        return [

        ];
    }

    public function getTabs(): array
    {
        return [
            'in-pruefung' => Tab::make('In Prüfung')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('in_review', true))
                ->badge(fn (): int => Poll::where('in_review', true)->count()),
            'laufend' => Tab::make('Laufend')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('approved', true)->where('closes_at', '>', now())),
            'beendet' => Tab::make('Beendet')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('approved', true)->where('closes_at', '<=', now())),
            'alle' => Tab::make('Alle'),
        ];
    }

    // Ohne offene Prüfungen wäre der erste Tab leer.
    public function getDefaultActiveTab(): string|int|null
    {
        return Poll::where('in_review', true)->exists() ? 'in-pruefung' : 'alle';
    }
}
