<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

class NotePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Note $note): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'manager', 'sales']);
    }

    public function update(User $user, Note $note): bool
    {
        // Allowed if user is Admin OR the author of the note
        return $user->isAdmin() || $user->id === $note->author_id;
    }

    public function delete(User $user, Note $note): bool
    {
        return $user->isAdmin() || $user->id === $note->author_id;
    }

    public function restore(User $user, Note $note): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Note $note): bool
    {
        return $user->isAdmin();
    }
}