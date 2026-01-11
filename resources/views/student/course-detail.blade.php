<!DOCTYPE html>
<html>
<head>
    <title>{{ $course->cname }} - Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f6d365, #fda085);
            min-height: 100vh;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: bold;
            color: #764ba2 !important;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
            margin-bottom: 20px;
            background-color: #fff;
        }

        .btn-back {
            background: #764ba2;
            color: #fff;
        }

        .btn-back:hover {
            background: #667eea;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .section-title {
            margin-bottom: 10px;
            color: #333;
        }

        .item {
            padding: 10px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light px-4">
    <a class="navbar-brand" href="{{ route('student.dashboard') }}">LMS - Student</a>
    <div class="ms-auto">
        <a href="{{ route('logout') }}" class="btn btn-back">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    <h2>{{ $course->cname }}</h2>
    <p>{{ $course->description }}</p>

    <div class="section">
        <h4 class="section-title">Materials</h4>
        @forelse($materials as $material)
            <div class="item">{{ $material->title }}</div>
        @empty
            <div class="item">No materials yet.</div>
        @endforelse
    </div>

    <div class="section">
        <h4 class="section-title">Assignments</h4>
        @forelse($assignments as $assignment)
            <div class="item">
                <strong>{{ $assignment->aid }}</strong> - Due: {{ $assignment->due_date }}
            </div>
        @empty
            <div class="item">No assignments yet.</div>
        @endforelse
    </div>

    <a href="{{ route('student.courses') }}" class="btn btn-back mt-3">Back to Courses</a>
</div>

</body>
</html>
