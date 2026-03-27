<?php

namespace App\Filament\Widgets;

use App\Models\Submission;
use App\Models\User;
use App\Models\Committee;
use Filament\Widgets\Widget;

class StatsOverviewWidget extends Widget
{
    protected string $view = 'filament.widgets.stats-overview';
    protected static ?int $sort = 1;
    protected int|string|array $columnSpan = 'full';

    public function getStats(): array
    {
        $user = auth()->user();

        $submissionsQuery = Submission::query();

        // Investigators only see their own
        if ($user->hasRole(['alumno investigador', 'docente investigador']) || $user->role === 'investigador') {
            $submissionsQuery->where('user_id', $user->id);
        }
        // Committee members see submissions from their committees
        elseif ($user->role === 'miembro_comite') {
            $committeeIds = $user->committees()->pluck('committees.id');
            $coordinatedIds = $user->coordinatedCommittees()->pluck('committees.id');
            $submissionsQuery->whereIn('committee_id', $committeeIds->merge($coordinatedIds));
        }

        $total = $submissionsQuery->count();
        $pending = (clone $submissionsQuery)->whereHas('currentStatus', fn($q) => $q->where('nombre', 'Pendiente'))->count();
        $inReview = (clone $submissionsQuery)->whereHas('currentStatus', fn($q) => $q->where('nombre', 'En Revisión'))->count();
        $approved = (clone $submissionsQuery)->whereHas('currentStatus', fn($q) => $q->whereIn('nombre', ['Aprobado', 'Aprobado con Modificaciones']))->count();
        $rejected = (clone $submissionsQuery)->whereHas('currentStatus', fn($q) => $q->where('nombre', 'Rechazado'))->count();

        return compact('total', 'pending', 'inReview', 'approved', 'rejected');
    }
}
