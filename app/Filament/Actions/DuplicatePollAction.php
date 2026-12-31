<?php

declare(strict_types=1);

namespace App\Filament\Actions;

use App\Filament\Resources\MyPollResource;
use App\Models\Polls\MyPoll;
use App\Services\PollDuplicationService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DuplicatePollAction
{
    public static function make(): Action
    {
        return Action::make('duplicate')
            ->label('Duplizieren')
            ->icon('heroicon-o-document-duplicate')
            ->color('gray')
            ->requiresConfirmation()
            ->modalDescription('Titel, Beschreibung, Zielgruppe und Fragen werden in einen neuen Entwurf kopiert.')
            ->action(function (MyPoll $record, Component $livewire): void {
                $copy = app(PollDuplicationService::class)->duplicate($record, Auth::user());

                Notification::make('poll_duplicated')->success()->title('Umfrage dupliziert')->body('Du bearbeitest jetzt den neuen Entwurf.')->send();

                $livewire->redirect(MyPollResource::getUrl('edit', ['record' => $copy->getKey()]));
            });
    }
}
