<!DOCTYPE html>
<html>

<head>
    <title>Teacher Assignments</title>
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

        .btn-logout {
            background: #1e3c72;
            color: #fff;
        }

        .btn-logout:hover {
            background: #3a5fcd;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            margin-bottom: 15px;
            background-color: #fff;
            padding: 10px;
        }

        .assignment-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .assignment-info {
            flex: 1;
            min-width: 200px;
        }

        input[type="text"],
        input[type="date"],
        select {
            padding: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .btn-action {
            margin-left: 5px;
        }

        form.inline-form {
            display: flex;
            align-items: center;
            gap: 5px;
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
        <h2>Assignments</h2>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @forelse($assignments as $assignment)
        <div class="card">
            <div class="assignment-row">

                <div class="assignment-info">
                    Course: {{ $assignment->course->cname ?? 'Unknown' }} |
                    Due: {{ \Carbon\Carbon::parse($assignment->due_date)->format('d M Y') }}
                </div>

                <form action="{{ route('teacher.assignment.update', $assignment->aid) }}" method="POST" class="inline-form">
                    @csrf
                    @method('PUT')
                    <input type="date" name="due_date" value="{{ $assignment->due_date }}" required>
                    <button class="btn btn-sm btn-warning btn-action">Edit</button>
                </form>

                <form action="{{ route('teacher.assignment.delete', $assignment->aid) }}" method="POST" class="inline-form">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger btn-action">Delete</button>
                </form>
            </div>
        </div>
        @empty
        <div class="card">No assignments yet.</div>
        @endforelse

        <div class="card mt-3">
            <form action="{{ route('teacher.assignment.store') }}" method="POST" class="d-flex gap-2 flex-wrap">
                @csrf
                <select name="cid" required>
                    <option value="">Select Course</option>
                    @foreach(App\Models\Course::where('tid', session('teacher')->tid)->get() as $course)
                    <option value="{{ $course->cid }}">{{ $course->cname }}</option>
                    @endforeach
                </select>
                <input type="date" name="due_date" required>
                <button class="btn btn-sm btn-primary">Add Assignment</button>
            </form>
        </div>

    </div>

</body>

</html>