<?php

namespace App\Policies;

use App\Models\SubmissionStatus;
use App\Models\User;

class SubmissionStatusPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'presidente';
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SubmissionStatus $submissionStatus): bool
    {
        return $user->role === 'presidente';
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === 'presidente';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SubmissionStatus $submissionStatus): bool
    {
        return $user->role === 'presidente';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SubmissionStatus $submissionStatus): bool
    {
        return $user->role === 'presidente';
    }
}
