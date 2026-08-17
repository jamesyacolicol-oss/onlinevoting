<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Voter Panel') - Online Voting System</title>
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
                <div class="sb-sub">{{ e($department ?? 'Student Voter') }}</div>
            </div>
        </div>

        <div class="menu-label">Main Menu</div>

        <ul class="menu">
            <li>
                <a href="{{ route('voter.voting') }}" class="{{ request()->routeIs('voter.voting') ? 'active' : '' }}">
                    <i class="fas fa-check-square"></i> Vote
                </a>
            </li>
            <li>
                <a href="{{ route('voter.result') }}" class="{{ request()->routeIs('voter.result') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> Results
                </a>
            </li>
        </ul>

<div class="menu-label">Account</div>

        <ul class="menu">
            <li>
                <a href="{{ route('voter.profile') }}" class="{{ request()->routeIs('voter.profile') ? 'active' : '' }}">
                    <i class="fas fa-id-card"></i> Profile
                </a>
            </li>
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
                <div class="nav-title">@yield('title', 'Voter Panel')</div>
                <div class="nav-right">
                    <span class="nav-user">
                        <i class="fas fa-user-graduate"></i>
                        {{ e($first_name . ' ' . $last_name) }}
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
