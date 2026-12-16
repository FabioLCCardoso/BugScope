<?php

namespace App\Policies;

use App\Models\Bug;
use App\Models\User;

class BugPolicy
{
    public function view(User $user, Bug $bug): bool
    {
        return $user->can('view', $bug->project);
    }

    public function update(User $user, Bug $bug): bool
    {
        return $this->view($user, $bug);
    }

    public function delete(User $user, Bug $bug): bool
    {
        return $this->view($user, $bug) && ($user->id === $bug->reporter_id || $user->id === $bug->project->owner_id);
    }
}
