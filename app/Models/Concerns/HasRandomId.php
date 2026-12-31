<?php

declare(strict_types=1);

namespace App\Models\Concerns;

// Zufällige statt fortlaufender IDs: Aus der Reihenfolge ließe sich sonst ablesen, welche Zeilen zur selben Teilnahme gehören.
trait HasRandomId
{
    public function initializeHasRandomId(): void
    {
        $this->usesUniqueIds = true;
        $this->incrementing = false;
    }

    /**
     * @return array<int, string>
     */
    public function uniqueIds(): array
    {
        return [$this->getKeyName()];
    }

    // Oberhalb der alten fortlaufenden IDs und höchstens 2^53 - 1, damit JavaScript die Werte exakt verarbeitet.
    public function newUniqueId(): int
    {
        return random_int(2 ** 30, 2 ** 53 - 1);
    }
}
