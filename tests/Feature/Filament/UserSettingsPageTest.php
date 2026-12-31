<?php

declare(strict_types=1);

use App\Filament\Pages\UserSettingsPage;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('pr0p0ll'));
    $this->user = User::factory()->create([
        'gender' => 'M',
        'nationality' => 'germany',
        'region' => 'bavaria',
        'birthday' => '1990-05-17',
        'last_data_change' => null,
    ]);
});

// Regression: Jedes Speichern galt als Datenänderung und sperrte die Angaben für zwei Monate.
it('sperrt die Daten nicht, wenn nur andere Einstellungen gespeichert werden', function (): void {
    Livewire::actingAs($this->user)->test(UserSettingsPage::class)->call('save')->assertHasNoErrors();

    expect($this->user->refresh()->last_data_change)->toBeNull()
        ->and($this->user->birthday->toDateString())->toBe('1990-05-17');
});

it('speichert geänderte Daten und startet die Sperrfrist', function (): void {
    Livewire::actingAs($this->user)->test(UserSettingsPage::class)
        ->fillForm(['region' => 'Berlin', 'birthday' => '1991-01-01'])
        ->call('save')
        ->assertHasNoErrors();

    expect($this->user->refresh())
        ->region->toBe('Berlin')
        ->last_data_change->not->toBeNull()
        ->and($this->user->birthday->toDateString())->toBe('1991-01-01')
        ->and($this->user->canUpdateDemographicData())->toBeFalse();
});

// Regression: Neue User haben 'N/A' als Geschlecht, das Speichern ohne Auswahl endete in einem Datenbankfehler.
it('speichert Angaben auch ohne ausgewähltes Geschlecht', function (): void {
    $this->user->update(['gender' => User::GENDER_UNKNOWN]);

    Livewire::actingAs($this->user)->test(UserSettingsPage::class)
        ->fillForm(['region' => 'Berlin'])
        ->call('save')
        ->assertHasNoErrors();

    expect($this->user->refresh())->region->toBe('Berlin')->gender->toBe(User::GENDER_UNKNOWN);
});

it('ignoriert Datenänderungen während der Sperrfrist', function (): void {
    $this->user->update(['last_data_change' => now()->subMonth()]);

    Livewire::actingAs($this->user)->test(UserSettingsPage::class)
        ->set('data.region', 'Berlin')
        ->call('save')
        ->assertHasNoErrors();

    expect($this->user->refresh()->region)->toBe('bavaria');
});

// Regression: Die Frist wurde doppelt addiert, angezeigt wurden vier statt zwei Monate.
it('zeigt das richtige Datum für die nächste Änderung', function (): void {
    Carbon::setTestNow('2026-03-10 12:00:00');
    $this->user->update(['last_data_change' => '2026-03-01 12:00:00']);

    Livewire::actingAs($this->user)->test(UserSettingsPage::class)->assertSee('01.05.2026 14:00');
});

it('löscht den Account, meldet ab und leitet zur Startseite', function (): void {
    Livewire::actingAs($this->user)->test(UserSettingsPage::class)
        ->callAction('delete_account')
        ->assertRedirect('/');

    expect(User::find($this->user->getKey()))->toBeNull();
    $this->assertGuest();
});
