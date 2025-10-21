@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Header: Project Selector + Buttons -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <form method="get" class="d-flex gap-2 align-items-center">
            <select name="project_id" class="form-select project-selector shadow-sm" onchange="this.form.submit()">
                @foreach ($projects as $project)
                    <option value="{{ $project->id }}" @selected($project->id == $projectId)>{{ $project->name }}</option>
                @endforeach
            </select>

            @if($projectId)
                <button type="button" class="btn btn-outline-secondary shadow-sm" data-bs-toggle="modal"
                        data-bs-target="#editProjectModal">
                    ✏️ Edit Project
                </button>
            @endif
        </form>

        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary shadow-sm" data-bs-toggle="collapse" data-bs-target="#newProjectForm">
                + Project
            </button>
            <button class="btn btn-primary shadow-sm" data-bs-toggle="collapse" data-bs-target="#newTaskForm">
                + Task
            </button>
        </div>
    </div>

    <!-- Create Project -->
    <div class="collapse mb-3" id="newProjectForm">
        <div class="card card-body shadow-sm border-0">
            <form method="POST" action="{{ route('projects.store') }}">
                @csrf
                <div class="input-group">
                    <input type="text" name="name" class="form-control" placeholder="Enter project name..." required>
                    <button class="btn btn-success">Create</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Project Modal -->
    @if($projectId)
    <div class="modal fade" id="editProjectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">Edit Project</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Edit Form -->
                <form method="POST" action="{{ route('projects.update', $projectId) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Project Name</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ $projects->firstWhere('id', $projectId)->name ?? '' }}" required>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>

                <!-- Delete Project -->
                <div class="modal-footer border-0">
                    <form method="POST" action="{{ route('projects.destroy', $projectId) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger w-100"
                                onclick="return confirm('Delete project and all its tasks?')">
                            🗑 Delete Project
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Create Task -->
    <div class="collapse mb-4" id="newTaskForm">
        <div class="card card-body shadow-sm border-0">
            <form method="POST" action="{{ route('tasks.store') }}">
                @csrf
                <input type="hidden" name="project_id" value="{{ $projectId }}">
                <div class="input-group">
                    <input type="text" name="name" class="form-control" placeholder="Enter task name..." required>
                    <button class="btn btn-success">Add Task</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Task List -->
    <div class="task-list" x-data="taskList()" x-init="init()">
        @if ($tasks->isEmpty())
            <p class="text-center text-muted py-4">No tasks yet for this project. Add one above!</p>
        @else
            <ul class="list-group list-group-flush shadow-sm rounded">
                @foreach ($tasks as $task)
                    <li class="list-group-item task-card d-flex justify-content-between align-items-center my-1 shadow-sm rounded"
                        draggable="true" data-id="{{ $task->id }}">
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge bg-primary rounded-pill">{{ $task->priority }}</span>
                            <strong>{{ $task->name }}</strong>
                        </div>

                        <div class="d-flex gap-2">
                            <!-- Edit Task Button -->
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal"
                                    data-bs-target="#editTaskModal{{ $task->id }}">✏️</button>

                            <!-- Delete Task -->
                            <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">🗑</button>
                            </form>
                        </div>
                    </li>

                    <!-- Edit Task Modal -->
                    <div class="modal fade" id="editTaskModal{{ $task->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content shadow-lg border-0">
                                <div class="modal-header bg-light">
                                    <h5 class="modal-title">Edit Task</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST" action="{{ route('tasks.update', $task->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <input type="hidden" name="project_id" value="{{ $projectId }}">
                                        <div class="mb-3">
                                            <label class="form-label">Task Name</label>
                                            <input type="text" name="name" class="form-control" value="{{ $task->name }}" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button class="btn btn-primary">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </ul>
        @endif
    </div>
</div>

<!-- Drag & Drop Script -->
<script>
function taskList() {
    return {
        init() {
            const list = this.$root.querySelector('ul');
            if (!list) return;
            let dragging = null;

            list.addEventListener('dragstart', e => {
                dragging = e.target;
                dragging.classList.add('dragging');
            });

            list.addEventListener('dragover', e => {
                e.preventDefault();
                const target = e.target.closest('li');
                if (!target || target === dragging) return;
                const rect = target.getBoundingClientRect();
                const next = (e.clientY - rect.top) / (rect.bottom - rect.top) > 0.5;
                list.insertBefore(dragging, next ? target.nextSibling : target);
            });

            list.addEventListener('drop', async () => {
                dragging.classList.remove('dragging');
                const order = [...list.querySelectorAll('li')].map(li => li.dataset.id);
                await fetch('{{ route('tasks.reorder') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ order }),
                });
            });
        }
    }
}
</script>
@endsection
