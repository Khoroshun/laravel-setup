<?php

namespace App\Http\Controllers;

use App\Events\TaskCreated;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class TaskController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return TaskResource::collection(Task::paginate(10));
    }

    public function store(StoreTaskRequest $request): TaskResource
    {
        $task = Task::create($request->validated());

        TaskCreated::dispatch($task);

        return new TaskResource($task);
    }

    public function show(Request $request, Task $task): TaskResource
    {
        $allowedIncludes = ['project', 'comments'];
        $includes = array_filter(explode(',', (string) $request->query('include')));
        $validIncludes = array_intersect($includes, $allowedIncludes);

        if (!empty($validIncludes)) {
            $task->load($validIncludes);
        }

        return new TaskResource($task);
    }

    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        $task->update($request->validated());

        return new TaskResource($task);
    }

    public function destroy(Task $task): Response
    {
        $task->delete();

        return response()->noContent();
    }
}