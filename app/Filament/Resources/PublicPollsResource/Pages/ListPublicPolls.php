<?php

declare(strict_types=1);

namespace App\Filament\Resources\PublicPollsResource\Pages;

use App\Filament\Resources\PublicPollsResource;
use App\Models\Polls\PublicPoll;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Number;

class ListPublicPolls extends ListRecords
{
    protected static string $resource = PublicPollsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('create_own_poll')->label('Eigene Umfrage erstellen')->url(route('filament.pr0p0ll.resources.my-polls.create')),
        ];
    }

    public function getTabs(): array
    {
        return [
            'offene-umfragen' => Tab::make('Offen')->modifyQueryUsing(function (Builder $query) {
                $query->whereDoesntHave('participants', function (Builder $query) {
                    $query->where('participant_id', auth()->id());
                })->where('closes_at', '>', now())->orderBy('closes_at');
            })->badge(fn (): string => (string) Number::abbreviate(PublicPollsResource::getOpenPollsForUser()->count())),

            'teilgenommen' => Tab::make('Teilgenommen')->modifyQueryUsing(function (Builder $query) {
                $query->whereHas('participants', function (Builder $query) {
                    $query->where('participant_id', auth()->id());
                })->orderBy('closes_at', 'desc');
            })->badge(fn () => PublicPoll::whereHas('participants', static function (Builder $query) {
                $query->where('participant_id', auth()->id());
            })->count()),

            'alle' => Tab::make('Alle')->modifyQueryUsing(function (Builder $query) {
                $query->orderBy('published_at', 'desc');
            })->badge(fn () => Number::abbreviate(PublicPoll::count())),
        ];
    }
}
