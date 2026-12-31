<?php

declare(strict_types=1);

use App\Enums\Gender;
use App\Models\User;
use App\Services\TargetGroupService;

function targetGroupField(string $type, mixed $value): array
{
    return ['type' => $type, 'data' => [$type => $value]];
}

function targetGroupUser(array $aAttributes = []): User
{
    return User::factory()->create([
        'gender' => 'M',
        'nationality' => 'germany',
        'region' => 'bavaria',
        'birthday' => now()->subYears(30)->subMonth(),
        ...$aAttributes,
    ]);
}

// Zählung (SQL) und Einzelprüfung (PHP) müssen immer dasselbe Ergebnis liefern.
it('prüft Zielgruppen in SQL und PHP identisch', function (array $aTargetGroup, bool $isWithin): void {
    $user = targetGroupUser()->refresh();

    expect(TargetGroupService::userIsWithinTargetGroup($aTargetGroup, $user))->toBe($isWithin)
        ->and(TargetGroupService::calculateTargetGroupFromBuilder($aTargetGroup))->toBe($isWithin ? 1 : 0);
})->with([
    'keine Einschränkung' => [[], true],
    'Geschlecht passt' => [[targetGroupField('gender', 'M')], true],
    'Geschlecht als Enum' => [[targetGroupField('gender', Gender::MALE)], true],
    'Geschlecht passt nicht' => [[targetGroupField('gender', 'F')], false],
    'Geschlecht nicht ausgewählt' => [[targetGroupField('gender', null)], true],
    'Block ohne Daten' => [[['type' => 'nationality', 'data' => []]], true],
    'Mindestalter erreicht' => [[targetGroupField('min_age', '30')], true],
    'Mindestalter nicht erreicht' => [[targetGroupField('min_age', 31)], false],
    'Höchstalter eingehalten' => [[targetGroupField('max_age', 30)], true],
    'Höchstalter überschritten' => [[targetGroupField('max_age', '29')], false],
    'Nationalität passt' => [[targetGroupField('nationality', ['austria', 'germany'])], true],
    'Nationalität passt nicht' => [[targetGroupField('nationality', ['austria'])], false],
    'Region passt' => [[targetGroupField('region', ['bavaria', 'Berlin'])], true],
    'Region passt nicht' => [[targetGroupField('region', ['Berlin'])], false],
    'Kombination' => [[targetGroupField('gender', 'M'), targetGroupField('region', ['Berlin'])], false],
]);

it('behandelt Geburtstage an der Altersgrenze korrekt', function (): void {
    $user = targetGroupUser(['birthday' => now()->subYears(31)])->refresh();

    foreach ([['min_age', 31, true], ['max_age', 31, true], ['max_age', 30, false]] as [$type, $age, $isWithin]) {
        $aTargetGroup = [targetGroupField($type, $age)];

        expect(TargetGroupService::userIsWithinTargetGroup($aTargetGroup, $user))->toBe($isWithin)
            ->and(TargetGroupService::calculateTargetGroupFromBuilder($aTargetGroup))->toBe($isWithin ? 1 : 0);
    }
});

it('schließt User ohne Angaben aus, sobald das Kriterium gesetzt ist', function (string $type, mixed $value): void {
    $user = targetGroupUser(['gender' => 'N/A', 'nationality' => null, 'region' => null, 'birthday' => null])->refresh();
    $aTargetGroup = [targetGroupField($type, $value)];

    expect(TargetGroupService::userIsWithinTargetGroup($aTargetGroup, $user))->toBeFalse()
        ->and(TargetGroupService::calculateTargetGroupFromBuilder($aTargetGroup))->toBe(0);
})->with([['gender', 'M'], ['min_age', 18], ['max_age', 99], ['nationality', ['germany']], ['region', ['bavaria']]]);

it('beschreibt alle gesetzten Kriterien unabhängig von der Reihenfolge', function (): void {
    expect(TargetGroupService::describe([
        targetGroupField('region', ['Berlin', 'Wien']),
        targetGroupField('max_age', 40),
        targetGroupField('gender', 'F'),
    ]))->toHaveKeys(['Geschlecht', 'Höchstalter', 'Region'])->toHaveCount(3)
        ->and(TargetGroupService::describe([]))->toBe([]);
});
