<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::factory()->count(3)->create();
        $statuses = ['new', 'in_progress', 'done'];

        foreach ($users as $user) {
            $projects = Project::factory()
                ->count(2)
                ->create([
                    'user_id' => $user->id,
                ]);

            foreach ($projects as $project) {
                for ($i = 0; $i < 5; $i++) {
                    $status = $statuses[$i % count($statuses)];
                    $assignee = $users->random();

                    $task = Task::factory()->create([
                        'project_id' => $project->id,
                        'author_id' => $user->id,
                        'assigned_to' => $assignee->id,
                        'status' => $status,
                    ]);

                    $commentsCount = random_int(2, 3);
                    $commentAuthors = $users->shuffle()->take($commentsCount);

                    foreach ($commentAuthors as $commentAuthor) {
                        Comment::factory()->create([
                            'task_id' => $task->id,
                            'user_id' => $commentAuthor->id,
                        ]);
                    }
                }
            }
        }
    }
}
