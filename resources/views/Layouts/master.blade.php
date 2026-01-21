<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">My Portfolio</a>
            <div>
                <a class="btn btn-outline-light" href="{{ route('home') }}">Trang chủ</a>
                <a class="btn btn-outline-light" href="{{ route('projects') }}">Dự án</a>
                <a class="btn btn-outline-light" href="{{ route('contact') }}">Liên hệ</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <footer class="text-center mt-5 py-3 bg-light">
        <p>Bản quyền © 2026 - Sinh viên thực hiện</p>
    </footer>
</body>
</html>