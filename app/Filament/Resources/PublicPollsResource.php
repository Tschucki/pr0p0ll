<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Pages\PollResults;
use App\Filament\Pages\Pr0PostCreator;
use App\Filament\Resources\PublicPollsResource\Pages\ListPublicPolls;
use App\Filament\Resources\PublicPollsResource\Pages\PollParticipation;
use App\Models\Polls\PublicPoll;
use App\Services\TargetGroupService;
use Filament\Actions\Action;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\Page;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Number;
use Illuminate\Support\Str;

class PublicPollsResource extends Resource
{
    protected static ?string $model = PublicPoll::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Umfragen';

    protected static ?string $label = 'Öffentliche Umfrage';

    protected static ?string $slug = 'umfragen';

    protected static ?string $pluralLabel = 'Öffentliche Umfragen';

    protected static ?string $icon = 'heroicon-o-clipboard-list';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Stack::make([
                    TextColumn::make('title')
                        ->label('Titel')
                        ->weight(FontWeight::ExtraBold)
                        ->size(TextSize::Large)
                        ->searchable(),
                    TextColumn::make('description')
                        ->label('Beschreibung')
                        ->color('gray')
                        ->limit(180)
                        ->searchable(),

                    Split::make([
                        TextColumn::make('user.name')
                            ->label('Ersteller')
                            ->icon('heroicon-o-user')
                            ->color('gray')
                            ->grow(false)
                            ->state(fn (PublicPoll $record): string => $record->not_anonymous ? $record->user->name : 'Anonym'),
                        TextColumn::make('category.title')
                            ->label('Kategorie')
                            ->icon('heroicon-o-tag')
                            ->color('gray')
                            ->grow(false)
                            ->placeholder('Allgemein')
                            ->searchable(),
                        TextColumn::make('participants_count')
                            ->label('Teilnehmer')
                            ->icon('heroicon-o-users')
                            ->color('gray')
                            ->grow(false)
                            ->counts('participants'),
                        TextColumn::make('closes_at')
                            ->label('Endet')
                            ->icon('heroicon-o-clock')
                            ->color(fn (PublicPoll $record): string => ! $record->hasEnded() && $record->closes_at->lessThan(now()->addDays(2)) ? 'warning' : 'gray')
                            ->state(fn (PublicPoll $record): string => $record->hasEnded()
                                ? 'Geschlossen'
                                : $record->closes_at->diffForHumans()),
                    ]),

                    Split::make([
                        TextColumn::make('within_target_group')
                            ->label('Zielgruppe')
                            ->badge()
                            ->grow(false)
                            ->state(fn (PublicPoll $record): string => $record->userIsWithinTargetGroup(Auth::user()) ? 'In Zielgruppe' : 'Außerhalb Zielgruppe')
                            ->icon(fn (string $state): string => $state === 'In Zielgruppe' ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                            ->color(fn (string $state): string => $state === 'In Zielgruppe' ? 'success' : 'danger'),
                        TextColumn::make('participated')
                            ->label('Teilnahme')
                            ->badge()
                            ->grow(false)
                            ->state(fn (PublicPoll $record): string => $record->has_participated ? 'Teilgenommen' : 'Noch nicht')
                            ->icon(fn (PublicPoll $record): string => $record->has_participated ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                            ->color(fn (PublicPoll $record): string => $record->has_participated ? 'success' : 'gray'),
                    ]),
                ])->space(2),
            ])
            ->groups([
                Group::make('category.title')->label('Kategorie'),
            ])
            ->emptyStateHeading('Keine öffentlichen Umfragen')
            ->emptyStateDescription('Es gibt aktuell keine Umfragen, die deine Kriterien erfüllen.')
            ->emptyStateIcon('heroicon-o-clipboard-document-check')
            ->recordActions([
                Action::make('target_group')
                    ->visible(fn (PublicPoll $record): bool => TargetGroupService::describe($record->target_group ?? []) !== [])
                    ->schema(fn (PublicPoll $record): array => [
                        Grid::make()->schema(
                            collect(TargetGroupService::describe($record->target_group ?? []))
                                ->map(fn (string $value, string $label): TextEntry => TextEntry::make(Str::slug($label))->label($label)->state($value))
                                ->values()
                                ->all()
                        ),
                    ])
                    ->modalSubmitAction(false)
                    ->button()
                    ->label('Zielgruppe')
                    ->modalHeading('Zielgruppe'),
                Action::make('results')->button()->label('Ergebnisse ansehen')->url(fn (PublicPoll $record) => route('filament.pr0p0ll.resources.umfragen.results', ['record' => $record]))->visible(fn (PublicPoll $record) => $record->resultsArePublic() || Auth::user()?->isAdmin()),
                Action::make('participate')
                    ->icon('heroicon-o-plus-circle')
                    ->button()
                    ->label('Teilnehmen')
                    ->url(fn (PublicPoll $record): string => route('filament.pr0p0ll.resources.umfragen.teilnehmen', ['record' => $record]))
                    ->disabled(fn (PublicPoll $record) => $record->has_participated || ! $record->userIsWithinTargetGroup(Auth::user()) || $record->hasEnded()),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Kategorie')
                    ->relationship('category', 'title', fn (Builder $query) => $query->where('enabled', true))
                    ->multiple()
                    ->preload(),
                Filter::make('ends_soon')
                    ->label('Endet in den nächsten 3 Tagen')
                    ->toggle()
                    ->query(fn (Builder $query) => $query->whereBetween('closes_at', [now(), now()->addDays(3)])),
                SelectFilter::make('in_target_group')
                    ->label('Zielgruppe')
                    ->options([
                        true => 'Innerhalb Zielgruppe',
                        false => 'Außerhalb Zielgruppe',
                    ])
                    ->default(fn (Page $livewire) => $livewire->activeTab === 'offene-umfragen' ? '1' : null)
                    ->query(function (Builder $query, $data) {
                        if (blank($data['value'])) {
                            return;
                        }

                        $aPollIds = PublicPoll::query()
                            ->get(['id', 'target_group'])
                            ->filter(fn (PublicPoll $poll): bool => $poll->userIsWithinTargetGroup(Auth::user()) === ($data['value'] === '1'))
                            ->modelKeys();

                        $query->whereIn('id', $aPollIds);
                    }),
            ])
            ->toolbarActions([])
            ->query(
                PublicPoll::query()
                    ->where('visible_to_public', true)
                    ->where('approved', true)
                    ->where('in_review', false)
                    ->with(['user', 'category'])
                    ->withExists(['participants as has_participated' => fn (Builder $query) => $query->where('participant_id', Auth::id())])
            )
            ->paginated([10, 25, 50]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $openPollCount = self::getOpenPollsForUser()->count();

        return $openPollCount === 0 ? null : (string) Number::abbreviate($openPollCount);
    }

