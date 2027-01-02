<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') — Éclat Laundry</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/iconly/bold.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/app.css') }}">
    <style>
        :root {
            --admin-dark: #1E293B;
            --admin-dark-hover: #293548;
            --admin-pink: #F45B84;
            --admin-pink-hover: #E04871;
            --admin-bg: #F1F5F9;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--admin-bg);
            color: #1E293B;
        }
        .sidebar-wrapper {
            background-color: var(--admin-dark) !important;
            border-right: none;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: left 0.3s ease;
        }
        .sidebar-brand-box {
            padding: 2rem 1.5rem 1.25rem;
            text-align: center;
        }
        .brand-circle {
            width: 56px;
            height: 56px;
            background-color: var(--admin-pink);
            color: #FFFFFF;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            line-height: 1;
            margin-bottom: 0.75rem;
            box-shadow: 0 6px 16px rgba(244, 91, 132, 0.35);
        }
        .brand-circle i {
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            margin: 0 !important;
        }
        .sidebar-wrapper .menu {
            padding: 0 1.1rem;
            margin-top: 0.5rem;
        }
        .sidebar-wrapper .menu .sidebar-item {
            margin-bottom: 0.35rem;
        }
        .sidebar-wrapper .menu .sidebar-link {
            color: #CBD5E1 !important;
            border-radius: 10px;
            padding: 0.72rem 1rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            transition: all 0.2s ease;
        }
        .sidebar-wrapper .menu .sidebar-link i {
            color: #94A3B8 !important;
            font-size: 1.1rem;
            width: 1.35rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.75rem;
        }
        .sidebar-wrapper .menu .sidebar-link span:not(.badge) {
            margin-left: 0 !important;
        }
        .sidebar-wrapper .menu .sidebar-link:hover {
            background-color: var(--admin-dark-hover) !important;
            color: #FFFFFF !important;
        }
        .sidebar-wrapper .menu .sidebar-link:hover i {
            color: #FFFFFF !important;
        }
        .sidebar-wrapper .menu .sidebar-item.active > .sidebar-link {
            background-color: var(--admin-pink) !important;
            color: #FFFFFF !important;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(244, 91, 132, 0.3);
        }
        .sidebar-wrapper .menu .sidebar-item.active > .sidebar-link i {
            color: #FFFFFF !important;
        }
        #main {
            padding: 0 !important;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }
        /* Toggle sidebar di layar desktop */
        @media (min-width: 1200px) {
            body.sidebar-collapsed #sidebar .sidebar-wrapper {
                left: -300px !important;
            }
            body.sidebar-collapsed #main {
                margin-left: 0 !important;
            }
        }
        .admin-topbar {
            background-color: var(--admin-dark);
            color: #FFFFFF;
            padding: 1.15rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        /* Tombol Hamburger Profesional (3 garis animasi) */
        .btn-hamburger {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background-color: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 0;
            cursor: pointer;
            transition: all 0.25s ease;
            flex-shrink: 0;
        }
        .btn-hamburger:hover {
            background-color: var(--admin-pink);
            border-color: var(--admin-pink);
        }
        .btn-hamburger .bar {
            display: block;
            width: 18px;
            height: 2px;
            background-color: #FFFFFF;
            border-radius: 99px;
            transition: all 0.25s ease;
        }
        /* Saat sidebar TERTUTUP di desktop, garis tetap rapi 3 baris */
        body.sidebar-collapsed .btn-hamburger .bar:nth-child(1) { transform: none; }
        body.sidebar-collapsed .btn-hamburger .bar:nth-child(2) { opacity: 1; transform: none; }
        body.sidebar-collapsed .btn-hamburger .bar:nth-child(3) { transform: none; }

        /* Saat sidebar TERBUKA di desktop, animasi jadi ikon panah kiri minimalis */
        @media (min-width: 1200px) {
            body:not(.sidebar-collapsed) .btn-hamburger.is-desktop .bar:nth-child(1) {
                width: 12px;
                transform: translate(-3px, 2px) rotate(-40deg);
            }
            body:not(.sidebar-collapsed) .btn-hamburger.is-desktop .bar:nth-child(2) {
                width: 18px;
            }
            body:not(.sidebar-collapsed) .btn-hamburger.is-desktop .bar:nth-child(3) {
                width: 12px;
                transform: translate(-3px, -2px) rotate(40deg);
            }
        }
        .admin-content-area {
            padding: 1.75rem 2rem;
            flex-grow: 1;
        }
        .bg-admin-pink { background-color: var(--admin-pink) !important; color: #FFFFFF !important; }
        .text-admin-pink { color: var(--admin-pink) !important; }
        .btn-admin-pink {
            background-color: var(--admin-pink);
            border-color: var(--admin-pink);
            color: #FFFFFF;
            font-weight: 600;
        }
        .btn-admin-pink:hover {
            background-color: var(--admin-pink-hover);
            border-color: var(--admin-pink-hover);
            color: #FFFFFF;
        }
        .stat-icon-box,
        .stats-icon {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background-color: var(--admin-pink);
            color: #FFFFFF;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 1.5rem;
            line-height: 1 !important;
            flex-shrink: 0;
        }
        .stat-icon-box i,
        .stats-icon i {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            line-height: 1 !important;
            margin: 0 !important;
            padding: 0 !important;
            transform: none !important;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div id="app">
        <!-- Dark Navy Sidebar -->
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
                <div>
                    <div class="sidebar-brand-box position-relative">
                        <a href="#" class="sidebar-hide d-xl-none d-block text-white position-absolute top-0 end-0 m-3">
                            <i class="bi bi-x fs-4"></i>
                        </a>
                        <div class="brand-circle">
                            <i class="bi bi-stars"></i>
                        </div>
                        <h5 class="text-white fw-bold mb-0">Éclat Laundry</h5>
                        <small class="text-secondary" style="font-size: 12px;">Panel Admin</small>
                    </div>
                    <div class="sidebar-menu">
                        <ul class="menu">
                            <li class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                                    <i class="bi bi-grid-fill"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.pesanan.index') }}" class="sidebar-link justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-bag-fill"></i>
                                        <span>Pesanan</span>
                                    </div>
                                    @php
                                        $notifMenunggu = \App\Models\Pesanan::where('status_pesanan', 'menunggu')->count();
                                    @endphp
                                    @if($notifMenunggu > 0)
                                        <span class="badge rounded-circle bg-admin-pink d-flex align-items-center justify-content-center" style="width: 22px; height: 22px; font-size: 11px;">
                                            {{ $notifMenunggu }}
                                        </span>
                                    @endif
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.layanan.index') }}" class="sidebar-link">
                                    <i class="bi bi-tools"></i>
                                    <span>Layanan</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('admin.voucher.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.voucher.index') }}" class="sidebar-link">
                                    <i class="bi bi-ticket-perforated-fill"></i>
                                    <span>Voucher</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.pembayaran.index') }}" class="sidebar-link">
                                    <i class="bi bi-credit-card-fill"></i>
                                    <span>Pembayaran</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.pelanggan.index') }}" class="sidebar-link">
                                    <i class="bi bi-people-fill"></i>
                                    <span>Pelanggan</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.laporan.index') }}" class="sidebar-link">
                                    <i class="bi bi-file-earmark-text-fill"></i>
                                    <span>Laporan</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}">
                                <a href="{{ Route::has('admin.pengaturan.index') ? route('admin.pengaturan.index') : '#' }}" class="sidebar-link">
                                    <i class="bi bi-gear-fill"></i>
                                    <span>Pengaturan</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- Tombol Logout Pink di Bawah -->
                <div class="p-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-admin-pink w-100 py-2 rounded-3">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <!-- Main Content -->
        <div id="main">
            <!-- Topbar Dark Navy -->
            <header class="admin-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" id="desktopBurgerBtn" class="btn-hamburger is-desktop d-none d-xl-inline-flex" aria-label="Toggle Sidebar" title="Tutup / Buka Sidebar">
                        <span class="bar"></span>
                        <span class="bar"></span>
                        <span class="bar"></span>
                    </button>
                    <a href="#" class="burger-btn btn-hamburger d-inline-flex d-xl-none" aria-label="Menu" title="Menu">
                        <span class="bar"></span>
                        <span class="bar"></span>
                        <span class="bar"></span>
                    </a>
                    <h4 class="text-white fw-bold mb-0">@yield('page-title', 'Dashboard Admin')</h4>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle" id="adminProfileDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="color: #FFFFFF;">
                            <div class="rounded-circle bg-admin-pink d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px;">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            </div>
                            <span class="small fw-semibold text-white d-none d-sm-inline">{{ auth()->user()->name ?? 'Admin' }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-3" aria-labelledby="adminProfileDropdown" style="min-width: 220px;">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-bold text-dark">{{ auth()->user()->name ?? 'Admin' }}</div>
                                <small class="text-muted d-block">{{ auth()->user()->email ?? '-' }}</small>
                                <span class="badge bg-admin-pink mt-1" style="font-size: 10px;">
                                    {{ strtoupper(auth()->user()->role ?? 'ADMIN') }}
                                </span>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="#" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                    <i class="bi bi-person-gear text-secondary"></i>
                                    <span>Edit Profil</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 text-secondary"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger fw-semibold d-flex align-items-center gap-2">
                                        <i class="bi bi-box-arrow-right"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>
            <!-- Area Konten -->
            <div class="admin-content-area">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Modal Edit Profil Admin -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <form action="{{ route('admin.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold" id="editProfileModalLabel">Edit Profil Admin</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Nama Admin</label>
                            <input type="text" name="name" class="form-control rounded-3" value="{{ auth()->user()->name ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Email</label>
                            <input type="email" name="email" class="form-control rounded-3" value="{{ auth()->user()->email ?? '' }}" required>
                        </div>
                        <hr class="my-3">
                        <small class="text-muted d-block mb-2">Kosongkan password jika tidak ingin mengganti.</small>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Password Baru</label>
                            <input type="password" name="password" class="form-control rounded-3" placeholder="Minimal 6 karakter">
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control rounded-3" placeholder="Ulangi password baru">
                        </div>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-admin-pink rounded-3">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('admin/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/main.js') }}"></script>
    <script>
        const desktopBurgerBtn = document.getElementById('desktopBurgerBtn');
        // Ingat posisi sidebar terakhir (terbuka / tertutup)
        if (localStorage.getItem('sidebar_collapsed') === 'true') {
            document.body.classList.add('sidebar-collapsed');
        }
        if (desktopBurgerBtn) {
            desktopBurgerBtn.addEventListener('click', () => {
                document.body.classList.toggle('sidebar-collapsed');
                localStorage.setItem(
                    'sidebar_collapsed',
                    document.body.classList.contains('sidebar-collapsed')
                );
            });
        }
    </script>
    @stack('scripts')
</body>
</html>8