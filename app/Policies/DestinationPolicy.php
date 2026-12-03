<?php

namespace App\Policies;

use App\Models\Destination;
use App\Models\User;

class DestinationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'pengelola']);
    }

    public function view(User $user, Destination $destination): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('pengelola') && (int) $destination->manager_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'pengelola']);
    }

    public function update(User $user, Destination $destination): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('pengelola') && (int) $destination->manager_id === (int) $user->id;
    }

    public function delete(User $user, Destination $destination): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('pengelola') && (int) $destination->manager_id === (int) $user->id;
    }
}
