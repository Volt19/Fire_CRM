<?php

namespace App\Policies;

use App\Models\Meeting;
use App\Models\User;

class MeetingPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Meeting $meeting): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'manager', 'sales']);
    }

    public function update(User $user, Meeting $meeting): bool
    {
        // Allowed if user is Admin/Manager OR the one who created the meeting
        return in_array($user->role, ['admin', 'manager']) || $user->id === $meeting->created_by;
    }

    public function delete(User $user, Meeting $meeting): bool
    {
        return $user->isAdmin() || $user->id === $meeting->created_by;
    }

    public function restore(User $user, Meeting $meeting): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Meeting $meeting): bool
    {
        return $user->isAdmin();
    }
}