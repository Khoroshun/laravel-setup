<?php

namespace App\Console\Commands;

use App\Events\TaskCreated;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Console\Command;

class CreateTaskInteractive extends Command
{
    protected $signature = 'tasks:create-interactive';

    protected $description = 'Інтерактивне створення нового завдання через CLI';

    public function handle(): int
    {
        $title = $this->ask('Введіть назву завдання');
        $description = $this->ask('Введіть опис завдання (необов\'язково)');
        $projectId = $this->ask('Введіть ID проєкту', '1');
        $dueDate = $this->ask('Введіть дедлайн (YYYY-MM-DD, або залиште порожнім)');
        $assignedTo = $this->ask('Введіть ID виконавця (або залиште порожнім)');

        $status = $this->choice(
            'Оберіть статус завдання',
            ['new', 'in_progress', 'done'],
            0
        );

        if (!$this->confirm('Зберегти це завдання?', true)) {
            $this->warn('Створення завдання скасовано.');
            return self::SUCCESS;
        }

        $project = Project::find($projectId);

        if (!$project) {
            $this->warn("Проєкт з ID {$projectId} не знайдено.");
            return self::FAILURE;
        }

        $task = Task::create([
            'title' => $title,
            'description' => $description ?: null,
            'status' => $status,
            'project_id' => $project->id,
            'author_id' => $project->user_id,
            'assigned_to' => $assignedTo ?: null,
            'due_date' => $dueDate ?: null,
        ]);

        TaskCreated::dispatch($task);

        $this->info("Завдання успішно створено! ID: {$task->id}");

        return self::SUCCESS;
    }
}