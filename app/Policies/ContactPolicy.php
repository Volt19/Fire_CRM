<?php

namespace App\Policies;

use App\Models\Contact;
use App\Models\User;

class ContactPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Contact $contact): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'manager', 'sales']);
    }

    public function update(User $user, Contact $contact): bool
    {
        return in_array($user->role, ['admin', 'manager', 'sales']);
    }

    public function delete(User $user, Contact $contact): bool
    {
        return in_array($user->role, ['admin', 'manager']);
    }

    public function restore(User $user, Contact $contact): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Contact $contact): bool
    {
        return $user->isAdmin();
    }
}