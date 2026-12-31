<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\Gender;
use App\Enums\Nationality;
use App\Enums\Region;
use App\Models\User;
use BackedEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class TargetGroupService
{
    public static function calculateTargetGroupFromBuilder(array $aBuilderData): int
    {
        $aTargetGroupData = self::builderDataToArray($aBuilderData);

        return self::baseQuery($aTargetGroupData)->count();
    }

    public static function userIsWithinTargetGroup(array $aBuilderData = [], ?User $user = null): bool
    {
        if (empty($aBuilderData) || $user === null) {
            return true;
        }

        // Bewusst ohne Query: Die Prüfung läuft in Listen und Badges pro Umfrage. Die Regeln müssen zu baseQuery() passen.
        $aTargetGroupData = self::builderDataToArray($aBuilderData);
        $birthday = $user->birthday?->toDateString();

        return match (true) {
            $aTargetGroupData['gender'] && $aTargetGroupData['gender'] !== self::scalar($user->gender),
            $aTargetGroupData['nationality'] && ! in_array(self::scalar($user->nationality), $aTargetGroupData['nationality'], true),
            $aTargetGroupData['region'] && ! in_array(self::scalar($user->region), $aTargetGroupData['region'], true),
            $aTargetGroupData['minAge'] && ($birthday === null || $birthday > self::latestBirthday($aTargetGroupData['minAge'])),
            $aTargetGroupData['maxAge'] && ($birthday === null || $birthday <= self::latestBirthday($aTargetGroupData['maxAge'] + 1)) => false,
            default => true,
        };
    }

    /**
     * @return array<string, string> Label => Wert, nur für tatsächlich gesetzte Kriterien
     */
    public static function describe(array $aBuilderData = []): array
    {
        $aTargetGroupData = self::builderDataToArray($aBuilderData);
        $label = static fn (string $enum, array $aValues): string => collect($aValues)
            ->map(static fn (string $value): string => $enum::tryFrom($value)?->getLabel() ?? $value)
            ->implode(', ');

        return array_filter([
            'Geschlecht' => $aTargetGroupData['gender'] ? $label(Gender::class, [$aTargetGroupData['gender']]) : null,
            'Mindestalter' => $aTargetGroupData['minAge'] ? $aTargetGroupData['minAge'].' Jahre' : null,
            'Höchstalter' => $aTargetGroupData['maxAge'] ? $aTargetGroupData['maxAge'].' Jahre' : null,
            'Nationalität' => $label(Nationality::class, $aTargetGroupData['nationality']),
            'Region' => $label(Region::class, $aTargetGroupData['region']),
        ]);
    }

    private static function baseQuery(array $aTargetGroupData): Builder
    {
        $query = User::query();

        $query
            ->when($aTargetGroupData['gender'], fn (Builder $query) => $query->where('gender', $aTargetGroupData['gender']))
            ->when($aTargetGroupData['nationality'], fn (Builder $query) => $query->whereIn('nationality', $aTargetGroupData['nationality']))
            ->when($aTargetGroupData['minAge'], fn (Builder $query) => $query->whereDate('birthday', '<=', self::latestBirthday($aTargetGroupData['minAge'])))
            ->when($aTargetGroupData['maxAge'], fn (Builder $query) => $query->whereDate('birthday', '>', self::latestBirthday($aTargetGroupData['maxAge'] + 1)))
            ->when($aTargetGroupData['region'], fn (Builder $query) => $query->whereIn('region', $aTargetGroupData['region']));

        return $query;
    }

    // Spätester Geburtstag, mit dem man heute mindestens $age Jahre alt ist.
    private static function latestBirthday(int $age): string
    {
        return Carbon::now()->subYears($age)->toDateString();
    }

    private static function scalar(mixed $value): ?string
    {
        if ($value instanceof BackedEnum) {
            $value = $value->value;
        }

        return blank($value) ? null : (string) $value;
    }

    /**
     * @return array{gender: ?string, nationality: array<int, string>, minAge: int, maxAge: int, region: array<int, string>}
     */
    private static function builderDataToArray(array $aBuilderData): array
    {
        // Einzelne Felder können im Builder noch leer sein, fehlende Werte gelten als "egal".
        $aFields = collect($aBuilderData)->mapWithKeys(
            static fn (array $aField): array => [$aField['type'] => $aField['data'][$aField['type']] ?? null]
        );
        $list = static fn (string $key): array => collect($aFields->get($key))
            ->map(static fn (mixed $value): ?string => self::scalar($value))
            ->filter()
            ->values()
            ->all();

        return [
            'gender' => self::scalar($aFields->get('gender')),
            'nationality' => $list('nationality'),
            'minAge' => (int) $aFields->get('min_age'),
            'maxAge' => (int) $aFields->get('max_age'),
            'region' => $list('region'),
        ];
    }
}
