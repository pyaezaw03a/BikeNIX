<header class="site-header">
    <div class="container nav-row">
        <a href="{{ route('home') }}" class="logo">
            <span class="logo-mark" aria-hidden="true">
                <img src="{{ asset('images/bikenix-logo.svg') }}" alt="">
            </span>
            Bike<span style="color:var(--red)">Nix</span>
        </a>

        <button class="mobile-toggle" type="button" data-nav-toggle aria-label="Menu">Menu</button>

        <nav class="nav-links" data-nav-links>
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('reviews.index') }}" class="{{ request()->routeIs('reviews.*') ? 'active' : '' }}">Reviews</a>
            <a href="{{ route('reviews.index', ['category' => 'sport']) }}">Sport</a>
            <a href="{{ route('reviews.index', ['category' => 'cruiser']) }}">Cruiser</a>
            @auth
                <a href="{{ route('account') }}">My Garage</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.index') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin Panel</a>
                @endif
            @endauth
        </nav>

        <div class="nav-actions">
            @auth
                <a class="btn btn-ghost btn-sm hide-sm" href="{{ route('account') }}">{{ '@'.auth()->user()->username }}</a>
                <a class="btn btn-primary btn-sm" href="{{ route('reviews.create') }}">Post Your Bike</a>
            @else
                <a class="btn btn-ghost btn-sm hide-sm" href="{{ route('login') }}">Log in</a>
                <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Join / Post</a>
            @endauth
        </div>
    </div>
</header>
