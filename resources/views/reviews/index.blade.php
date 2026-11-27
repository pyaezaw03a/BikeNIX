@extends('layouts.app')

@section('title', 'Explore Bikes — BikeNix')

@section('content')
<div class="container page-hero">
    <div class="eyebrow">Motorcycle Explorer</div>
    <h1>Discover & Review Bikes</h1>
    <p class="muted">Search, filter, compare, and read real rider experiences.</p>
</div>

<section class="section" style="padding-top:0;">
    <div class="container">
        <form method="GET" action="{{ route('reviews.index') }}" class="panel explore-filters">
            <div class="form-grid">
                <div class="field full">
                    <label for="q">Search</label>
                    <input id="q" type="search" name="q" value="{{ $q }}" placeholder="Bike name, brand, or keywords">
                </div>
                <div class="field">
                    <label for="brand">Brand</label>
                    <select id="brand" name="brand">
                        <option value="">All brands</option>
                        @foreach ($brands as $b)
                            <option value="{{ $b }}" @selected($brand === $b)>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="sort">Sort by</label>
                    <select id="sort" name="sort">
                        <option value="newest" @selected($sort === 'newest')>Newest</option>
                        <option value="rating" @selected($sort === 'rating')>Top rated</option>
                        <option value="price_low" @selected($sort === 'price_low')>Price: low to high</option>
                        <option value="price_high" @selected($sort === 'price_high')>Price: high to low</option>
                    </select>
                </div>
                <div class="field">
                    <label for="min_price">Min price</label>
                    <input id="min_price" type="number" name="min_price" value="{{ $minPrice }}" min="0" step="100">
                </div>
                <div class="field">
                    <label for="max_price">Max price</label>
                    <input id="max_price" type="number" name="max_price" value="{{ $maxPrice }}" min="0" step="100">
                </div>
                <div class="field">
                    <label for="min_cc">Min CC</label>
                    <input id="min_cc" type="number" name="min_cc" value="{{ $minCc }}" min="50">
                </div>
                <div class="field">
                    <label for="max_cc">Max CC</label>
                    <input id="max_cc" type="number" name="max_cc" value="{{ $maxCc }}" min="50">
                </div>
                <div class="field">
                    <label for="min_rating">Min rating</label>
                    <input id="min_rating" type="number" name="min_rating" value="{{ $minRating }}" min="1" max="5" step="0.1">
                </div>
            </div>
            @if ($activeCategory !== 'all')
                <input type="hidden" name="category" value="{{ $activeCategory }}">
            @endif
            <div style="margin-top:1rem;display:flex;gap:.6rem;flex-wrap:wrap;">
                <button class="btn btn-primary" type="submit">Apply filters</button>
                <a class="btn btn-ghost" href="{{ route('reviews.index') }}">Reset</a>
            </div>
        </form>

        <div class="filters" style="margin-top:1.2rem;">
            <a class="filter-pill {{ $activeCategory === 'all' ? 'active' : '' }}" href="{{ route('reviews.index', request()->except('category')) }}">All</a>
            @foreach ($categories as $key => $label)
                <a class="filter-pill filter-pill-cat {{ $activeCategory === $key ? 'active' : '' }}" href="{{ route('reviews.index', array_merge(request()->except('page'), ['category' => $key])) }}">
                    <img src="{{ \App\Models\BikeReview::categoryImage($key) }}" alt="">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if ($reviews->isEmpty())
            <div class="panel"><p class="muted" style="margin:0;">No bikes match that filter yet.</p></div>
        @else
            <div class="bike-grid">
                @foreach ($reviews as $review)
                    @include('partials.bike-card', ['review' => $review])
                @endforeach
            </div>
            <div class="pagination">
                {{ $reviews->links('pagination.simple') }}
            </div>
        @endif
    </div>
</section>
@endsection
