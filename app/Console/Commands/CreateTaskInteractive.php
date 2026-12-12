<?php

namespace App\Console\Commands;

use App\Events\TaskCreated;
use App\Models\Task;
use Illuminate\Console\Command;

class CreateTaskInteractive extends Command
{
    protected $signature = 'tasks:create-interactive';

    protected $description = 'Create a task interactively';

    public function handle(): int
    {
        $title = $this->ask('Назва задачі');
        $description = $this->ask('Опис задачі');
        $projectId = $this->ask('ID проєкту (залиште порожнім, якщо без проєкту)');
        $deadline = $this->ask('Дедлайн у форматі YYYY-MM-DD (необов’язково)');
        $assigneeId = $this->ask('ID виконавця (необов’язково)');
        $status = $this->choice('Статус задачі', ['new', 'in_progress', 'done'], 'new');

        if (! $this->confirm('Зберегти задачу?', true)) {
            $this->warn('Створення задачі скасовано.');

            return self::SUCCESS;
        }

        $task = Task::create([
            'title' => $title,
            'description' => $description ?: null,
            'project_id' => $projectId ?: null,
            'deadline' => $deadline ?: null,
            'assigned_to' => $assigneeId ?: null,
            'status' => $status,
        ]);

        TaskCreated::dispatch($task);
        $this->info("Задачу створено. ID: {$task->id}");

        return self::SUCCESS;
    }
}
