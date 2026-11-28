<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <div class="logo">
                <span class="logo-mark" aria-hidden="true">
                    <img src="{{ asset('images/bikenix-logo.svg') }}" alt="">
                </span>
                BikeNix
            </div>
            <p style="margin:0;color:rgba(255,255,255,.85);font-size:.92rem;">Rider-powered bike reviews — motorcycles, scooters, and bicycles. Post your ride.</p>
            <div class="socials">
                <a href="#" aria-label="Facebook">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14C17.17 2.09 15.95 2 14.89 2 12.18 2 10 3.66 10 6.7V9.5H7.5v4H10V22h4z"/></svg>
                </a>
                <a href="#" aria-label="Instagram">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zm0 2a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H7zm11 1.75a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"/></svg>
                </a>
                <a href="#" aria-label="YouTube">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M23 12.2s0-3.1-.4-4.5c-.2-1.1-1.1-2-2.2-2.2C18.5 5 12 5 12 5s-6.5 0-8.4.5c-1.1.2-2 1.1-2.2 2.2C1 9.1 1 12.2 1 12.2s0 3.1.4 4.5c.2 1.1 1.1 2 2.2 2.2C5.5 19.4 12 19.4 12 19.4s6.5 0 8.4-.5c1.1-.2 2-1.1 2.2-2.2.4-1.4.4-4.5.4-4.5zM9.8 15.5v-6.6l5.7 3.3-5.7 3.3z"/></svg>
                </a>
                <a href="#" aria-label="X">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M18.9 2H22l-6.8 7.8L23.3 22h-6.5l-5.1-6.7L5.7 22H2.6l7.3-8.3L.7 2h6.7l4.6 6.1L18.9 2zm-1.1 18h1.8L6.3 3.9H4.4L17.8 20z"/></svg>
                </a>
            </div>
        </div>

        <div class="footer-col">
            <h4>About Us</h4>
            <a href="{{ route('home') }}">Our Story</a>
            <a href="{{ route('recommendations.index') }}">AI Recommendations</a>
            <a href="{{ route('reviews.index') }}">Community Rides</a>
            <a href="{{ route('reviews.create') }}">Post a Review</a>
        </div>
        <div class="footer-col">
            <h4>Company</h4>
            <a href="{{ route('register') }}">Create Account</a>
            <a href="{{ route('login') }}">Rider Login</a>
            <a href="{{ route('account') }}">My Garage</a>
        </div>
        <div class="footer-col">
            <h4>Categories</h4>
            <a href="{{ route('reviews.index') }}">Browse All</a>
            @foreach (\App\Models\BikeReview::CATEGORIES as $key => $label)
                <a href="{{ route('reviews.index', ['category' => $key]) }}">{{ $label }}</a>
            @endforeach
        </div>
        <div class="footer-col">
            <h4>Contact</h4>
            <p>Phone: +95 9 000 000 000</p>
            <p>Email: hello@bikenix.local</p>
            <p>Address: Yangon, Myanmar</p>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>© {{ date('Y') }} BikeNix Motorbike Review Platform</span>
        <span>Built with Laravel · PHP · MySQL</span>
    </div>
</footer>
