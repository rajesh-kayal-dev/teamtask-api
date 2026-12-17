<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Project;

use App\Http\Resources\TaskResource;

class TaskController extends Controller
{
    public function store(Request $req)
{
    $req->validate([
        'project_id' => 'required|exists:projects,id',
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'status' => 'nullable|string'
    ]);

    $task = Task::create([
        'project_id' => $req->project_id,
        'title' => $req->title,
        'description' => $req->description,
        'status' => $req->status ?? 'pending'
    ]);

    return response()->json([
        'message' => 'Task created successfully',
        'data' => new TaskResource($task->load('project'))
    ], 201);
}

public function index()
{
    $tasks = Task::with('project')->paginate(10);

    return response()->json([
        'message' => 'Tasks fetched successfully',
        'data' => TaskResource::collection($tasks)
    ], 200);
}

public function show($id)
{
    $task = Task::with('project')->find($id);

    if (!$task) {
        return response()->json([
            'message' => 'Task not found'
        ], 404);
    }

    return response()->json([
        'message' => 'Task fetched successfully',
        'data' => new TaskResource($task)
    ], 200);
}

public function update(Request $req, $id)
{
    $task = Task::find($id);

    if (!$task) {
        return response()->json([
            'message' => 'Task not found'
        ], 404);
    }

    $req->validate([
        'project_id' => 'sometimes|required|exists:projects,id',
        'title' => 'sometimes|required|string|max:255',
        'description' => 'sometimes|nullable|string',
        'status' => 'sometimes|required|string'
    ]);

    $task->update($req->only([
        'title',
        'description',
        'status'
    ]));

    return response()->json([
        'message' => 'Task updated successfully',
        'data' => new TaskResource($task->load('project'))
    ], 200);
}

public function destroy($id)
{
    $task = Task::find($id);

    if (!$task) {
        return response()->json([
            'message' => 'Task not found'
        ], 404);
    }

    $task->delete();

    return response()->json([
        'message' => 'Task deleted successfully'
    ], 200);
}
}
