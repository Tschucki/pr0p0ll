<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use Auth;
use Filament\Widgets\Widget;

class NeedsDataReviewWidget extends Widget
{
    protected string $view = 'filament.widgets.needs-data-review-widget';

    protected static ?int $sort = -2;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        $user = Auth::user();

        return $user !== null && ! $user->hasCompleteDemographicData() && $user->canUpdateDemographicData();
    }
}
