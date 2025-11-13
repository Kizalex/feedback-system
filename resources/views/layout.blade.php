<!DOCTYPE html>
<html>
<head>
    <title>UrbanBites Café</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">UrbanBites</a>

        <!-- Toggler for mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link fw-medium" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium" href="{{ route('about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium" href="{{ route('feedback.create') }}">Feedback</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-warning btn-sm text-dark fw-bold ms-3" href="{{ route('feedback.index') }}">Admin</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

    <div class="content">
        @yield('content')
    </div>
</body>
</html>
