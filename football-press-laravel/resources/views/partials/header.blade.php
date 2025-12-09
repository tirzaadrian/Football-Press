<header>
    <div class="logo">
        Football<span>Press</span>
        <span class="brand">
            <img src="{{ asset('ICON/Bola.png') }}" alt="Logo Football Press" class="footer-logo">
        </span>
    </div>

    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Topik apa yang anda cari?">
        <img src="{{ asset('ICON/image 1.png') }}" alt="Search Icon" class="search-icon" id="searchBtn">
    </div>

    <nav>
        <button id="toggleTheme">📞 Ubah Tema</button>
        <a href="{{ route('home') }}">Home</a>
        <a href="#" id="aboutBtn">About</a>
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}">Admin</a>
            @endif
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; color: inherit; cursor: pointer; font-family: inherit; font-size: 0.9rem;">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </nav>
</header>