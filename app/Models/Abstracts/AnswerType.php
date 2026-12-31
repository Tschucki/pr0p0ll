<?php

declare(strict_types=1);

namespace App\Models\Abstracts;

use App\Models\Answer;
use App\Models\Concerns\HasRandomId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

abstract class AnswerType extends Model
{
    use HasRandomId;

    // Ein genauer Zeitpunkt würde die Antwort über die Teilnahme dem Account zuordnen.
    public $timestamps = false;

    public function answer(): MorphOne
    {
        return $this->morphOne(Answer::class, 'answerable');
    }
}
