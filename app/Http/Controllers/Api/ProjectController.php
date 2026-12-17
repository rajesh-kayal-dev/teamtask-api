<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    public function store(Request $req){
        $req->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'status' => 'nullable|string'
        ]);

        $project = Project::create([
            'name' => $req->name,
            'description' => $req->description,
            'status' => $req->status ?? 'pending'
        ]);

        return response()->json([
        'message' => 'Project created successfully',
        'data' => $project
    ], 201);
    }

    public function index()
    {
    $projects = Project::all();

    return response()->json([
        'message' => 'Projects fetched successfully',
        'data' => $projects
    ], 200);
}

public function show($id){
    $project = Project::with('tasks')->find($id);

    if(!$project){
        return response()->json([
            'message' => 'Project not found'

        ], 404);
    }

    return response()->json([
        'message' => 'Project fetched successfully',
        'data' => $project
    ], 200);
}

public function update(Request $req, $id)
{
    $project = Project::find($id);
    if (!$project) {
        return response()->json([
            'message' => 'Project not found'
        ], 404);
    }


    $req->validate([
        'name' => 'sometimes|required|string|max:255',
        'description' => 'sometimes|nullable|string',
        'status' => 'sometimes|required|string'
    ]);

    $project->update($req->only([
        'name',
        'description',
        'status'
    ]));

    return response()->json([
            'message' => 'Project updated successfully',
            'data' => $project
        ], 200);

}
public function destroy($id)
{
    $project = Project::find($id);

    if (!$project) {
        return response()->json([
            'message' => 'Project not found'
        ], 404);
    }

    $project->delete();

    return response()->json([
        'message' => 'Project deleted successfully'
    ], 200);
}
}
