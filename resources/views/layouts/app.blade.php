<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Monitoring Cuaca')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7fb; }
        .navbar-brand i { color: #0d6efd; }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,.06); border-radius: .75rem; }
        .toast-container { z-index: 1080; }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('weather.index') }}">
            <i class="bi bi-cloud-sun-fill"></i> Monitoring Cuaca
        </a>
        <div class="navbar-nav ms-auto flex-row gap-3 align-items-center">
            <a class="nav-link {{ request()->routeIs('weather.*') ? 'fw-bold text-primary' : '' }}" href="{{ route('weather.index') }}">
                <i class="bi bi-table"></i> Data Cuaca
            </a>
            <a class="nav-link {{ request()->routeIs('profile.*') ? 'fw-bold text-primary' : '' }}" href="{{ route('profile.edit') }}">
                <i class="bi bi-person-circle"></i> Profil
            </a>

            @auth
                <span class="nav-link mb-0">Halo, {{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline mb-0">
                    @csrf
                    <button type="submit" class="nav-link btn btn-link p-0">Logout</button>
                </form>
            @else
                <a class="nav-link" href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </div>
</nav>

    <div class="container pb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Toast global untuk feedback AJAX -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="mainToast" class="toast align-items-center text-white border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body" id="mainToastBody"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Helper global untuk menampilkan toast (dipakai oleh fitur AJAX)
        function showToast(message, isSuccess = true) {
            const toastEl = document.getElementById('mainToast');
            const body = document.getElementById('mainToastBody');
            toastEl.classList.remove('bg-success', 'bg-danger');
            toastEl.classList.add(isSuccess ? 'bg-success' : 'bg-danger');
            body.textContent = message;
            new bootstrap.Toast(toastEl, { delay: 3000 }).show();
        }

        // Token CSRF global untuk semua request AJAX
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;
    </script>
    @stack('scripts')
</body>
</html>
