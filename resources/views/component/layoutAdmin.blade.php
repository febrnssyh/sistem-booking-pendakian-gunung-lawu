<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel') - Gunung Lawu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/logo2.png') }}" type="image/png">

    <!-- Typography: Plus Jakarta Sans (UI/Headings) + Inter (Body/Tables) + JetBrains Mono (IDs/Metrics) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/admin-alpine.css') }}" rel="stylesheet">

    @stack('styles')
</head>

<body class="lawu-admin">
    @php
        $adminName = Auth::guard('admin')->user()->name ?? 'Administrator';
        $adminInitial = strtoupper(substr($adminName, 0, 2));
    @endphp

    <!-- Mobile Header -->
    <header class="mobile-header">
        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('assets/images/logo2.png') }}" alt="Logo Gunung Lawu" class="sidebar-logo" width="36" height="36" style="width: 36px; height: 36px;">
            <div class="lh-sm">
                <div class="sidebar-brand-title" style="font-size: 0.9rem;">Gunung Lawu</div>
                <div class="sidebar-brand-sub" style="font-size: 0.7rem;">Cemoro Kandang Ops</div>
            </div>
        </div>
        <button type="button" class="mobile-menu-btn" id="sidebar-toggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="admin-sidebar">
            <i class="bi bi-list fs-4" aria-hidden="true"></i>
        </button>
    </header>

    <div class="sidebar-overlay" id="sidebar-overlay" aria-hidden="true"></div>

    <div class="d-flex">
        <!-- Sidebar Navigation -->
        <aside class="sidebar" id="admin-sidebar" aria-label="Navigasi Admin">
            <div class="sidebar-top">
                <div class="sidebar-header">
                    <img src="{{ asset('assets/images/logo2.png') }}" alt="Logo Gunung Lawu" class="sidebar-logo" width="40" height="40">
                    <div>
                        <div class="sidebar-brand-title">Gunung Lawu</div>
                        <div class="sidebar-brand-sub">Via Cemoro Kandang</div>
                    </div>
                </div>

                <nav class="sidebar-nav">
                    <div class="sidebar-section-label">Operasional Basecamp</div>

                    <a href="{{ route('admin.dashboard') }}"
                        class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                        @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                        <i class="bi bi-grid-1x2-fill" aria-hidden="true"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.daftarMember') }}"
                        class="sidebar-link {{ request()->routeIs('admin.daftarMember') || request()->routeIs('admin.editMember') ? 'active' : '' }}"
                        @if(request()->routeIs('admin.daftarMember') || request()->routeIs('admin.editMember')) aria-current="page" @endif>
                        <i class="bi bi-people-fill" aria-hidden="true"></i>
                        <span>Data Pendaki</span>
                    </a>

                    <a href="{{ route('admin.pendaftar') }}"
                        class="sidebar-link {{ request()->routeIs('admin.pendaftar*') ? 'active' : '' }}"
                        @if(request()->routeIs('admin.pendaftar*')) aria-current="page" @endif>
                        <i class="bi bi-clipboard2-check-fill" aria-hidden="true"></i>
                        <span>Data Pendaftaran</span>
                    </a>

                    <div class="sidebar-section-label mt-2">Publikasi</div>

                    <a href="{{ route('admin.news.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.news.*') ? 'active' : '' }}"
                        @if(request()->routeIs('admin.news.*')) aria-current="page" @endif>
                        <i class="bi bi-newspaper" aria-hidden="true"></i>
                        <span>Kelola Berita</span>
                    </a>

                    <div class="sidebar-divider"></div>

                    <button type="button"
                        onclick="document.getElementById('logout-form').submit();"
                        class="sidebar-link sidebar-logout-btn">
                        <i class="bi bi-box-arrow-left" aria-hidden="true"></i>
                        <span>Keluar</span>
                    </button>
                </nav>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>

            <div class="admin-info">
                <div class="admin-profile-row">
                    <div class="admin-avatar" aria-hidden="true">{{ $adminInitial }}</div>
                    <div class="min-w-0">
                        <div class="admin-name text-truncate">{{ $adminName }}</div>
                        <div class="admin-role">Petugas Basecamp</div>
                    </div>
                </div>
                <div id="current-time" class="admin-clock" aria-live="off">
                    <i class="bi bi-clock" aria-hidden="true"></i>
                    <span>WIB --:--:--</span>
                </div>
            </div>
        </aside>

        <!-- Main Workspace -->
        <main class="content">
            <div class="lawu-container">
                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" defer></script>

    @stack('scripts')

    <script>
        // Real-time WIB clock
        function updateTime() {
            const el = document.getElementById('current-time');
            if (!el) return;
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            el.innerHTML = `<i class="bi bi-clock" aria-hidden="true"></i><span>WIB ${timeStr}</span>`;
        }
        setInterval(updateTime, 1000);
        updateTime();

        // Accessible Mobile Sidebar Drawer
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebar = document.querySelector('.sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

        function setSidebarOpen(isOpen) {
            if (!sidebar || !sidebarOverlay || !sidebarToggle) return;
            sidebar.classList.toggle('show', isOpen);
            sidebarOverlay.classList.toggle('show', isOpen);
            sidebarToggle.setAttribute('aria-expanded', String(isOpen));
            sidebarToggle.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
            const icon = sidebarToggle.querySelector('i');
            if (icon) {
                icon.className = isOpen ? 'bi bi-x-lg fs-5' : 'bi bi-list fs-4';
            }
        }

        if (sidebarToggle && sidebar && sidebarOverlay) {
            sidebarToggle.addEventListener('click', () => {
                setSidebarOpen(!sidebar.classList.contains('show'));
            });

            sidebarOverlay.addEventListener('click', () => {
                setSidebarOpen(false);
                sidebarToggle.focus();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && sidebar.classList.contains('show')) {
                    setSidebarOpen(false);
                    sidebarToggle.focus();
                }
            });
        }
    </script>
</body>

</html>
