<?php

namespace App\Policies;

use App\Models\Pengguna;

class KebijakanPengguna
{
    /**
     * Determine if the user can view user list
     */
    public function viewAny(Pengguna $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can view a specific user
     */
    public function view(Pengguna $user, Pengguna $model): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can create users
     */
    public function create(Pengguna $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can update a user
     */
    public function update(Pengguna $user, Pengguna $model): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can delete a user
     */
    public function delete(Pengguna $user, Pengguna $model): bool
    {
        // Admins can delete other admins/pelapors but not themselves
        if ($user->role === 'admin') {
            return $user->id !== $model->id;
        }

        return false;
    }

    /**
     * Determine if the user can restore a user
     */
    public function restore(Pengguna $user, Pengguna $model): bool
    {
        return $user->role === 'admin';
    }
}
