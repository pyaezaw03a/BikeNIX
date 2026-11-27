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
                <a href="#" aria-label="Facebook">Fb</a>
                <a href="#" aria-label="Instagram">Ig</a>
                <a href="#" aria-label="YouTube">Yt</a>
                <a href="#" aria-label="X">X</a>
            </div>
        </div>

        <div class="footer-col">
            <h4>About Us</h4>
            <a href="{{ route('home') }}">Our Story</a>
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
