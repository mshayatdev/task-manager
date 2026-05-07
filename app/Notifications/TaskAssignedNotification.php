<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TaskAssignedNotification extends Notification
{
    use Queueable;

    public function __construct(protected Task $task) {}

    public function via(object $notifiable): array
    {
        return ['database']; // database mein save karenge
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id'     => $this->task->id,
            'task_title'  => $this->task->title,
            'priority'    => $this->task->priority,
            'due_date'    => $this->task->due_date,
            'message'     => "Tumhein ek nayi task assign ki gayi hai: {$this->task->title}",
        ];
    }
}