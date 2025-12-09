<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Football Press')</title>
    <link rel="stylesheet" href="{{ asset('css/admin_footballPress.css') }}">
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
    <div class="sidebar">
        <div class="logo-details">
            <i class='bx bx-football'></i>
            <span class="logo_name">Football Press</span>
        </div>
        <ul class="nav-links">
            <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <i class="bx bx-grid-all"></i>
                <span class="links_name">Dashboard</span>
            </a></li>
            <li><a href="{{ route('admin.klubs.index') }}" class="{{ request()->is('admin/klubs*') ? 'active' : '' }}">
                <i class="bx bx-group"></i>
                <span class="links_name">Data Klub</span>
            </a></li>
            <li><a href="{{ route('admin.pemains.index') }}" class="{{ request()->is('admin/pemains*') ? 'active' : '' }}">
                <i class="bx bx-user"></i>
                <span class="links_name">Data Pemain</span>
            </a></li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <a href="#" onclick="this.closest('form').submit(); return false;">
                        <i class="bx bx-log-out"></i>
                        <span class="links_name">Logout</span>
                    </a>
                </form>
            </li>
        </ul>
    </div>

    <section class="home-section">
        <nav>
            <div class="sidebar-button">
                <i class="bx bx-menu sidebarBtn"></i>
            </div>
            <div class="profile-details">
                <span class="admin_name">Admin: {{ auth()->user()->nama }}</span>
            </div>
        </nav>
        
        <div class="home-content">
            @yield('content')
        </div>
    </section>

    <script>
        let sidebar = document.querySelector(".sidebar");
        let sidebarBtn = document.querySelector(".sidebarBtn");
        sidebarBtn.onclick = function () {
            sidebar.classList.toggle("active");
            if (sidebar.classList.contains("active")) {
                sidebarBtn.classList.replace("bx-menu", "bx-menu-alt-right");
            } else sidebarBtn.classList.replace("bx-menu-alt-right", "bx-menu");
        };
    </script>
</body>
</html>