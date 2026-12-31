<?php

declare(strict_types=1);

namespace App\Filament\Actions;

use App\Models\Polls\MyPoll;
use App\Models\Polls\Poll;
use App\Services\ResultPostPublisher;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;

class AddOriginalContentLinkAction
{
    public static function make(): Action
    {
        return Action::make('add_original_content')->schema([
            TextInput::make('original_content_link')->label('Link zum Post')->required()->url()->activeUrl()->regex('~^https://pr0gramm\.com/\S+$~')->placeholder('https://pr0gramm.com/new/6092537'),
        ])->action(function (MyPoll $record, array $data) {
            app(ResultPostPublisher::class)->publishLink(Poll::findOrFail($record->getKey()), $data['original_content_link']);
            $record->refresh();

            Notification::make('original_content_added')->success()->title('Post hinzugefügt')->body('Danke fürs Hinzufügen. Benachrichtigungen werden in Kürze versendet.')->send();
        })->visible(fn (MyPoll $record) => $record->isApproved() && ! $record->isInReview() && $record->hasEnded() && $record->original_content_link === null)->label('pr0-Post hinzufügen')->color('primary')->requiresConfirmation();
    }
}
