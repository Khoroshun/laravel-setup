<?php

namespace App\Jobs;

use App\Models\Task;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendTelegramNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Task $task)
    {
    }

    public function handle(): void
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $chatId = env('TELEGRAM_CHAT_ID');

        if (!$token || !$chatId) {
            Log::error('SendTelegramNotification: не задано TELEGRAM_BOT_TOKEN або TELEGRAM_CHAT_ID у .env');
            return;
        }

        $assigneeName = $this->task->assignee?->name ?? 'Не призначено';
        $dueDate = $this->task->due_date ? $this->task->due_date->format('Y-m-d H:i') : 'Не вказано';

        $text = "📌 <b>Нове завдання #{$this->task->id}</b>\n"
            . "<b>Назва:</b> {$this->task->title}\n"
            . "<b>Статус:</b> {$this->task->status}\n"
            . "<b>Виконавець:</b> {$assigneeName}\n"
            . "<b>Дедлайн:</b> {$dueDate}";

        try {
            $response = Http::timeout(10)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'HTML',
            ]);

            if ($response->successful()) {
                Log::info("SendTelegramNotification: сповіщення для завдання #{$this->task->id} надіслано в Telegram.");
            } else {
                Log::error("SendTelegramNotification: помилка Telegram API для завдання #{$this->task->id}", [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }
        } catch (Throwable $e) {
            Log::error("SendTelegramNotification: збій підключення до Telegram API", [
                'message' => $e->getMessage(),
            ]);
        }
    }
}