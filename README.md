````markdown
# Laravel Task Management App

A simple task management web application built with Laravel, allowing users to manage **projects** and **tasks**. Features include creating, editing, deleting, and reordering tasks using drag-and-drop. Implements a **service pattern** for clean code organization.

---

## Features

- Create, edit, and delete projects.
- Create, edit, and delete tasks within projects.
- Reorder tasks with drag-and-drop; priorities update automatically.
- Project selector dropdown to filter tasks.
- Bootstrap 5-based responsive UI.
- Service pattern implementation for better code organization.

---

## Requirements

- PHP 8.2+
- Laravel 12.34+
- MySQL / SQLite / PostgreSQL
- Composer
- Node.js & NPM (for frontend assets)

---

## Installation

1. Clone the repository:

```bash
git clone https://github.com//laravel-task-manager.git
cd laravel-task-manager
````

2. Install dependencies:

```bash
composer install
npm install
npm run dev
```

3. Copy `.env.example` to `.env` and configure your database:

```bash
cp .env.example .env
php artisan key:generate
```

4. Run migrations:

```bash
php artisan migrate
```

5. Serve the application:

```bash
php artisan serve
```

Visit `http://127.0.0.1:8000` in your browser.

---

## Usage

1. **Create a Project**

   * Click `+ Project` to open the form and enter a project name.

2. **Edit or Delete a Project**

   * Use the project selector to choose a project, then click the pencil icon to edit or delete.

3. **Add Tasks**

   * Click `+ Task` to add a task under the selected project.

4. **Edit or Delete Tasks**

   * Click the pencil icon to edit or the trash icon to delete a task.

5. **Reorder Tasks**

   * Drag a task up or down to reorder priorities automatically.

---

## Folder Structure

* `app/Services/` – Contains business logic for tasks and projects.
* `app/Http/Controllers/` – Controllers that call service methods.
* `resources/views/` – Blade templates for tasks and projects.
* `routes/web.php` – Web routes for tasks and projects.

---

## Developer Documentation

### Routes

| Method | URI                   | Controller@Method         | Description                     |
| ------ | --------------------- | ------------------------- | ------------------------------- |
| GET    | `/`                   | TaskController@index      | List tasks for selected project |
| POST   | `/tasks`              | TaskController@store      | Create a task                   |
| PUT    | `/tasks/{task}`       | TaskController@update     | Update a task                   |
| DELETE | `/tasks/{task}`       | TaskController@destroy    | Delete a task                   |
| POST   | `/tasks/reorder`      | TaskController@reorder    | Reorder tasks                   |
| GET    | `/projects`           | ProjectController@index   | List all projects               |
| POST   | `/projects`           | ProjectController@store   | Create a project                |
| PUT    | `/projects/{project}` | ProjectController@update  | Update a project                |
| DELETE | `/projects/{project}` | ProjectController@destroy | Delete a project                |

### Service Methods

**TaskService.php**

```php
public function getTasksByProject(?int $projectId): \Illuminate\Database\Eloquent\Collection
{
    if (!$projectId) return collect(); // Returns empty collection
    return Task::where('project_id', $projectId)
               ->orderBy('priority')
               ->get();
}

public function createTask(array $data): Task
{
    $maxPriority = Task::where('project_id', $data['project_id'])->max('priority') ?? 0;
    return Task::create([
        'name' => $data['name'],
        'project_id' => $data['project_id'],
        'priority' => $maxPriority + 1,
    ]);
}

public function updateTask(Task $task, array $data): Task
{
    $task->update(['name' => $data['name']]);
    return $task;
}

public function deleteTask(Task $task): bool
{
    return $task->delete();
}
```

**ProjectService.php**

```php
public function getAllProjects(): \Illuminate\Database\Eloquent\Collection
{
    return Project::orderBy('name')->get();
}

public function createProject(array $data): Project
{
    return Project::create(['name' => $data['name']]);
}

public function updateProject(Project $project, array $data): Project
{
    $project->update(['name' => $data['name']]);
    return $project;
}

public function deleteProject(Project $project): bool
{
    return $project->delete();
}
```

### Notes

* Always provide `project_id` when creating or fetching tasks to prevent type errors.
* Uses **Eloquent collections** consistently to avoid return type conflicts.
* Frontend drag-and-drop uses Alpine.js and automatically updates task priorities via AJAX.
* Modal forms handle both editing and deletion with confirmation prompts.

---

## Contributing

1. Fork the repository.
2. Create a feature branch.
3. Commit your changes.
4. Push to your branch and create a pull request.

---

## License

MIT License © 2025

```

This file includes:  

- Project overview & setup  
- User instructions (creating projects & tasks)  
- Developer documentation (routes & service methods)  
- Notes on potential issues & best practices  

You can save this as **README.md** in your project root.  

I can also add **screenshots and demo GIF placeholders** if you want a more visual README. Do you want me to do that next?
```
