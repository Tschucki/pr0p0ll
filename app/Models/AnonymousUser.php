<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasRandomId;
use App\Models\Polls\Poll;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnonymousUser extends Model
{
    use HasRandomId;

    // Ein genauer Zeitpunkt würde das Profil über die Teilnahme dem Account zuordnen.
    public $timestamps = false;

    protected $fillable = [
        'poll_id',
        'birthday',
        'nationality',
        'gender',
        'region',
    ];

    protected $casts = [
        'birthday' => 'date',
    ];

    protected $appends = [
        'age',
    ];

    // Nur gesetzt, wenn das Profil als Teilnehmer der Umfrage zählt. Profile für Freitexte gehören zu keiner Umfrage.
    public function poll(): BelongsTo
    {
        return $this->belongsTo(Poll::class);
    }

    /**
     * @param  array{nationality?: ?array<int, string>, region?: ?array<int, string>, gender?: ?string, min_age?: int|string|null, max_age?: int|string|null}  $aFilters
     */
    public function scopeFilter(Builder $query, array $aFilters): void
    {
        $query
            ->when($aFilters['nationality'] ?? null, fn (Builder $query, array $aNationalities) => $query->whereIn('nationality', $aNationalities))
            ->when($aFilters['region'] ?? null, fn (Builder $query, array $aRegions) => $query->whereIn('region', $aRegions))
            ->when($aFilters['gender'] ?? null, fn (Builder $query, string $gender) => $query->where('gender', $gender))
            ->when($aFilters['min_age'] ?? null, fn (Builder $query, int|string $minAge) => $query->whereDate('birthday', '<=', now()->subYears((int) $minAge)))
            ->when($aFilters['max_age'] ?? null, fn (Builder $query, int|string $maxAge) => $query->whereDate('birthday', '>', now()->subYears((int) $maxAge + 1)));
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class, 'anonymous_user_id');
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birthday?->age;
    }
}
