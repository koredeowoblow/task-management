<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;

class TaskService
{
    /**
     * Get all tasks for a project ordered by priority.
     */


    public function getTasksByProject(?int $projectId): EloquentCollection
    {
        if (!$projectId) {
            return new EloquentCollection();
        }

        return Task::where('project_id', $projectId)
            ->orderBy('priority')
            ->get();
    }

    /**
     * Create a new task.
     */
    public function createTask(array $data): Task
    {
        $maxPriority = Task::where('project_id', $data['project_id'])->max('priority') ?? 0;

        return Task::create([
            'name' => $data['name'],
            'project_id' => $data['project_id'],
            'priority' => $maxPriority + 1,
        ]);
    }

    /**
     * Update a task.
     */
    public function updateTask(Task $task, array $data): Task
    {
        $task->update([
            'name' => $data['name'],
        ]);

        return $task;
    }

    /**
     * Delete a task.
     */
    public function deleteTask(Task $task): void
    {
        $task->delete();
    }

    /**
     * Reorder tasks by priority.
     */
    public function reorderTasks(array $order): void
    {
        foreach ($order as $index => $id) {
            Task::where('id', $id)->update(['priority' => $index + 1]);
        }
    }
}
