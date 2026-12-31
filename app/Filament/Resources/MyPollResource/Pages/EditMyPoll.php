<?php

declare(strict_types=1);

namespace App\Filament\Resources\MyPollResource\Pages;

use App\Filament\Actions\AddOriginalContentLinkAction;
use App\Filament\Actions\PollPreviewAction;
use App\Filament\Actions\SubmitForReviewAction;
use App\Filament\Resources\MyPollResource;
use App\Services\PollQuestionSyncService;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Exceptions\Halt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class EditMyPoll extends EditRecord
{
    protected static string $resource = MyPollResource::class;

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $aQuestions = $data['questions'];
        unset($data['questions']);

        try {
            app(PollQuestionSyncService::class)->sync($record, $aQuestions);
        } catch (ValidationException) {
            Notification::make()
                ->title('Komisch. Beim Validieren deiner Fragen ist ein Fehler aufgetreten.')
                ->danger()
                ->send();

            throw new Halt;
        }

        return parent::handleRecordUpdate($record, $data);
    }

    protected function getHeaderActions(): array
    {
        return [
            AddOriginalContentLinkAction::make(),
            PollPreviewAction::make(),
            SubmitForReviewAction::make(),
            ActionGroup::make([
                DeleteAction::make(),
            ]),
        ];
    }
}
