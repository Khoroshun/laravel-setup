<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class GenerateTaskReport extends Command
{
    protected $signature = 'tasks:report {--project_id=}';

    protected $description = 'Генерація звіту по завданнях у табличному вигляді';

    public function handle(): int
    {
        $projectId = $this->option('project_id');

        $query = Task::query();

        if ($projectId !== null && $projectId !== '') {
            $query->where('project_id', $projectId);
        }

        $tasks = $query->get();

        if ($tasks->isEmpty()) {
            $this->warn('Завдань не знайдено.');
            return self::SUCCESS;
        }

        $this->info("Знайдено завдань: {$tasks->count()}");

        $rows = $tasks->map(fn (Task $task) => [
            $task->id,
            $task->title,
            $task->status,
            $task->due_date ? $task->due_date->format('Y-m-d H:i') : '—',
        ])->toArray();

        $this->table(['ID', 'Назва', 'Статус', 'Дедлайн'], $rows);

        return self::SUCCESS;
    }
}
