<?php

declare(strict_types=1);

namespace App\Filament\Resources\PublicPollsResource\Pages;

use App\Filament\Resources\PublicPollsResource;
use App\Models\Polls\PublicPoll;
use App\Services\PollFormService;
use App\Services\PollParticipationService;
use DomainException;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\InteractsWithFormActions;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Facades\FilamentView;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;

use function Filament\Support\is_app_url;

/**
 * @property Schema $form
 */
class PollParticipation extends Page
{
    use InteractsWithFormActions;
    use InteractsWithForms;
    use InteractsWithRecord;

    protected static string $resource = PublicPollsResource::class;

    protected string $view = 'filament.resources.public-polls-resource.pages.poll-participation';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function getTitle(): string|Htmlable
    {
        return 'An '.'"'.$this->record->title.'"'.' teilnehmen';
    }

    public function getDescription(): ?string
    {
        return $this->record->description;
    }

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
        static::authorizeResourceAccess();

        $blockedReason = app(PollParticipationService::class)->getBlockedReason($this->getPoll(), Auth::user());
        if ($blockedReason !== null) {
            Notification::make('participation_not_possible')->warning()->title('Teilnahme nicht möglich')->body($blockedReason)->send();
            $this->redirect($this->getRedirectUrl());

            return;
        }

        $this->form->fill();
    }

    protected function addRatingToForm(): Select
    {
        return Select::make('rating')
            ->label('Wie würdest du die Umfrage bewerten?')
            ->options([
                1 => '1 / 5',
                2 => '2 / 5',
                3 => '3 / 5',
                4 => '4 / 5',
                5 => '5 / 5',
            ])
            ->native(false);
    }

    public function participate(): void
    {
        $aAnswers = $this->form->getState();
        $rating = $aAnswers['rating'] ?? null;
        unset($aAnswers['rating']);

        try {
            app(PollParticipationService::class)->participate(
                $this->getPoll(),
                Auth::user(),
                $aAnswers,
                $rating === null ? null : (int) $rating,
            );
        } catch (DomainException $exception) {
            Notification::make('error_while_saving')->danger()->title('Antworten nicht gespeichert')->body($exception->getMessage())->send();

            return;
        }

        $this->getSavedNotification()->send();

        $redirectUrl = $this->getRedirectUrl();
        $this->redirect($redirectUrl, navigate: FilamentView::hasSpaMode() && is_app_url($redirectUrl));
    }

    public function getSavedNotification(): Notification
    {
        return Notification::make('saved')->success()->title('Antworten abgegeben')->body('Danke für die Teilnahme mein Süßer');
    }

    public function getRedirectUrl(): string
    {
        return route('filament.pr0p0ll.resources.umfragen.index');
    }

    public function form(Schema $form): Schema
    {
        $pollFormService = new PollFormService($this->record);
        $schema = $pollFormService->buildForm();
        $schema[] = $this->addRatingToForm();

        return $form
            ->components($schema)
            ->statePath('data');
    }

    protected function getPoll(): PublicPoll
    {
        return $this->record;
    }

    /**
     * @return array<Action | ActionGroup>
     */
    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction(),
            $this->getCancelFormAction(),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('participate_header')
                ->label('Antworten abgeben')
                ->action(fn () => $this->participate()),

            $this->getCancelFormAction(),
        ];
    }

    protected function getCancelFormAction(): Action
    {
        return $this->backAction();
    }

    protected function getSaveFormAction(): Action
    {
        return Action::make('participate')
            ->label('Antworten abgeben')
            ->requiresConfirmation()
            ->submit('participate')
            ->keyBindings(['mod+s']);
    }

    /**
     * @deprecated Use `getCancelFormAction()` instead.
     */
    public function backAction(): Action
    {
        return Action::make('back')
            ->label('Zurück zur Übersicht')
            ->url(route('filament.pr0p0ll.resources.umfragen.index'))
            ->color('gray');
    }
}
