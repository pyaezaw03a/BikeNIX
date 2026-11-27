<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel — BikeNix')</title>
    <meta name="description" content="BikeNix admin control panel.">
    <link rel="stylesheet" href="{{ asset('css/bikenix.css') }}">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar" data-admin-sidebar>
            <a href="{{ route('admin.index') }}" class="admin-brand">
                <span class="logo-mark" aria-hidden="true">
                    <img src="{{ asset('images/bikenix-logo.svg') }}" alt="">
                </span>
                <div>
                    <strong>Bike<span style="color:var(--red)">Nix</span></strong>
                    <span>Admin Panel</span>
                </div>
            </a>

            <nav class="admin-nav">
                <a href="{{ route('admin.index') }}" class="{{ request()->routeIs('admin.index') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.moderation') }}" class="{{ request()->routeIs('admin.moderation') ? 'active' : '' }}">
                    Moderation
                    @if (($pendingCount ?? 0) > 0)
                        <em>{{ $pendingCount }}</em>
                    @endif
                </a>
                <a href="{{ route('admin.reviews') }}" class="{{ request()->routeIs('admin.reviews') ? 'active' : '' }}">All Reviews</a>
                <a href="{{ route('admin.stories') }}" class="{{ request()->routeIs('admin.stories*') ? 'active' : '' }}">Stories</a>
                <a href="{{ route('admin.accounts') }}" class="{{ request()->routeIs('admin.accounts*') ? 'active' : '' }}">Accounts</a>
                <a href="{{ route('admin.newsletter') }}" class="{{ request()->routeIs('admin.newsletter') ? 'active' : '' }}">Newsletter</a>
            </nav>

            <div class="admin-sidebar-foot">
                <div class="admin-user">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ '@'.auth()->user()->username }} · Admin</span>
                </div>
                <a class="btn btn-ghost btn-sm" href="{{ route('home') }}">View Site</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-ghost btn-sm" type="submit" style="width:100%;">Log out</button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <button class="mobile-toggle" type="button" data-admin-toggle aria-label="Menu">Menu</button>
                <div>
                    <div class="eyebrow" style="margin:0;">Control Room</div>
                    <h1>@yield('heading', 'Admin')</h1>
                </div>
                <a class="btn btn-primary btn-sm" href="{{ route('admin.accounts.create') }}">New Admin</a>
            </header>

            @if (session('success'))
                <div class="flash admin-flash">{{ session('success') }}</div>
            @endif

            <div class="admin-content">
                @yield('content')
            </div>
        </div>
    </div>

    <script>
        const toggle = document.querySelector('[data-admin-toggle]');
        const sidebar = document.querySelector('[data-admin-sidebar]');
        if (toggle && sidebar) {
            toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
        }
    </script>
    @stack('scripts')
</body>
</html>
