<?php

namespace App\Policies;

use App\Models\Transaksi;
use App\Models\Admin;
use App\Models\Rekening;
use App\Models\User_petugas;
use Illuminate\Auth\Access\Response;

class TransaksiPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Admin $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view($user, Transaksi $transaksi): Response|bool
    {
        if ($user instanceof Rekening) {
            return (int) $user->id_rekening === (int) $transaksi->id_rekening;
        }
        return $user instanceof Admin || $user instanceof User_petugas;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User_petugas $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User_petugas $user, Transaksi $transaksi): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User_petugas $user, Transaksi $transaksi): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User_petugas $user, Transaksi $transaksi): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User_petugas $user, Transaksi $transaksi): bool
    {
        return false;
    }
}
