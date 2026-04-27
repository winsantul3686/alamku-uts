<nav class="navbar">
    <div class="nav-container">

        <a href="{{ route('dashboard') }}" class="nav-brand">
            <span class="brand-name">Alamku</span>
        </a>

        <ul class="nav-links">
            <li>
                <a href="{{ route('dashboard') }}" class="{{ Request::is('dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('pengelolaan') }}" class="{{ Request::is('pengelolaan') ? 'active' : '' }}">
                    Destinasi
                </a>
            </li>
            <li>
                <a href="{{ route('profile') }}" class="{{ Request::is('profile') ? 'active' : '' }}">
                    Profil
                </a>
            </li>
        </ul>

        <div class="nav-right">
            @if(session('username'))
                <div class="nav-user-wrap">
                    <span class="nav-avatar">{{ strtoupper(substr(session('username'), 0, 1)) }}</span>
                    <span class="nav-user">{{ session('username') }}</span>
                </div>
                <a href="{{ route('logout') }}" class="btn-logout" title="Keluar">
                    <span class="logout-icon">⏻</span>
                    <span class="logout-text">Keluar</span>
                </a>
            @endif
        </div>

        <button class="nav-toggle" onclick="toggleNav()">☰</button>
    </div>

    <div class="nav-mobile" id="navMobile">
        <form action="{{ route('pengelolaan') }}" method="GET" class="mobile-search">
            <input type="text" name="search" placeholder="🔍 Cari destinasi..." value="{{ request('search') }}">
            <button type="submit">Cari</button>
        </form>

        <a href="{{ route('dashboard') }}" {{ Request::is('dashboard') ? 'class=active' : '' }}>🏠 Dashboard</a>
        <a href="{{ route('pengelolaan') }}" {{ Request::is('pengelolaan') ? 'class=active' : '' }}>🗺️ Destinasi</a>
        <a href="{{ route('profile') }}" {{ Request::is('profile') ? 'class=active' : '' }}>👤 Profil</a>

        @if(session('username'))
            <a href="{{ route('logout') }}" class="mobile-logout">⏻ Keluar</a>
        @endif
    </div>
</nav>

<script>
function toggleNav() {
    document.getElementById('navMobile').classList.toggle('open');
}
</script>
