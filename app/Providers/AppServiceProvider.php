<?php

declare(strict_types=1);

namespace App\Providers;

use Filament\Support\Facades\FilamentTimezone;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Gespeichert wird in UTC, angezeigt wird im Panel deutsche Zeit.
        FilamentTimezone::set('Europe/Berlin');
    }
}
