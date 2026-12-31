<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasRandomId;
use App\Models\Polls\Poll;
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

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class, 'anonymous_user_id');
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birthday?->age;
    }
}
