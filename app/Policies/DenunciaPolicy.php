<?php

namespace App\Policies;

use App\Models\Denuncia;
use App\Models\User;

class DenunciaPolicy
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
    public function view(User $user, Denuncia $denuncia): bool
    {
        return $user->role === 'presidente';
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true; // Asumiendo que cualquiera puede denunciar? 
        // Si no, cambiar a $user->role === 'presidente' o investigadores.
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Denuncia $denuncia): bool
    {
        return $user->role === 'presidente';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Denuncia $denuncia): bool
    {
        return $user->role === 'presidente';
    }
}
