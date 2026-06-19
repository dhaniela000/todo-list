<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Todo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            transition: 0.3s ease;
            background: linear-gradient(135deg, #e0f7fa, #fce4ec);
        }

        .container {
            max-width: 600px;
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transition: 0.3s ease;
        }

        h1 {
            font-weight: bold;
            margin-bottom: 20px;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px;
        }

        .btn {
            border-radius: 10px;
            font-weight: 500;
            transition: 0.25s ease;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(45deg, #4facfe, #00f2fe);
            color: #fff;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
        }

        .btn-secondary {
            border-radius: 10px;
        }

        body.dark-mode {
            background: #121212;
            color: #e0e0e0;
        }

        .dark-mode .container {
            background: #1e1e1e;
            color: #e0e0e0;
        }

        .dark-mode .form-control {
            background: #2c2c2c;
            color: #fff;
            border: 1px solid #444;
        }

        .dark-mode .form-control::placeholder {
            color: #aaa;
        }

        .dark-toggle {
            cursor: pointer;
            padding: 8px 16px;
            border-radius: 25px;
            border: none;
            font-weight: 500;
            background: #2c2c2c;
            color: #fff;
            transition: 0.3s ease;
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
        <h1>✏️ Edit Todo</h1>

        <button class="dark-toggle" onclick="toggleDarkMode()">
            🌙 Dark Mode
        </button>
    </div>

    <form action="{{ route('todos.update', $todo->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $todo->title }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" required>{{ $todo->description }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="completed" class="form-control">
                <option value="0" {{ !$todo->completed ? 'selected' : '' }}>Pending</option>
                <option value="1" {{ $todo->completed ? 'selected' : '' }}>Completed</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary w-100">Update Todo</button>
        <a href="{{ route('todos.index') }}" class="btn btn-secondary w-100 mt-2">Back</a>
    </form>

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