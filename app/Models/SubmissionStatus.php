<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubmissionStatus extends Model
{
    protected $fillable = [
        'nombre',
        'color',
        'orden',
        'es_final',
    ];

    protected $casts = [
        'es_final' => 'boolean',
        'orden' => 'integer',
    ];

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class, 'current_status_id');
    }

    public function history(): HasMany
    {
        return $this->hasMany(SubmissionHistory::class, 'status_id');
    }
}
