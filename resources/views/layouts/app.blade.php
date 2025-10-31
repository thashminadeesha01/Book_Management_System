<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Book Management System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Page background */
        body {
            background-color: #f0f4f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Navbar styling */
        .navbar {
            background: #0d6efd; /* Blue background */
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: 700;
            color: #ffffff !important;
        }
        .nav-link {
            font-weight: 500;
            color: #ffffff !important;
            transition: 0.3s;
        }
        .nav-link:hover {
            color: #ffd700 !important; /* Gold on hover */
        }

        /* Main container */
        .container-main {
            background: #d0ebff; /* Light blue background */
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            margin-top: 40px;
            margin-bottom: 40px;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 20px 0;
            color: #555;
            font-size: 14px;
            background: #e9ecef;
            border-top: 1px solid #ccc;
            margin-top: 40px;
            border-radius: 8px 8px 0 0;
        }

        /* Optional: table styling */
        table {
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        th {
            background: #0d6efd;
            color: white;
        }
        td, th {
            padding: 12px 15px;
            text-align: center;
        }

        /* Buttons */
        .btn-primary {
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .btn-danger {
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('books.index') }}">📚 Book Management System</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('books.index') }}">Books</a>
                <a class="nav-link" href="{{ route('members.index') }}">Members</a>
                <a class="nav-link" href="{{ route('issuances.index') }}">Issuances</a>
            </div>
        </div>
    </nav>

    <!-- Main container -->
    <div class="container container-main">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer>
        © {{ date('Y') }} Book Management System | All Rights Reserved
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
