<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Online Voting System</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @stack('styles')
</head>
<body>

<div class="admin-shell">

    <!-- ============ SIDEBAR (full-height, left) ============ -->
    <aside class="sidebar" id="appSidebar">

        <div class="sidebar-brand">
            <i class="fas fa-vote-yea"></i>
            <div>
                <div class="sb-title">Online Voting</div>
                <div class="sb-sub">IT Admin Panel</div>
            </div>
        </div>

        <div class="menu-label">Main Menu</div>

        <ul class="menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-gauge-high"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.candidates.index') }}" class="{{ request()->routeIs('admin.candidates.*') ? 'active' : '' }}">
                    <i class="fas fa-user-tie"></i> Candidates
                </a>
            </li>
            <li>
                <a href="{{ route('admin.elections.index') }}" class="{{ request()->routeIs('admin.elections.*') ? 'active' : '' }}">
                    <i class="fas fa-square-poll-vertical"></i> Elections
                </a>
            </li>

            <li>
                <a href="{{ route('admin.voters.index') }}" class="{{ request()->routeIs('admin.voters.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Voters
                </a>
            </li>
            <li>
                <a href="{{ route('admin.results') }}" class="{{ request()->routeIs('admin.results') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> Results
                </a>
            </li>
        </ul>

        <div class="menu-label">Account</div>

        <ul class="menu">
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </li>
        </ul>

    </aside>

    <!-- ============ MAIN COLUMN (navbar + content) ============ -->
    <div class="admin-main">

        <!-- Top navbar -->
        <nav class="navbar admin-navbar">
            <div class="navbar-inner">
                <button class="nav-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="nav-title">@yield('title', 'Admin Panel')</div>
                <div class="nav-right">
                    <span class="nav-user">
                        <i class="fas fa-user-shield"></i>
                        System Administrator
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-logout">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Main content -->
        <main class="main-content">
            <div class="container">
                @yield('content')
            </div>
        </main>

    </div>

</div>

@stack('scripts')

<script>
document.addEventListener("DOMContentLoaded", function () {
    var sidebar = document.getElementById("appSidebar");
    var toggle = document.getElementById("sidebarToggle");

    if (sidebar && toggle) {
        toggle.addEventListener("click", function () {
            sidebar.classList.toggle("sidebar-open");
        });
    }
});
</script>

</body>
</html>

