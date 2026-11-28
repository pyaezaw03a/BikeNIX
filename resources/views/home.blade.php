@extends('layouts.app')

@section('title', 'BikeNix — Where Precision Meets Pure Power')

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <div class="eyebrow">Bike Review Community</div>
            <h1>Where Precision Meets Pure Power.</h1>
            <p>Real riders. Real machines. Discover motorcycles, scooters, and bicycles with honest ownership reviews.</p>
            <div style="display:flex;gap:.7rem;flex-wrap:wrap;">
                <a class="btn btn-primary" href="{{ route('bikes.index') }}">Explore Bikes</a>
                <a class="btn btn-ghost" href="{{ route('recommendations.index') }}">AI Recommendations</a>
                <a class="btn btn-ghost" href="{{ $compareUrl }}">Compare Top Bikes</a>
                <a class="btn btn-ghost" href="{{ auth()->check() ? route('reviews.create') : route('register') }}">Write a Review</a>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-glow" aria-hidden="true"></div>
            <div class="speed-stripes" aria-hidden="true"></div>
            <div class="bike-stage">
                <img src="{{ asset('images/bikenix-logo.svg') }}" alt="BikeNix motorcycle">
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title">Explore Our Bike Collection</h2>
        <p class="section-sub">Filter by the machines riders are talking about.</p>
        <div class="category-grid">
            @foreach ($categories as $key => $label)
                <a class="category-card" href="{{ route('reviews.index', ['category' => $key]) }}">
                    <div class="category-icon category-icon-img" aria-hidden="true">
                        <img src="{{ \App\Models\BikeReview::categoryImage($key) }}" alt="">
                    </div>
                    <h3>{{ $label }}</h3>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0;">
    <div class="container">
        <div class="passion">
            <div>
                <div class="eyebrow">About BikeNix</div>
                <h2 class="section-title">Passion for Performance</h2>
                <p class="section-sub" style="margin-bottom:0;">We turn rider experience into a living garage — specs, stories, and community verdicts on every motorcycle worth talking about.</p>
                <div class="stat-stack" data-live-stats>
                    <div class="stat">
                        <strong>{{ $stats['years'] > 0 ? number_format($stats['years']).'+' : '0' }}</strong>
                        <span>Years of riding culture</span>
                    </div>
                    <div class="stat">
                        <strong>{{ number_format($stats['stories']) }}{{ $stats['stories'] > 0 ? '+' : '' }}</strong>
                        <span>Bike stories shared</span>
                    </div>
                    <div class="stat">
                        <strong>{{ number_format($stats['motorcycles']) }}{{ $stats['motorcycles'] > 0 ? '+' : '' }}</strong>
                        <span>Motorcycles tracked</span>
                    </div>
                </div>
            </div>
            <ul class="check-list">
                <li>Excellent Design Feedback</li>
                <li>Outstanding Power Ratings</li>
                <li>Real Ownership Mileage</li>
                <li>Photo-backed Bike Posts</li>
                <li>Community Moderation</li>
            </ul>
        </div>
    </div>
</section>

@if ($recommended->isNotEmpty())
<section class="section" style="padding-top:0;">
    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:end;gap:1rem;flex-wrap:wrap;margin-bottom:.8rem;">
            <div>
                <h2 class="section-title" style="margin:0;">AI Recommended for You</h2>
                <p class="section-sub" style="margin:.35rem 0 0;">
                    @auth
                        Ranked from your favorites, ownership reviews, and similar riders.
                    @else
                        Smart community picks — log in and save bikes to personalize.
                    @endauth
                </p>
            </div>
            <a class="btn btn-ghost btn-sm" href="{{ route('recommendations.index') }}">Open AI Picks</a>
        </div>
        <div class="bike-grid">
            @foreach ($recommended as $review)
                @include('partials.bike-card', [
                    'review' => $review,
                    'aiReasons' => $review->ai_reasons ?? [],
                    'aiScore' => $review->ai_score ?? null,
                ])
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($featured->isNotEmpty())
<section class="section" style="padding-top:0;">
    <div class="container">
        <h2 class="section-title">Featured Motorcycles</h2>
        <p class="section-sub">Highest-rated rider reviews right now.</p>
        <div class="bike-grid">
            @foreach ($featured as $review)
                @include('partials.bike-card', ['review' => $review])
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section" style="padding-top:0;" id="top-rides">
    <div class="container">
        <h2 class="section-title">Latest Rider Reviews</h2>
        <p class="section-sub">Browse published motorbike reviews from the community.</p>

        <div class="filters">
            <a class="filter-pill {{ $activeCategory === 'all' ? 'active' : '' }}" href="{{ route('home') }}#top-rides">All</a>
            @foreach ($categories as $key => $label)
                <a class="filter-pill filter-pill-cat {{ $activeCategory === $key ? 'active' : '' }}" href="{{ route('home', ['category' => $key]) }}#top-rides">
                    <img src="{{ \App\Models\BikeReview::categoryImage($key) }}" alt="">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if ($reviews->isEmpty())
            <div class="panel">
                <p class="muted" style="margin:0;">No published bike reviews yet. Be the first to <a href="{{ route('reviews.create') }}" style="color:var(--red);font-weight:700;">post your bike</a>.</p>
            </div>
        @else
            <div class="bike-grid">
                @foreach ($reviews as $review)
                    @include('partials.bike-card', ['review' => $review])
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="section" style="padding-top:0;">
    <div class="container">
        <div class="newsletter">
            <div class="newsletter-visual">
                <img src="{{ asset('images/bikenix-logo.svg') }}" alt="BikeNix motorcycle" style="max-width:320px;">
            </div>
            <div>
                <div class="eyebrow">Stay in the lane</div>
                <h2 class="section-title">Subscribe for Special Discounts & Never Miss a Ride</h2>
                <p class="section-sub">Get fresh bike reviews, rider tips, and community highlights in your inbox.</p>
                <form method="POST" action="{{ route('newsletter.store') }}">
                    @csrf
                    <input type="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" required>
                    <button class="btn btn-primary" type="submit">Join Now</button>
                </form>
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</section>
@endsection
