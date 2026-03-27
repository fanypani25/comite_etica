<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Everyone can access the list, but scope query handles filtering
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Submission $submission): bool
    {
        if ($user->role === 'presidente' || $user->hasRole('presidente')) return true;
        if (($user->role === 'investigador' || $user->hasRole(['alumno investigador', 'docente investigador', 'investigador'])) && $submission->user_id === $user->id) return true;
        
        // Committee members can view if assigned to the committee of the submission
        // Check if the user is a member of the specific committee
        $isMember = $user->committees()->where('committees.id', $submission->committee_id)->exists();
        // Check if the user is the coordinator of the specific committee
        $isCoordinator = $user->coordinatedCommittees()->where('committees.id', $submission->committee_id)->exists();

        if ($isMember || $isCoordinator) {
             return true;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === 'investigador' || $user->hasRole(['alumno investigador', 'docente investigador', 'investigador']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Submission $submission): bool
    {
        if ($user->role === 'presidente' || $user->hasRole('presidente')) return true;
        
        // Researchers can edit their own submissions
        if (($user->role === 'investigador' || $user->hasRole(['alumno investigador', 'docente investigador', 'investigador'])) && $submission->user_id === $user->id) {
             $statusName = $submission->currentStatus->nombre ?? '';
             
             // Allow editing if no committee has been assigned yet (still in review queue)
             // and it hasn't been rejected as "No Aplica"
             if (!$submission->committee_id && $statusName !== 'No Aplica') {
                 return true;
             }

             if ($statusName === 'Aprobado con Modificaciones') {
                 // Allow editing only within the 15-day modification deadline
                 return $submission->deadline_student_at && $submission->deadline_student_at->isFuture();
             }

             // Allow editing only in these statuses when committee is assigned
             return in_array($statusName, ['Pendiente', 'Requiere más información']);
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Submission $submission): bool
    {
        return $user->role === 'presidente' || $user->hasRole('presidente');
    }
}
