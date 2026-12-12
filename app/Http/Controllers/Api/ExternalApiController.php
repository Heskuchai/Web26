<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ExternalTaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExternalApiController extends Controller
{
    public function index(ExternalTaskService $service): JsonResponse
    {
        $result = $service->getExternalTasks();

        return response()->json($result, isset($result['error']) ? 502 : 200);
    }

    public function show(int $id, ExternalTaskService $service): JsonResponse
    {
        $result = $service->getExternalTaskById($id);

        return response()->json($result, isset($result['error']) ? 502 : 200);
    }

    public function store(Request $request, ExternalTaskService $service): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'completed' => ['sometimes', 'boolean'],
            'userId' => ['sometimes', 'integer', 'min:1'],
        ]);
        $result = $service->sendTaskData($data);

        return response()->json($result, isset($result['error']) ? 502 : 201);
    }
}
