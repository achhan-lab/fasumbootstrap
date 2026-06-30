<?php

namespace App\Policies;

use App\Models\Laporan;
use App\Models\Pengguna;

class KebijakanLaporan
{
    /**
     * Determine if the user can view the laporan
     */
    public function view(Pengguna $user, Laporan $laporan): bool
    {
        // Admins can view all laporans
        if ($user->role === 'admin') {
            return true;
        }

        // Pelapor can only view their own laporans
        return $user->id === $laporan->id_pengguna;
    }

    /**
     * Determine if the user can update the laporan
     */
    public function update(Pengguna $user, Laporan $laporan): bool
    {
        // Admins can update any laporan
        if ($user->role === 'admin') {
            return true;
        }

        // Pelapor can only update their own laporans
        return $user->id === $laporan->id_pengguna;
    }

    /**
     * Determine if the user can delete the laporan
     */
    public function delete(Pengguna $user, Laporan $laporan): bool
    {
        // Admins can delete any laporan
        if ($user->role === 'admin') {
            return true;
        }

        // Pelapor can only delete their own laporans
        return $user->id === $laporan->id_pengguna;
    }

    /**
     * Determine if the user can add comments to the laporan
     */
    public function comment(Pengguna $user, Laporan $laporan): bool
    {
        // Both admins and pelapors can comment
        // But you might want to add additional checks here
        return true;
    }

    /**
     * Determine if the user can change the status of the laporan (admin only)
     */
    public function changeStatus(Pengguna $user, Laporan $laporan): bool
    {
        return $user->role === 'admin';
    }
}
