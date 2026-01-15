<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return false;
    }
    public function view(User $user, Project $project): bool
    {
        return $project->user_id === $user->id;
    }
    public function create(User $user): bool
    {
        return false;
    }
    public function update(User $user, Project $project): bool
    {
        return $project->user_id === $user->id;
    }
    public function delete($user, \App\Models\Project $project): bool
    {
    return $project->user_id === $user->id;
    }
    public function restore(User $user, Project $project): bool
    {
        return false;
    }
    public function forceDelete(User $user, Project $project): bool
    {
        return false;
    }
}
