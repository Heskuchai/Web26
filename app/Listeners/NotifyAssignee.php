<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use Illuminate\Support\Facades\Log;

class NotifyAssignee
{
    public function handle(TaskCreated $event): void
    {
        if ($event->task->assigned_to) {
            Log::info('Task assigned to user.', [
                'task_id' => $event->task->id,
                'assigned_to' => $event->task->assigned_to,
                'title' => $event->task->title,
            ]);
        }
    }
}
