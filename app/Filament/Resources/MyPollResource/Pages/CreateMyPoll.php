<?php

declare(strict_types=1);

namespace App\Filament\Resources\MyPollResource\Pages;

use App\Filament\Resources\MyPollResource;
use App\Models\Polls\MyPoll;
use App\Services\PollQuestionSyncService;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Exceptions\Halt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class CreateMyPoll extends CreateRecord
{
    protected static string $resource = MyPollResource::class;

    protected static ?string $title = 'Eigene Umfrage erstellen (Entwurf)';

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
