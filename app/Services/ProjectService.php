<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;

class ProjectService
{
    /**
     * Get all projects ordered by name.
     */
    public function getAllProjects(): Collection
    {
        return Project::orderBy('name')->get();
    }

    /**
     * Create a new project.
     */
    public function createProject(array $data): Project
    {
        return Project::create([
            'name' => $data['name'],
        ]);
    }

    /**
     * Update an existing project.
     */
    public function updateProject(Project $project, array $data): Project
    {
        $project->update([
            'name' => $data['name'],
        ]);

        return $project;
    }

    /**
     * Delete a project.
     */
    public function deleteProject(Project $project): void
    {
        $project->delete();
    }
}