    /**
     * Offene Umfragen der eigenen Zielgruppe, an denen noch nicht teilgenommen wurde. Bald endende zuerst.
     *
     * @return Collection<int, PublicPoll>
     */
    public static function getOpenPollsForUser(): Collection
    {
        $userId = Auth::id();

        // Navigation, Tabs und Widgets fragen dieselbe Liste pro Request mehrfach ab.
        return once(fn (): Collection => PublicPoll::query()
            ->whereDoesntHave('participants', fn (Builder $query) => $query->where('participant_id', $userId))
            ->where('visible_to_public', true)
            ->where('approved', true)
            ->where('in_review', false)
            ->where('closes_at', '>', now())
            ->orderBy('closes_at')
            ->get()
            ->filter(fn (PublicPoll $poll): bool => $poll->userIsWithinTargetGroup(Auth::user()))
            ->values());
    }

    public static function canViewResults(PublicPoll $poll): bool
    {
        if (Auth::user()?->isAdmin()) {
            return true;
        }

        if ($poll->resultsArePublic()) {
            return true;
        }

        if (Auth::user()?->getKey() === $poll->user->getKey()) {
            return true;
        }

        return false;
    }

    // Die Post-Konfiguration landet im automatischen pr0gramm-Post und gehört deshalb nur Ersteller und Admins.
    public static function canCreateResultPost(PublicPoll $poll): bool
    {
        $user = Auth::user();

        return $user !== null && ($user->isAdmin() || $user->getKey() === $poll->user_id);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPublicPolls::route('/'),
            'teilnehmen' => PollParticipation::route('/{record}/teilnehmen'),
            'results' => PollResults::route('/{record}/auswertung'),
            'pr0post' => Pr0PostCreator::route('/{record}/pr0post'),
        ];
    }
}
