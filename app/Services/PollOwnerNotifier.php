<?php

declare(strict_types=1);

namespace App\Services;

use App\Filament\Resources\MyPollResource;
use App\Filament\Resources\PublicPollsResource;
use App\Models\Abstracts\Poll;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

// In-App-Hinweise (Glocke) für den Ersteller. Sie erreichen auch User, die keinen externen Kanal aktiviert haben.
class PollOwnerNotifier
{
    public function approved(Poll $poll): void
    {
        $this->send($poll, Notification::make()
            ->success()
            ->title('Deine Umfrage ist online')
            ->body('"'.e($poll->title).'" wurde genehmigt und ist jetzt für alle verfügbar.')
            ->actions([$this->link('Zur Umfrage', $this->viewUrl($poll))]));
    }

    public function denied(Poll $poll): void
    {
        $this->send($poll, Notification::make()
            ->danger()
            ->title('Deine Umfrage wurde abgelehnt')
            ->body('"'.e($poll->title).'": '.e((string) $poll->admin_notes))
            ->actions([$this->link('Umfrage überarbeiten', $this->viewUrl($poll))]));
    }

    public function ended(Poll $poll): void
    {
        $this->send($poll, Notification::make()
            ->info()
            ->title('Deine Umfrage ist beendet')
            ->body('Die Ergebnisse von "'.e($poll->title).'" stehen fest.')
            ->actions([$this->link('Ergebnisse ansehen', PublicPollsResource::getUrl('results', ['record' => $poll->getKey()], panel: 'pr0p0ll'))]));
    }

    private function viewUrl(Poll $poll): string
    {
        return MyPollResource::getUrl('view', ['record' => $poll->getKey()], panel: 'pr0p0ll');
    }

    private function link(string $label, string $url): Action
    {
        return Action::make('open')->label($label)->url($url)->markAsRead();
    }

    private function send(Poll $poll, Notification $notification): void
    {
        if ($poll->user === null) {
            return;
        }

        $notification->sendToDatabase($poll->user);
    }
}
