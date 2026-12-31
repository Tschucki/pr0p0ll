<?php

declare(strict_types=1);

use App\Filament\Exports\AnswerExporter;
use App\Filament\Widgets\NeedsDataReviewWidget;
use App\Filament\Widgets\StatsOverview;
use App\Models\User;
use Filament\Actions\Exports\Models\Export;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('pr0p0ll'));
    Cache::flush();
});

it('zeigt die Statistiken auch, wenn Plausible nicht erreichbar ist', function (): void {
    Http::fake(['*' => Http::response(status: 500)]);

    Livewire::actingAs(User::factory()->create())->test(StatsOverview::class)
        ->assertSee('Umfragen')
        ->assertDontSee('Aktuelle Besucher')
        ->assertNotNotified();
});

it('zeigt Besucherzahlen aus Plausible an', function (): void {
    Http::fake([
        '*realtime/visitors*' => Http::response('7'),
        '*aggregate*' => Http::response(['results' => ['visitors' => ['value' => 1234]]]),
    ]);

    Livewire::actingAs(User::factory()->create())->test(StatsOverview::class)
        ->assertSee('Aktuelle Besucher')
        ->assertSee('1.234');
});

it('fordert nur bei fehlenden Angaben zum Vervollständigen auf', function (): void {
    $this->actingAs(User::factory()->create());
    expect(NeedsDataReviewWidget::canView())->toBeFalse();

    $this->actingAs(User::factory()->create(['region' => null]));
    expect(NeedsDataReviewWidget::canView())->toBeTrue();

    $this->actingAs(User::factory()->create(['gender' => User::GENDER_UNKNOWN]));
    expect(NeedsDataReviewWidget::canView())->toBeTrue();
});

it('beschreibt den Export auf Deutsch', function (): void {
    $export = new Export(['successful_rows' => 1200, 'total_rows' => 1201]);

    expect(AnswerExporter::getCompletedNotificationBody($export))
        ->toBe('Dein Export ist abgeschlossen. 1.200 Zeilen exportiert. 1 Zeile nicht exportiert.');
});
