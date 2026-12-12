<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class ExternalTaskService
{
    private const BASE_URL = 'https://jsonplaceholder.typicode.com';

    public function getExternalTasks(): array
    {
        return $this->request('GET', '/todos');
    }

    public function getExternalTaskById(int $id): array
    {
        return $this->request('GET', "/todos/{$id}");
    }

    public function sendTaskData(array $data): array
    {
        return $this->request('POST', '/todos', [
            'title' => $data['title'],
            'completed' => (bool) ($data['completed'] ?? false),
            'userId' => (int) ($data['userId'] ?? 1),
        ]);
    }

    private function request(string $method, string $path, array $data = []): array
    {
        try {
            $pending = Http::timeout(5)->acceptJson();
            $response = $method === 'POST'
                ? $pending->post(self::BASE_URL.$path, $data)
                : $pending->get(self::BASE_URL.$path);

            if ($response->successful()) {
                Log::info('External task API request succeeded.', [
                    'path' => $path,
                    'status' => $response->status(),
                ]);

                return ['data' => $response->json(), 'status' => $response->status()];
            }

            if ($response->failed()) {
                Log::error('External task API returned an error.', [
                    'path' => $path,
                    'status' => $response->status(),
                ]);

                return ['error' => 'External API request failed.', 'status' => $response->status()];
            }

            Log::warning('External task API returned an unexpected status.', [
                'path' => $path,
                'status' => $response->status(),
            ]);

            return ['error' => 'External API returned an unexpected response.', 'status' => $response->status()];
        } catch (Throwable $exception) {
            Log::error('External task API connection failed.', [
                'path' => $path,
                'message' => $exception->getMessage(),
            ]);

            return ['error' => 'External API connection failed.'];
        }
    }
}
