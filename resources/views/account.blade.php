@extends('layouts.app')

@section('title', 'My Garage — BikeNix')

@section('content')
<div class="container page-hero" style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;align-items:end;">
    <div>
        <div class="eyebrow">My Garage</div>
        <h1>{{ auth()->user()->name }}</h1>
        <p class="muted">{{ '@'.auth()->user()->username }} · reviews, favorites, and bike stories</p>
    </div>
    <div style="display:flex;gap:.6rem;flex-wrap:wrap;">
        <a class="btn btn-ghost" href="#favorites">Favorites</a>
        <a class="btn btn-ghost" href="{{ route('stories.create') }}">Share Story</a>
        <a class="btn btn-primary" href="{{ route('reviews.create') }}">Write a Review</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-ghost" type="submit">Log out</button>
        </form>
    </div>
</div>

<section class="section" style="padding-top:0;">
    <div class="container stack">
        @if ($recommended->isNotEmpty())
            <div id="ai-picks">
                <div style="display:flex;justify-content:space-between;align-items:end;gap:1rem;flex-wrap:wrap;margin-bottom:.8rem;">
                    <div>
                        <h2 class="section-title" style="margin:0;">AI Picks for Your Garage</h2>
                        <p class="muted" style="margin:.35rem 0 0;">Based on bikes you saved and reviews you published.</p>
                    </div>
                    <a class="btn btn-ghost btn-sm" href="{{ route('recommendations.index') }}">Tune recommendations</a>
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
        @endif

        <div id="favorites">
            <div style="display:flex;justify-content:space-between;align-items:end;gap:1rem;flex-wrap:wrap;margin-bottom:.8rem;">
                <div>
                    <h2 class="section-title" style="margin:0;">Favorites</h2>
                    <p class="muted" style="margin:.35rem 0 0;">Bikes you saved for later research and compare.</p>
                </div>
                <a href="{{ route('favorites.index') }}" style="color:var(--red);font-weight:700;">View all</a>
            </div>
            @if ($favorites->isEmpty())
                <div class="panel"><p class="muted" style="margin:0;">Save bikes while browsing — tap <strong>Save</strong> on any bike card.</p></div>
            @else
                <div class="bike-grid">
                    @foreach ($favorites as $review)
                        @include('partials.bike-card', ['review' => $review])
                    @endforeach
                </div>
            @endif
        </div>

        <div>
            <div style="display:flex;justify-content:space-between;align-items:end;gap:1rem;flex-wrap:wrap;margin-bottom:.8rem;">
                <h2 class="section-title" style="margin:0;">My Reviews</h2>
                <a class="btn btn-ghost btn-sm" href="{{ route('reviews.create') }}">New review</a>
            </div>
            @if ($reviews->isEmpty())
                <div class="panel">
                    <p class="muted" style="margin:0;">No bike posts yet. Share your first motorcycle review.</p>
                </div>
            @else
                <div class="panel" style="overflow-x:auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Bike</th>
                                <th>Category</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th>Posted</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reviews as $review)
                                <tr>
                                    <td>
                                        @if ($review->status === 'published')
                                            <a href="{{ route('reviews.show', $review->slug) }}" style="color:var(--text);font-weight:700;">{{ $review->bike_name }}</a>
                                        @else
                                            <strong>{{ $review->bike_name }}</strong>
                                        @endif
                                    </td>
                                    <td>{{ $review->categoryLabel() }}</td>
                                    <td>{{ number_format($review->rating, 1) }}</td>
                                    <td><span class="status status-{{ $review->status }}">{{ str_replace('_', ' ', $review->status) }}</span></td>
                                    <td>{{ $review->created_at->format('M j, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div id="stories">
            <div style="display:flex;justify-content:space-between;align-items:end;gap:1rem;flex-wrap:wrap;margin-bottom:.8rem;">
                <div>
                    <h2 class="section-title" style="margin:0;">My Stories</h2>
                    <p class="muted" style="margin:.35rem 0 0;">Ride stories publish instantly — no approval wait.</p>
                </div>
                <a class="btn btn-ghost btn-sm" href="{{ route('stories.create') }}">Write a story</a>
            </div>
            @if ($stories->isEmpty())
                <div class="panel"><p class="muted" style="margin:0;">No stories yet. Share a ride, road trip, or ownership moment.</p></div>
            @else
                <div class="panel" style="overflow-x:auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Bike</th>
                                <th>Status</th>
                                <th>Posted</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($stories as $story)
                                <tr>
                                    <td>
                                        @if ($story->status === 'live')
                                            <a href="{{ route('stories.show', $story->slug) }}" style="color:var(--text);font-weight:700;">{{ $story->title }}</a>
                                        @else
                                            <strong>{{ $story->title }}</strong>
                                        @endif
                                    </td>
                                    <td>{{ $story->bike_name ?: '—' }}</td>
                                    <td>
                                        <span class="status {{ $story->status === 'live' ? 'status-published' : 'status-rejected' }}">
                                            {{ str_replace('_', ' ', $story->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $story->created_at->format('M j, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
