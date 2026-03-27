<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Submission extends Model
{
    public function getEvaluationsCountSummaryAttribute(): string
    {
        if (!$this->committee_id || !$this->committee) return 'Sin Comité';
        
        // Use eager loaded members collection to avoid N+1 query
        $totalMembers = $this->committee->members->count();
        
        // Use eager loaded evaluations_count if available, otherwise fallback to query
        $evaluationsCount = $this->evaluations_count ?? $this->evaluations()->count();
        
        return "{$evaluationsCount} de {$totalMembers}";
    }

    public function getDictamenFullAttribute()
    {
        if (!$this->dictamen_number) return '-';
        return "{$this->dictamen_number}/{$this->dictamen_year}";
    }

    protected $fillable = [
        'user_id',
        'committee_id',
        'current_status_id',
        'titulo',
        'titulo_publico',
        'tutor',
        'dependencia',
        'postgrado',
        'linea_investigacion',
        'nro_paginas_protocolo',
        'telefono_investigador',
        'email_investigador',
        'acronimo',
        'area_estudio',
        'financiamiento',
        'resumen',
        'introduccion',
        'hipotesis',
        'objetivos',
        'metodologia',
        'criterios_inclusion',
        'criterios_exclusion',
        'riesgos',
        'beneficios',
        'analisis_datos',
        'tamanio_muestra',
        'cronograma',
        'presupuesto',
        'bibliografia',
        'archivo_trabajo',
        'archivo_cv',
        'archivo_cv_tutor',
        'archivo_cv_docente',
        'formulario_cei',
        'fotocopia_dni',
        'constancia_alumno',
        'protocolo_digital',
        'declaracion_conflictos',
        'otros_archivos',
        'submitted_at',
        'deadline_committee_at',
        'deadline_student_at',
        'deadline_president_at',
        'dictamen_number',
        'dictamen_year',
        'dictamen_verdict',
        'dictamen_issued_at',
        'dictamen_pdf_path',
        'dictamen_is_signed',
    ];

    protected $casts = [
        'cronograma' => 'array',
        'presupuesto' => 'array',
        'otros_archivos' => 'array',
        'submitted_at' => 'datetime',
        'deadline_committee_at' => 'datetime',
        'deadline_student_at' => 'datetime',
        'deadline_president_at' => 'datetime',
        'dictamen_issued_at' => 'datetime',
        'tamanio_muestra' => 'integer',
        'dictamen_is_signed' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function committee(): BelongsTo
    {
        return $this->belongsTo(Committee::class);
    }

    public function currentStatus(): BelongsTo
    {
        return $this->belongsTo(SubmissionStatus::class, 'current_status_id');
    }

    public function history(): HasMany
    {
        return $this->hasMany(SubmissionHistory::class)->orderBy('created_at', 'desc');
    }

    public static function getNextDictamenNumber(): int
    {
        $year = (int)date('Y');
        $max = static::where('dictamen_year', $year)->max('dictamen_number');
        return ($max ?? 0) + 1;
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }
}
