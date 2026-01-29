<?php

namespace App\Policies;

use App\Models\Deal;
use App\Models\User;

class DealPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Deal $deal): bool
    {
        // Allow viewing for sales, managers, admins
        return in_array($user->role, ['admin', 'manager', 'sales']);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'manager', 'sales']);
    }

    public function update(User $user, Deal $deal): bool
    {
        // Allow if user is Admin/Manager OR the one who created the deal
        return in_array($user->role, ['admin', 'manager']) || $user->id === $deal->created_by;
    }

    public function delete(User $user, Deal $deal): bool
    {
        return $user->isAdmin() || $user->id === $deal->created_by;
    }

    public function restore(User $user, Deal $deal): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Deal $deal): bool
    {
        return $user->isAdmin();
    }
}