<?php

declare(strict_types=1);

namespace App\Filament\Resources\MyPollResource\Pages;

use App\Filament\Resources\MyPollResource;
use App\Models\Polls\MyPoll;
use App\Services\PollQuestionSyncService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Exceptions\Halt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class CreateMyPoll extends CreateRecord
{
    protected static string $resource = MyPollResource::class;

    protected static ?string $title = 'Eigene Umfrage erstellen';

    protected static bool $canCreateAnother = false;

    private bool $isSubmitting = false;

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()->label('Als Entwurf speichern');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction(),
            Action::make('create_and_submit')
                ->label('Speichern & zur Prüfung freigeben')
                ->color('gray')
                ->action('createAndSubmit'),
            $this->getCancelFormAction(),
        ];
    }

    public function createAndSubmit(): void
    {
        $this->isSubmitting = true;
        $this->create();

        // Bei Validierungsfehlern gibt es keinen Datensatz.
        if ($this->record === null) {
            return;
        }

        $this->record->submitForReview();

        Notification::make('submitted')->success()->title('Zur Prüfung freigegeben')->body('Wir melden uns, sobald deine Umfrage geprüft wurde.')->send();
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        // Beim Einreichen reicht eine Meldung.
        return $this->isSubmitting ? null : 'Entwurf gespeichert';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        return $data;
    }

    protected function handleRecordCreation(array $data): Model
    {
        $questionSync = app(PollQuestionSyncService::class);
        $aQuestions = $data['questions'];
        unset($data['questions']);

        try {
            $questionSync->validate($aQuestions);
        } catch (ValidationException) {
            Notification::make()
                ->title('Komisch. Beim Validieren deiner Fragen ist ein Fehler aufgetreten.')
                ->danger()
                ->send();

            throw new Halt;
        }

        $poll = MyPoll::create($data);
        $questionSync->sync($poll, $aQuestions);

        return $poll;
    }
}
