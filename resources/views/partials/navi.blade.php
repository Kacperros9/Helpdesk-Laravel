<header class="site-header">
<nav class="navbar">
    <div class="navbar-left">
        <a href="{{ url('/') }}" class="brand">Helpdesk</a>
    </div>

    <button class="menu-toggle" id="mobile-menu">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </button>

    <div class="nav-links" id="nav-links">
        @if(request()->is('/'))
            <div class="tab-bar">
                <a href="{{ url('/') }}#o-nas">O nas</a>
                <a href="{{ url('/') }}#zespol">Nasz zespół</a>
                <a href="{{ url('/') }}#faq">FAQ</a>
                <a href="{{ url('/') }}#kontakt">Kontakt</a>
            </div>
        @endif

        <div class="navbar-right">
            @auth
                <div class="nav-right">
                    @if(request()->is('/'))
                        @php
                            $panelRoute = Auth::user()->role === 'ADMIN' ? route('admin.dashboard') : route('tickets.index');
                        @endphp
                        <a href="{{ $panelRoute }}" class="nav-panel-btn">
                            <span>Przejdź do panelu</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </a>
                    @endif

                    <span class="user-info">Witaj, {{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="nav-logout-btn">Wyloguj</button>
                    </form>
                </div>
            @endauth

            @guest
                <div class="nav-right">
                    <a href="{{ route('register') }}" class="nav-register-btn">Rejestracja</a>
                    <a href="{{ route('login') }}" class="nav-login-btn">Zaloguj</a>
                </div>
            @endguest
        </div>
    </div>
</nav>
</header>
