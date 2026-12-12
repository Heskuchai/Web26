<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class GenerateTaskReport extends Command
{
    protected $signature = 'tasks:report {--project_id=}';

    protected $description = 'Display tasks, optionally filtered by project';

    public function handle(): int
    {
        $query = Task::query()->orderBy('id');
        $projectId = $this->option('project_id');

        if ($projectId !== null && $projectId !== '') {
            $query->where('project_id', $projectId);
        }

        $tasks = $query->get();

        if ($tasks->isEmpty()) {
            $this->warn('Задачі не знайдено.');

            return self::SUCCESS;
        }

        $this->info('Звіт зі списку задач:');
        $this->table(
            ['ID', 'Назва', 'Статус', 'Дедлайн'],
            $tasks->map(fn (Task $task) => [
                $task->id,
                $task->title,
                $task->status,
                $task->deadline?->format('Y-m-d') ?? '—',
            ])->all(),
        );

        return self::SUCCESS;
    }
}
