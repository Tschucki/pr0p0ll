<?php

declare(strict_types=1);

use App\Models\User;

it('renders the panel in forced dark mode with analytics', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('filament.pr0p0ll.pages.faq'))
        ->assertOk()
        ->assertSee("localStorage.setItem('filament:theme:mode', 'dark')", false)
        ->assertSee('plausible.init()', false);
});

it('does not override the Filament base layout', function () {
    expect(resource_path('views/vendor/filament-panels'))->not->toBeDirectory();
});
