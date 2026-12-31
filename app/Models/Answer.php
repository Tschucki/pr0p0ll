<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasRandomId;
use App\Models\Polls\Poll;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Answer extends Model
{
    use HasRandomId;

    protected $guarded = [];

    public function poll(): BelongsTo
    {
        return $this->belongsTo(Poll::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function answerable(): MorphTo
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function anonymousUser(): BelongsTo
    {
        return $this->belongsTo(AnonymousUser::class);
    }

    public function scopeFilter(Builder $query, array $aFilters): void
    {
        if (array_filter($aFilters) === []) {
            return;
        }

        $query->whereHas('anonymousUser', fn (Builder $query) => $query->filter($aFilters));
    }
}
