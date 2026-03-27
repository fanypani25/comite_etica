<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluation extends Model
{
    protected $fillable = [
        'submission_id',
        'user_id',
        'comentarios',
        'recomendacion',
        'nro_dictamen',
        'anio_dictamen',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function getNextEvaluationNumber(): int
    {
        $year = (int)date('Y');
        $max = static::where('anio_dictamen', $year)->max('nro_dictamen');
        return ($max ?? 0) + 1;
    }
}
