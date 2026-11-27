@extends('layouts.app')

@section('title', 'Bike Reviews — BikeNix')

@section('content')
<div class="container page-hero">
    <div class="eyebrow">Community Garage</div>
    <h1>Motorbike Reviews</h1>
    <p class="muted">Filter by category or search for a brand, model, or review title.</p>
</div>

<section class="section" style="padding-top:0;">
    <div class="container">
        <form method="GET" action="{{ route('reviews.index') }}" style="display:flex;gap:.7rem;flex-wrap:wrap;margin-bottom:1.2rem;">
            <input type="search" name="q" value="{{ $q }}" placeholder="Search bikes..." style="flex:1 1 240px;background:#0f0f12;border:1px solid var(--line);border-radius:999px;color:var(--text);padding:.8rem 1.1rem;">
            @if ($activeCategory !== 'all')
                <input type="hidden" name="category" value="{{ $activeCategory }}">
            @endif
            <button class="btn btn-primary" type="submit">Search</button>
        </form>

        <div class="filters">
            <a class="filter-pill {{ $activeCategory === 'all' ? 'active' : '' }}" href="{{ route('reviews.index', ['q' => $q]) }}">All</a>
            @foreach ($categories as $key => $label)
                <a class="filter-pill filter-pill-cat {{ $activeCategory === $key ? 'active' : '' }}" href="{{ route('reviews.index', ['category' => $key, 'q' => $q]) }}">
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
