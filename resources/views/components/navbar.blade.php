<nav class="top-navbar">

    <div class="navbar-left">
        <button type="button" class="sidebar-toggle" id="sidebarToggle">
            ☰
        </button>

        <div>
            <h6>BPS Maxsimum Monitoring Sistem</h6>
            <small>Selamat datang di BPS Maxsimum Monitoring Sistem</small>
        </div>
    </div>

    <div class="dropdown">

        <button class="user-dropdown dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown">

            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="user-info">
                <strong>{{ auth()->user()->name }}</strong>
                <small>{{ ucfirst(auth()->user()->role) }}</small>
            </div>

        </button>

        <ul class="dropdown-menu dropdown-menu-end">

            <li>
                <span class="dropdown-item-text">
                    {{ auth()->user()->username }}
                </span>
            </li>

            <li><hr class="dropdown-divider"></li>

            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="dropdown-item text-danger">
                        Logout
                    </button>
                </form>
            </li>

        </ul>

    </div>

</nav>
