<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Todo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            transition: 0.3s ease;
            background: linear-gradient(135deg, #e0f7fa, #fce4ec);
        }

        .container-box {
            max-width: 650px;
            margin: 70px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transition: 0.3s ease;
        }

        h2 {
            font-weight: bold;
        }

        .info {
            background: #f8f9fa;
            padding: 15px;
            margin-bottom: 12px;
            border-radius: 10px;
            transition: 0.3s ease;
        }

        .label {
            font-weight: 600;
            color: #6c757d;
        }

        .value {
            font-weight: 500;
            color: #212529;
        }

        .btn {
            border-radius: 10px;
            transition: all 0.25s ease;
        }

        .btn-primary {
            background: linear-gradient(45deg, #4facfe, #00f2fe);
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
        }

        .btn-success {
            background: linear-gradient(45deg, #56ab2f, #a8e063);
            border: none;
            color: #fff;
        }

        .btn-success:hover {
            transform: scale(1.05);
        }

        /* DARK MODE */
        body.dark-mode {
            background: #121212;
            color: #e0e0e0;
        }

        .dark-mode .container-box {
            background: #1e1e1e;
            color: #e0e0e0;
        }

        .dark-mode .info {
            background: #2c2c2c;
        }

        .dark-mode .value {
            color: #ffffff;
        }

        .dark-mode .label {
            color: #bbbbbb;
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

<div class="container-box">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>📄 Todo Details</h2>

        <button class="dark-toggle" onclick="toggleDarkMode()">
            🌙 Dark Mode
        </button>
    </div>

    <div class="info">
        <span class="label">ID:</span>
        <span class="value">{{ $todo->id }}</span>
    </div>

    <div class="info">
        <span class="label">Title:</span>
        <span class="value">{{ $todo->title }}</span>
    </div>

    <div class="info">
        <span class="label">Description:</span>
        <span class="value">{{ $todo->description }}</span>
    </div>

    <div class="d-flex gap-2 mt-3">
        <a href="{{ route('todos.index') }}" class="btn btn-primary">⬅ Back</a>
        <a href="{{ route('todos.edit', $todo->id) }}" class="btn btn-success">✏ Edit</a>
    </div>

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