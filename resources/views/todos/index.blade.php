<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            transition: 0.3s ease;
            background: linear-gradient(135deg, #e0f7fa, #fce4ec);
        }

        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transition: 0.3s ease;
        }

        h1 {
            font-weight: bold;
        }

        .btn {
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.25s ease;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(45deg, #4facfe, #00f2fe);
            color: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.25);
        }

        .btn-info {
            background: linear-gradient(45deg, #2193b0, #6dd5ed);
            color: #fff;
        }

        .btn-info:hover {
            transform: scale(1.05);
        }

        .btn-warning {
            background: linear-gradient(45deg, #f7971e, #ffd200);
            color: #000;
        }

        .btn-warning:hover {
            transform: scale(1.05);
        }

        .btn-danger {
            background: linear-gradient(45deg, #ff416c, #ff4b2b);
            color: #fff;
        }

        .btn-danger:hover {
            transform: scale(1.05);
        }

        body.dark-mode {
            background: #121212;
            color: #e0e0e0;
        }

        .dark-mode .container {
            background: #1e1e1e;
            color: #e0e0e0;
        }

        .dark-mode table {
            border-collapse: separate;
            border-spacing: 0 10px;
            color: #e0e0e0;
            width: 100%;
        }

        .dark-mode thead th {
            background: #2c2c2c;
            color: #ffffff;
            border: none;
            padding: 14px;
        }

        .dark-mode tbody tr {
            background: #2c2c2c;
            box-shadow: 0 4px 10px rgba(0,0,0,0.5);
            transition: 0.25s ease;
        }

        .dark-mode tbody tr:hover {
            transform: translateY(-3px);
            background: #3a3a3a;
            box-shadow: 0 10px 20px rgba(0,0,0,0.7);
        }

        .dark-mode tbody td {
            background: #2c2c2c;
            border: none !important;
            padding: 14px;
            color: #ffffff;
            vertical-align: middle;
        }

        .dark-mode tbody td:nth-child(1) {
            color: #00f2fe;
            font-weight: bold;
        }

        .dark-mode tbody td:nth-child(2) {
            color: #ffffff;
            font-weight: 600;
        }

        .dark-mode tbody td:nth-child(3) {
            color: #e0e0e0;
        }

        .dark-mode .btn-primary {
            box-shadow: 0 4px 12px rgba(0,255,255,0.2);
        }

        .dark-mode .btn-info,
        .dark-mode .btn-warning,
        .dark-mode .btn-danger {
            filter: brightness(1.1);
        }

        .dark-toggle {
            cursor: pointer;
            padding: 8px 16px;
            border-radius: 25px;
            border: none;
            font-weight: 500;
            transition: 0.3s ease;
            background: #2c2c2c;
            color: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .dark-mode .dark-toggle {
            background: #f1f1f1;
            color: #000;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>✨ Todo List</h1>

        <button class="dark-toggle" onclick="toggleDarkMode()">
            🌙 Dark Mode
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="text-end mb-3">
        <a href="{{ route('todos.create') }}" class="btn btn-primary">
            + Add New Todo
        </a>
    </div>

    <table class="table table-bordered text-center align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        @forelse($todos as $todo)
            <tr>
                <td>{{ $todo->id }}</td>
                <td class="fw-bold">{{ $todo->title }}</td>
                <td>{{ $todo->description }}</td>

                <td>
                    @if($todo->completed)
                        <span class="badge bg-success">Completed</span>
                    @else
                        <span class="badge bg-warning text-dark">Pending</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('todos.show', $todo->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('todos.edit', $todo->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this task?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No todos found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

</div>

<script>
    if (localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark-mode");
    }

    function toggleDarkMode() {
        document.body.classList.toggle("dark-mode");

        if (document.body.classList.contains("dark-mode")) {
            localStorage.setItem("theme", "dark");
        } else {
            localStorage.setItem("theme", "light");
        }
    }
</script>

</body>
</html>