<?php

namespace App\Policies;

use App\Models\Committee;
use App\Models\User;

class CommitteePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'presidente' || $user->role === 'miembro_comite';
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Committee $committee): bool
    {
        if ($user->role === 'presidente') return true;
        if ($user->role === 'miembro_comite') {
            return $committee->members->contains($user->id) || $committee->coordinador_id === $user->id;
        }

        return false;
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
    public function update(User $user, Committee $committee): bool
    {
        return $user->role === 'presidente' || $user->id === $committee->coordinador_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Committee $committee): bool
    {
        return $user->role === 'presidente';
    }

    public function attachAnyUser(User $user, Committee $committee): bool
    {
        return $user->role === 'presidente';
    }

    public function detachUser(User $user, Committee $committee, User $member): bool
    {
        return $user->role === 'presidente';
    }
}
