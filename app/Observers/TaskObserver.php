<?php

namespace App\Observers;

use App\Models\Task;
use Illuminate\Support\Facades\Log;

class TaskObserver
{
    public function created(Task $task): void
    {
        Log::info("TaskObserver: створено нове завдання #{$task->id} — '{$task->title}'.");
    }

    public function updated(Task $task): void
    {
        if ($task->wasChanged('status')) {
            $oldStatus = $task->getOriginal('status');
            $newStatus = $task->status;

            Log::info("TaskObserver: статус завдання #{$task->id} змінено з '{$oldStatus}' на '{$newStatus}'.");
        }
    }

    public function deleted(Task $task): void
    {
        Log::info("TaskObserver: видалено завдання #{$task->id} — '{$task->title}'.");
    }
}