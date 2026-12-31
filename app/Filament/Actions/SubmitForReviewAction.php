<?php

declare(strict_types=1);

namespace App\Filament\Actions;

use App\Models\Polls\MyPoll;
use Filament\Actions\Action;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;

class SubmitForReviewAction
{
    public static function make(): Action
    {
        return Action::make('submit_for_review')->label('Zur Prüfung freigeben')->schema([TextEntry::make('Info')->state('Wir schauen uns deine Umfrage an und entscheiden, ob sie in Ordnung ist. Sobald sie genehmigt ist, ist sie automatisch für alle Benutzer verfügbar. Während der Prüfung kannst du sie nicht bearbeiten.')])->action(function (MyPoll $record) {
            $record->submitForReview();
            Notification::make('submitted')->success()->title('Zur Prüfung freigegeben')->body('Wir melden uns, sobald deine Umfrage geprüft wurde.')->send();
        })->requiresConfirmation()->hidden(fn (MyPoll $record) => $record->isInReview() || $record->isApproved());
    }
}
