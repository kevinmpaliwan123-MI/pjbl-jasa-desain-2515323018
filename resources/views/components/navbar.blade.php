<nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('beranda') }}">Jasa Desain</a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('beranda') }}">Beranda</a>
            </li>
            @auth
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('akun') }}">Akun Saya</a>
                </li>
            @endauth
            @if (auth()->user()?->isAdmin())
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                </li>
            @endif
        </ul>
        <ul class="navbar-nav">
            @auth
                <li class="nav-item">
                    <span class="navbar-text me-3">
                        {{ auth()->user()->name }} ({{ auth()->user()->role }})
                    </span>
                </li>
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                </li>
            @endauth
            @guest
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('register') }}">Daftar</a>
                </li>
            @endguest
        </ul>
    </div>
</nav>
