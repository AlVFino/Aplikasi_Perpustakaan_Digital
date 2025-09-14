<!DOCTYPE html>
<html>
<head>
    <title>Perpus Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<style>
    .navbar-custom {
        background: linear-gradient(135deg, #4b6cb7 0%, #182848 100%);
        border-bottom: 2px solid #c1cc23ff;
        padding: 1rem 2rem;
    }

    .navbar-custom .navbar-brand {
        color: #fff;
        font-weight: 700;
        font-size: 1.5rem;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        transition: color 0.3s ease;
    }

    .navbar-custom .navbar-brand:hover {
        color: #ffd700;
        text-decoration: none;
    }

    .navbar-custom .btn-danger {
        background-color: #e63946;
        border: none;
        font-weight: 600;
        padding: 0.4rem 1.2rem;
        border-radius: 25px;
        box-shadow: 0 4px 8px rgba(230, 57, 70, 0.5);
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    .navbar-custom .btn-danger:hover {
        background-color: #d62828;
        box-shadow: 0 6px 15px rgba(214, 40, 40, 0.7);
    }
</style>

<nav class="navbar navbar-expand-lg navbar-custom px-3">
    <a class="navbar-brand" href="#">Perpus Digital</a>
    <div class="ms-auto">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-danger">Logout</button>
        </form>
    </div>
</nav>


    @yield('content')
</body>
</html>