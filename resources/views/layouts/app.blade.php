<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Laravel 12 - Learn CRUD (Read) with Eloquent' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar {
        background: linear-gradient(135deg, #1e88e5, #1976d2);
        padding: 15px 0;
    }

    .navbar .nav-link {
        color: white !important;
        font-weight: 500;
        margin: 0 15px;
        transition: opacity 0.3s;
    }

    .navbar .nav-link:hover {
        opacity: 0.8;
    }

    .sidebar {
        background-color: white;
        border-radius: 8px;
        padding: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        height: fit-content;
    }

    .sidebar h3 {
        color: #1976d2;
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .sidebar ul {
        list-style: none;
        padding: 0;
    }

    .sidebar ul li {
        margin-bottom: 10px;
    }

    .sidebar ul li a {
        color: #1976d2;
        text-decoration: none;
        font-weight: 500;
    }

    .sidebar ul li a:hover {
        text-decoration: underline;
    }
    .footer {
        background: linear-gradient(135deg, #1976d2, #1565c0);
        color: white;
        text-align: center;
        padding: 20px 0;
        margin-top: 50px;
    }
    </style>

    @yield('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <div class="navbar-nav mx-auto">
                <a class="nav-link" href="{{ url('home') }}">Home</a>
                <a class="nav-link" href="{{ url('about') }}">About</a>
                <a class="nav-link" href="{{ url('services') }}">Services</a>
                <a class="nav-link" href="{{ url('contact') }}">Contact</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="nav-link" style="background: none; border: none; color: inherit; text-decoration: none; cursor: pointer;">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="sidebar">
                    <h3>Sidebar</h3>
                    <ul>
                        <li><a href="{{ url('/student') }}" class="link-1">Students</a></li>
                        @can('teachers')
                            <li><a href="{{ url('/teacher') }}" class="link-2">Teachers</a></li>
                        @endcan
                        <li><a href="#" class="link-3">Users</a></li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
               @yield('content')
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p class="mb-0">© 2025 My Website. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
