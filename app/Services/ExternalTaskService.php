<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class ExternalTaskService
{
    private string $baseUrl = 'https://jsonplaceholder.typicode.com';

    public function getExternalTasks(): array
    {
        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/todos");

            if ($response->successful()) {
                Log::info('ExternalTaskService: отримано список зовнішніх задач', [
                    'status' => $response->status(),
                ]);

                return [
                    'success' => true,
                    'status' => $response->status(),
                    'data' => $response->json(),
                ];
            }

            if ($response->failed()) {
                Log::error('ExternalTaskService: помилка отримання списку задач', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }

            return [
                'success' => false,
                'status' => $response->status(),
                'error' => 'Не вдалося отримати список зовнішніх задач.',
            ];
        } catch (Throwable $e) {
            Log::error('ExternalTaskService: збій підключення при отриманні списку задач', [
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 500,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function getExternalTaskById(int|string $id): array
    {
        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/todos/{$id}");

            if ($response->successful()) {
                Log::info("ExternalTaskService: отримано зовнішню задачу #{$id}", [
                    'status' => $response->status(),
                ]);

                return [
                    'success' => true,
                    'status' => $response->status(),
                    'data' => $response->json(),
                ];
            }

            if ($response->failed()) {
                Log::error("ExternalTaskService: помилка отримання задачі #{$id}", [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }

            return [
                'success' => false,
                'status' => $response->status(),
                'error' => "Не вдалося отримати задачу #{$id}.",
            ];
        } catch (Throwable $e) {
            Log::error("ExternalTaskService: збій підключення при отриманні задачі #{$id}", [
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 500,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function sendTaskData(array $data): array
    {
        $payload = [
            'title' => $data['title'],
            'completed' => (bool) ($data['completed'] ?? false),
            'userId' => (int) $data['userId'],
        ];

        try {
            $response = Http::timeout(5)->post("{$this->baseUrl}/todos", $payload);

            if ($response->successful()) {
                Log::info('ExternalTaskService: експортовано задачу на зовнішній сервер', [
                    'status' => $response->status(),
                    'payload' => $payload,
                ]);

                return [
                    'success' => true,
                    'status' => $response->status(),
                    'data' => $response->json(),
                ];
            }

            if ($response->failed()) {
                Log::error('ExternalTaskService: помилка експорту задачі', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }

            return [
                'success' => false,
                'status' => $response->status(),
                'error' => 'Не вдалося експортувати задачу.',
            ];
        } catch (Throwable $e) {
            Log::error('ExternalTaskService: збій підключення при експорті задачі', [
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 500,
                'error' => $e->getMessage(),
            ];
        }
    }
}