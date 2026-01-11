<!DOCTYPE html>
<html>

<head>
    <title>Teacher Courses</title>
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

        .card {
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            margin-bottom: 15px;
            background-color: #fff;
        }

        .btn-courses {
            background: #1e3c72;
            color: #fff;
        }

        .btn-courses:hover {
            background: #3a5fcd;
        }

        .btn-logout {
            background: #1e3c72;
            color: #fff;
        }

        .btn-logout:hover {
            background: #3a5fcd;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light px-4">
        <a class="navbar-brand" href="/teacher/dashboard">LMS - Teacher</a>
        <div class="ms-auto">
            <a href="{{ route('logout') }}" class="btn btn-logout">Logout</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>My Courses</h2>

        @forelse($courses as $course)
        <div class="card p-3">
            <h5>{{ $course->cname }}</h5>
            <p>{{ $course->description }}</p>
            <a href="{{ route('teacher.course.details', $course->cid) }}" class="btn btn-courses">View Lectures</a>
        </div>
        @empty
        <p>No courses found.</p>
        @endforelse
    </div>

</body>

</html>