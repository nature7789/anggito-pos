<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Anggito POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="d-flex min-vh-100">
        <aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar" aria-labelledby="sidebarLabel">
            <div class="offcanvas-header justify-content-end pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column p-0">
                <div class="sidebar-brand">
                    <div class="brand-logo" id="sidebarLabel">Anggito POS</div>
                    <div class="brand-usaha">Street Coffee Tambak Boyo</div>
                </div>

                <nav class="sidebar-nav flex-grow-1 d-flex flex-column gap-1">
                    @if (auth()->user()?->role === 'admin')
                        <a href="{{ route('dashboard') }}" @class(['nav-item-link', 'active' => request()->routeIs('dashboard')]) @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                            <i class="bi bi-speedometer2"></i>
                            <span>Dashboard</span>
                        </a>
                    @endif
                    <a href="{{ route('transaksi.index') }}" @class(['nav-item-link', 'active' => request()->routeIs('transaksi.*')]) @if (request()->routeIs('transaksi.*')) aria-current="page" @endif>
                        <i class="bi bi-receipt"></i>
                        <span>Transaksi</span>
                    </a>
                    @if (auth()->user()?->role === 'admin')
                        <a href="{{ route('menu.index') }}" @class(['nav-item-link', 'active' => request()->routeIs('menu.*')]) @if (request()->routeIs('menu.*')) aria-current="page" @endif>
                            <i class="bi bi-cup-hot"></i>
                            <span>Kelola Menu</span>
                        </a>
                        <a href="{{ route('laporan.index') }}" @class(['nav-item-link', 'active' => request()->routeIs('laporan.*')]) @if (request()->routeIs('laporan.*')) aria-current="page" @endif>
                            <i class="bi bi-file-earmark-text"></i>
                            <span>Laporan</span>
                        </a>
                    @endif
                </nav>

                @auth
                    <div class="sidebar-profil">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-person-circle"></i>
                            <div class="text-truncate">
                                <div class="fw-semibold text-truncate">{{ auth()->user()->nama_lengkap }}</div>
                                <div class="text-body-secondary text-capitalize">{{ auth()->user()->role }}</div>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="mt-3">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                <i class="bi bi-box-arrow-right me-1"></i>Logout
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </aside>

        <div class="konten flex-grow-1 d-flex flex-column">
            <header class="header-mobile d-lg-none">
                <button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Buka navigasi">
                    <i class="bi bi-list"></i>
                </button>
                <span class="brand-logo">Anggito POS</span>
            </header>

            <main class="flex-grow-1 p-3 p-lg-4">
                @yield('content')
            </main>
        </div>
    </div>

    @if (session('success') || session('error'))
        <div class="toast-container position-fixed top-0 end-0 p-3">
            @if (session('success'))
                <div class="toast toast-sukses" role="status" aria-live="polite" aria-atomic="true" data-bs-delay="3000">
                    <div class="toast-body d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle text-success"></i>
                        <span>{{ session('success') }}</span>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
                    </div>
                </div>
            @endif
            @if (session('error'))
                <div class="toast toast-gagal" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
                    <div class="toast-body d-flex align-items-center gap-2">
                        <i class="bi bi-x-circle text-danger"></i>
                        <span>{{ session('error') }}</span>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        document.querySelectorAll('.toast').forEach(function (el) {
            bootstrap.Toast.getOrCreateInstance(el).show();
        });
    </script>
    @stack('scripts')
</body>
</html>
