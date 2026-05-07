<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    // Kya user koi bhi task dekh sakta hai?
    public function view(User $user, Task $task): bool
    {
        // Admin aur Manager sab dekh sakte hain
        if ($user->isAdmin() || $user->isManager()) {
            return true;
        }

        // Normal user sirf apni assigned task dekh sakta hai
        return $task->assigned_to === $user->id;
    }

    // Kya user task create kar sakta hai?
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    // Kya user task update kar sakta hai?
    public function update(User $user, Task $task): bool
    {
        // Admin sab update kar sakta hai
        if ($user->isAdmin()) {
            return true;
        }

        // Manager sirf woh tasks update kar sakta hai jo usne banaye
        if ($user->isManager()) {
            return $task->created_by === $user->id;
        }

        // Normal user sirf apni task ka status update kar sakta hai
        return $task->assigned_to === $user->id;
    }

    // Kya user task delete kar sakta hai?
    public function delete(User $user, Task $task): bool
    {
        return $user->isAdmin();
    }

    // Kya user task kisi ko assign kar sakta hai?
    public function assign(User $user, Task $task): bool
    {
        return $user->isAdmin() || $user->isManager();
    }
}