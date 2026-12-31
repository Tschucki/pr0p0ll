<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Filament\Resources\MyPollResource;
use App\Filament\Resources\PublicPollsResource;
use App\Models\Polls\PublicPoll;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class OpenPollsWidget extends TableWidget
{
    private const int LIMIT = 5;

    protected static ?int $sort = -1;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Offene Umfragen für dich')
            ->query(fn () => PublicPoll::query()
                ->whereKey(PublicPollsResource::getOpenPollsForUser()->take(self::LIMIT)->modelKeys())
                ->withCount(['questions', 'participants'])
                ->with('category')
                ->orderBy('closes_at'))
            ->columns([
                TextColumn::make('title')
                    ->label('Titel')
                    ->wrap()
                    ->description(fn (PublicPoll $record): string => ($record->category?->title ?? 'Allgemein').' · '.$record->questions_count.' '.($record->questions_count === 1 ? 'Frage' : 'Fragen')),
                TextColumn::make('participants_count')
                    ->label('Teilnehmer')
                    ->icon('heroicon-o-users')
                    ->visibleFrom('md'),
                TextColumn::make('closes_at')
                    ->label('Endet')
                    ->icon('heroicon-o-clock')
                    ->since()
                    ->visibleFrom('md'),
            ])
            ->recordUrl(fn (PublicPoll $record): string => PublicPollsResource::getUrl('teilnehmen', ['record' => $record->getKey()]))
            ->recordActions([
                Action::make('participate')
                    ->label('Teilnehmen')
                    ->button()
                    ->url(fn (PublicPoll $record): string => PublicPollsResource::getUrl('teilnehmen', ['record' => $record->getKey()])),
            ])
            ->headerActions([
                Action::make('all')
                    ->label('Alle ansehen')
                    ->link()
                    ->url(PublicPollsResource::getUrl())
                    ->visible(fn (): bool => PublicPollsResource::getOpenPollsForUser()->count() > self::LIMIT),
            ])
            ->emptyStateHeading('Du bist auf dem neuesten Stand')
            ->emptyStateDescription('Gerade gibt es keine offenen Umfragen für dich. Wie wäre es mit einer eigenen?')
            ->emptyStateIcon('heroicon-o-check-badge')
            ->emptyStateActions([
                Action::make('create')->label('Umfrage erstellen')->url(MyPollResource::getUrl('create')),
            ])
            ->paginated(false);
    }
}
