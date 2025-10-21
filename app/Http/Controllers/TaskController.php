<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Services\TaskService;
use App\Services\ProjectService;
use App\Http\Controllers\Controller;

class TaskController extends Controller
{
    protected TaskService $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function index(Request $request)
    {
        $projects = app(ProjectService::class)->getAllProjects();
        $projectId = $request->get('project_id', $projects->first()?->id);
        $tasks = $this->taskService->getTasksByProject($projectId);

        return view('tasks.index', compact('tasks', 'projects', 'projectId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'project_id' => 'required|exists:projects,id',
        ]);

        $this->taskService->createTask($request->only('name', 'project_id'));
        return redirect()->back()->with('success', 'Task created successfully!');
    }

    public function update(Request $request, Task $task)
    {
        $request->validate(['name' => 'required|string']);
        $this->taskService->updateTask($task, $request->only('name'));

        return redirect()->back()->with('success', 'Task updated.');
    }

    public function destroy(Task $task)
    {
        $this->taskService->deleteTask($task);
        return redirect()->back()->with('success', 'Task deleted.');
    }

    public function reorder(Request $request)
    {
        $this->taskService->reorderTasks($request->order);
        return response()->json(['message' => 'Tasks reordered successfully']);
    }
}
