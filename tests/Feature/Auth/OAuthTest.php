<?php

declare(strict_types=1);

use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as SocialiteUser;

it('legt beim ersten Login einen User an', function (): void {
    $socialiteUser = (new SocialiteUser)->setRaw(['identifier' => 'abc123'])->map(['name' => 'Tschucki']);
    Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

    $this->get(route('oauth.callback'))->assertRedirect(route('filament.pr0p0ll.pages.dashboard'));

    $this->assertAuthenticatedAs(User::where('pr0gramm_identifier', 'abc123')->sole());
});

it('leitet bei Fehlern des Providers zurück zum Login', function (): void {
    Socialite::shouldReceive('driver->user')->andThrow(new InvalidStateException);

    $this->get(route('oauth.callback'))
        ->assertRedirect(route('filament.pr0p0ll.auth.login'))
        ->assertSessionHas('filament.notifications');

    $this->assertGuest();
});

it('leitet nach dem Login zu einem geteilten Umfrage-Link weiter', function (): void {
    $poll = makeOpenPoll();
    $url = route('filament.pr0p0ll.resources.umfragen.teilnehmen', ['record' => $poll->getKey()]);
    Socialite::shouldReceive('driver->user')->andReturn((new SocialiteUser)->setRaw(['identifier' => 'abc123'])->map(['name' => 'Tschucki']));

    $this->get($url)->assertRedirect(route('filament.pr0p0ll.auth.login'));
    $this->get(route('oauth.callback'))->assertRedirect($url);
});
