@extends('layouts.app')

@section('title', 'My Garage — BikeNix')

@section('content')
<div class="container page-hero" style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;align-items:end;">
    <div>
        <div class="eyebrow">My Garage</div>
        <h1>{{ auth()->user()->name }}</h1>
        <p class="muted">{{ '@'.auth()->user()->username }} · your submitted bike reviews</p>
    </div>
    <div style="display:flex;gap:.6rem;flex-wrap:wrap;">
        <a class="btn btn-primary" href="{{ route('reviews.create') }}">Post Your Bike</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-ghost" type="submit">Log out</button>
        </form>
    </div>
</div>

<section class="section" style="padding-top:0;">
    <div class="container">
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
</section>
@endsection
