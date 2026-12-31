<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use Filament\Notifications\Notification;
use Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Laravel\Socialite\Facades\Socialite;
use Str;
use Throwable;

class Pr0authController extends Controller
{
    public function callback(): RedirectResponse
    {
        try {
            $user = Socialite::driver('pr0gramm')->user();
        } catch (Throwable $exception) {
            report($exception);

            return $this->redirectToLoginWithError();
        }

        /* $user->user => [
            "name" => string,
            "registered" => timestamp,
            "identifier" => string,
            "mark" => int,
            "score" => int,
            "banInfo" => [
                "banned" => bool,
                "bannedUntil" => timestamp,
            ]
        ];*/

        $user = User::updateOrCreate([
            'pr0gramm_identifier' => $user->user['identifier'],
        ], [
            'name' => $user->name,
            'pr0gramm_identifier' => $user->user['identifier'],
            'password' => Hash::make(Str::password(24)),
        ]);

        Auth::login($user, true);

        if (Auth::check()) {
            // Wer über einen geteilten Umfrage-Link kam, landet nach dem Login wieder dort.
            return Redirect::intended(route('filament.pr0p0ll.pages.dashboard'));
        }

        return $this->redirectToLoginWithError();
    }

    private function redirectToLoginWithError(): RedirectResponse
    {
        Notification::make('login_failed')
            ->danger()
            ->title('Anmeldung fehlgeschlagen')
            ->body('Bei der Anmeldung über pr0gramm ist etwas schiefgelaufen. Bitte versuche es erneut.')
            ->send();

        return Redirect::route('filament.pr0p0ll.auth.login');
    }

    public function start(): RedirectResponse
    {
        if (\Auth::check() === false) {
            return Socialite::driver('pr0gramm')->redirect();
        }

        return Redirect::route('filament.pr0p0ll.pages.dashboard');
    }
}
