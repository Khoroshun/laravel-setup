<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use App\Jobs\SendTelegramNotification;
use Illuminate\Support\Facades\Log;

class NotifyAssignee
{
    public function handle(TaskCreated $event): void
    {
        $task = $event->task;

        if ($task->assigned_to) {
            Log::info("NotifyAssignee: завдання #{$task->id} ('{$task->title}') призначено користувачеві з ID {$task->assigned_to}.");
        }

        SendTelegramNotification::dispatch($task);
    }
}