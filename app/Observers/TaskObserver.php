<?php

namespace App\Observers;

use App\Models\Task;
use App\Models\ActivityLog;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Support\Facades\Log;

class TaskObserver
{
    public function created(Task $task): void
    {
        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'created',
            'model_type'  => 'Task',
            'model_id'    => $task->id,
            'description' => "Nayi task banayi gayi: {$task->title}",
            'changes'     => $task->toArray(),
        ]);

        if ($task->assigned_to) {
            $task->assignedTo->notify(new TaskAssignedNotification($task));
        }

        Log::info('Task Created', [
            'task_id'     => $task->id,
            'title'       => $task->title,
            'created_by'  => $task->created_by,
            'assigned_to' => $task->assigned_to,
        ]);
    }

    public function updated(Task $task): void
    {
        $changes  = $task->getChanges();
        $original = $task->getOriginal();

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'updated',
            'model_type'  => 'Task',
            'model_id'    => $task->id,
            'description' => "Task update hui: {$task->title}",
            'changes'     => [
                'old' => array_intersect_key($original, $changes),
                'new' => $changes,
            ],
        ]);

        if ($task->wasChanged('assigned_to') && $task->assigned_to) {
            $task->assignedTo->notify(new TaskAssignedNotification($task));
        }

        Log::info('Task Updated', [
            'task_id' => $task->id,
            'changes' => $changes,
        ]);
    }

    public function deleted(Task $task): void
    {
        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'deleted',
            'model_type'  => 'Task',
            'model_id'    => $task->id,
            'description' => "Task delete hui: {$task->title}",
            'changes'     => null,
        ]);

        Log::warning('Task Deleted', [
            'task_id' => $task->id,
            'title'   => $task->title,
        ]);
    }
}