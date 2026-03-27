<?php

namespace App\Policies;

use App\Models\Evaluation;
use App\Models\User;

class EvaluationPolicy
{
    private function isCommitteeMember(User $user): bool
    {
        return $user->committees()->exists() || $user->coordinatedCommittees()->exists();
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'presidente' || $user->hasRole('presidente') || $this->isCommitteeMember($user);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Evaluation $evaluation): bool
    {
        return $user->role === 'presidente' || $user->hasRole('presidente') || $evaluation->user_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === 'presidente' || $user->hasRole('presidente') || $this->isCommitteeMember($user);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Evaluation $evaluation): bool
    {
        return $user->role === 'presidente' || $user->hasRole('presidente') || $evaluation->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Evaluation $evaluation): bool
    {
        return $user->role === 'presidente' || $user->hasRole('presidente');
    }
}

