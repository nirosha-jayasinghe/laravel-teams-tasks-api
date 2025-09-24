<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin','manager','user']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Task $task): bool
    {
        if($user->isAdmin()) return true;
        if($user->isManager()){
            // manager can view tasks assigned to their team
            return $task->assignedTo && $task->assignedTo->team_id === $user->team_id;
        }
        // normal user can view own tasks
        return $task->assigned_to === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // admin and manager can create tasks
        return $user->isAdmin() || $user->isManager();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Task $task): bool
    {
        if($user->isAdmin()) return true;
        if($user->isManager()){
            return $task->assignedTo && $task->assignedTo->team_id === $user->team_id;
        }
        return false;
    }

    public function updateStatus(User $user, Task $task) {
        // only assigned user or admin can update status
        return $user->isAdmin() || ($task->assigned_to === $user->id);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Task $task): bool
    {
        return $user->isAdmin();
    }
}
