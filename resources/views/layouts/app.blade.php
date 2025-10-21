<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Task Manager</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="//unpkg.com/alpinejs" defer></script>

    <style>
        body {
            background: #f8f9fa;
        }

        .task-card {
            transition: all 0.25s ease-in-out;
            border-radius: 10px;
            cursor: grab;
        }

        .task-card:hover {
            background: #f1f3f5;
            transform: translateY(-2px);
        }

        .dragging {
            opacity: 0.5;
            transform: scale(1.03);
        }

        .project-selector {
            max-width: 250px;
        }

        .task-list {
            background: white;
            border-radius: 10px;
            padding: 1rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .header {
            background: linear-gradient(90deg, #0d6efd, #6610f2);
            color: white;
            padding: 2rem 0;
            border-bottom-left-radius: 40px;
            border-bottom-right-radius: 40px;
            margin-bottom: 2rem;
        }

        .header h1 {
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="header text-center shadow-sm">
        <h1>Task Manager</h1>
        <p class="mb-0">Organize your tasks beautifully</p>
    </div>

    <div class="container">
        @yield('content')
    </div>

    {{-- Toast Notification --}}
    @if (session('success'))
        <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
            <div id="successToast" class="toast align-items-center text-bg-success border-0 shadow" role="alert"
                aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toastEl = document.getElementById('successToast');
            if (toastEl) {
                const toast = new bootstrap.Toast(toastEl, {
                    delay: 3000
                });
                toast.show();
            }
        });
    </script>
</body>

</html>
