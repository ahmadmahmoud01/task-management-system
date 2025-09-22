<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{

    public function index()
    {
        try {
            $tasks = Task::with('category')->get();
            return TaskResource::collection($tasks);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'error while retrieving tasks',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $task = Task::with('category')->findOrFail($id);
            return new TaskResource($task);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'task not found'
            ], 404);
        }
    }

    public function store(TaskRequest $request)
    {
         try {
            $task = Task::create($request->validated());
            $task->update([
                'image_url' => "https://picsum.photos/seed/task{$task->id}/400/300"
            ]);
            $task->load('category');
            
            return new TaskResource($task);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'error while creating task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function toggle($id)
    {
        try {
            $task = Task::findOrFail($id);
            $task->update(['completed' => !$task->completed]);
            $task->load('category');
            
            return new TaskResource($task);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'task not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'failed to toggle task status',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
