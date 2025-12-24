<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;


use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\TaskResource;
use App\Http\Resources\UserResource;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Project::query();
        $users = User::all();



        $sortField = request('sort_field', 'created_at');
        $sortDirection = request('sort_direction', 'desc');

        if (request('name')) {
            $query->where("name", "like", "%" . request("name") . "%");
        }
        if (request('id')) {
            $query->where("id", request("id"));
        }
        if (\request('status')) {
            $query->where('status', request('status'));
        }
        if (\request('created_by')) {
            $query->where('created_by', request('created_by'));
        }
        $projects = $query->orderBy($sortField, $sortDirection)->paginate(10)->onEachSide(1);

        return inertia('Projects/Index', [
            'projects' => ProjectResource::collection($projects),
            'queryParams' => request()->query() ?: null,
            'success' => session('success'),
            'users' => UserResource::collection($users),

        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Projects/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request)
    {
        $data = $request->validationData();
        $image = $data['image'] ?? null;
        if ($image) {
            $data['image_path'] = $image->store('project/' . Str::random(), 'public');
        }
        Project::create($data);
        return to_route('projects.index')->with('success', 'Project was Created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $query = $project->tasks();
        $sortField = request('sort_field', 'created_at');
        $sortDirection = request('sort_direction', 'desc');

        if (request('name')) {
            $query->where("name", "like", "%" . request("name") . "%");
        }
        if (request('id')) {
            $query->where("id", "like", "%" . request("id") . "%");
        }
        if (request('project_name')) {
            $query->whereHas("project", function ($query) {
                $query->where("name", "like", "%" . request("project_name") . "%");
            });
        }
        if (\request('status')) {
            $query->where('status', request('status'));
        }
        if (\request('priority')) {
            $query->where('priority', request('priority'));
        }
        if (\request('created_by')) {
            $query->where('created_by', request('created_by'));
        }
        $users = User::all();
        $tasks = $query->orderBy($sortField, $sortDirection)->paginate(10)->onEachSide(1);
        return inertia('Projects/Show', [
            'project' => ProjectResource::make($project),
            'tasks' => TaskResource::collection($tasks),
            'queryParams' => request()->query() ?: null,
            'users' => UserResource::collection($users),

        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $project = ProjectResource::make($project);
        return inertia('Projects/Edit', [
            'project' => $project
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        $data['updated_by'] = Auth::id();
        if ($image) {
            if ($project->image_path) {
                Storage::disk('public')->deleteDirectory(dirname($project->image_path));
            }
            $data['image_path'] = $image->store('project/' . Str::random(), 'public');
        }
        $project->update($data);
        return to_route('projects.index')->with('success', "Project \"$project->name\" was Updated");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $name = $project->name;
        $project->delete();
        if ($project->image_path) {
            Storage::disk('public')->deleteDirectory(dirname($project->image_path));
        }
        return to_route('projects.index')->with('success', "Project \"$name\" was Deleted");
    }
}
