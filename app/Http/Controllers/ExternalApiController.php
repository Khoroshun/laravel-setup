<?php

namespace App\Http\Controllers;

use App\Services\ExternalTaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExternalApiController extends Controller
{
    public function index(ExternalTaskService $service): JsonResponse
    {
        $result = $service->getExternalTasks();

        return response()->json($result, $result['status']);
    }

    public function show(int $id, ExternalTaskService $service): JsonResponse
    {
        $result = $service->getExternalTaskById($id);

        return response()->json($result, $result['status']);
    }

    public function store(Request $request, ExternalTaskService $service): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'completed' => ['sometimes', 'boolean'],
            'userId' => ['required', 'integer'],
        ]);

        $result = $service->sendTaskData($validated);

        return response()->json($result, $result['status']);
    }
}