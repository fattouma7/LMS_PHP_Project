<!DOCTYPE html>
<html>
<head>
    <title>My Courses</title>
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

        .course-btn {
            display: block;
            width: 100%;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 10px;
            background-color: #fff;
            border: 1px solid #764ba2;
            color: #764ba2;
            font-weight: bold;
            text-align: left;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            text-decoration: none;
        }

        .course-btn:hover {
            background-color: #764ba2;
            color: #fff;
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
    <h2>My Courses</h2>
    @forelse($courses as $course)
        <a href="{{ route('student.course.detail', $course->cid) }}" class="course-btn">
            {{ $course->cname }}
        </a>
    @empty
        <p>No courses enrolled yet.</p>
    @endforelse
</div>

</body>
</html>
