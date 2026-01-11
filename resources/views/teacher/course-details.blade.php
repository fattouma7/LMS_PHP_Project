<!DOCTYPE html>
<html>

<head>
    <title>{{ $course->cname }} - Lectures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #a1c4fd, #c2e9fb);
            min-height: 100vh;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: bold;
            color: #1e3c72 !important;
        }

        .btn-logout,
        .btn-back {
            background: #1e3c72;
            color: #fff;
        }

        .btn-logout:hover,
        .btn-back:hover {
            background: #3a5fcd;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            margin-bottom: 15px;
            background-color: #fff;
        }

        .section {
            margin-bottom: 20px;
        }

        .item {
            padding: 10px;
            background: #f1f1f1;
            margin-bottom: 8px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        input[type="text"] {
            padding: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .btn-action {
            margin-left: 5px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg px-4">
        <a class="navbar-brand" href="/teacher/dashboard">LMS - Teacher</a>
        <div class="ms-auto">
            <a href="{{ route('logout') }}" class="btn btn-logout">Logout</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>{{ $course->cname }} - Lectures</h2>

        <div class="section">
            @forelse($materials as $material)
            <div class="item">
                <span>{{ $material->title }}</span>
                <div class="d-flex gap-2">
                    <form method="POST" action="{{ route('teacher.material.update', $material->mid) }}">
                        @csrf
                        @method('PUT')
                        <input type="text" name="title" value="{{ $material->title }}" required>
                        <button class="btn btn-sm btn-warning">Edit</button>
                    </form>

                    <form method="POST" action="{{ route('teacher.material.delete', $material->mid) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
            </div>
            @empty
            <div class="item">No lectures added yet.</div>
            @endforelse

            <form method="POST" action="{{ route('teacher.material.add', $course->cid) }}" class="mt-3 d-flex gap-2">
                @csrf
                <input type="text" name="title" placeholder="New Lecture Title" required>
                <button class="btn btn-primary">Add Lecture</button>
            </form>
        </div>


        <a href="{{ route('teacher.courses') }}" class="btn btn-back mt-3">Back to Courses</a>
    </div>

</body>

</html>