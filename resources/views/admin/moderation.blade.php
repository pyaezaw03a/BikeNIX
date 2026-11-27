@extends('layouts.admin')

@section('title', 'Moderation — Admin · BikeNix')
@section('heading', 'Review Moderation')

@section('content')
@if ($reviews->isEmpty())
    <div class="admin-panel">
        <p class="muted" style="margin:0;">No pending bike reviews. Queue is clear.</p>
    </div>
@else
    <div class="stack">
        @foreach ($reviews as $review)
            <article class="admin-panel moderation-card">
                <div class="moderation-top">
                    <div>
                        <h2>{{ $review->bike_name }}</h2>
                        <p class="muted" style="margin:0;">
                            {{ $review->title }} · {{ '@'.$review->user->username }} · {{ $review->categoryLabel() }} · {{ $review->created_at->diffForHumans() }}
                        </p>
                    </div>
                    <div class="moderation-actions">
                        <form method="POST" action="{{ route('admin.reviews.status', $review) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="published">
                            <button class="btn btn-primary btn-sm" type="submit">Publish</button>
                        </form>
                        <form method="POST" action="{{ route('admin.reviews.status', $review) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <button class="btn btn-ghost btn-sm" type="submit">Reject</button>
                        </form>
                    </div>
                </div>

                <div class="moderation-meta">
                    <span>{{ $review->year }}</span>
                    <span>{{ $review->engine_cc }} cc</span>
                    <span>{{ $review->horsepower }} HP</span>
                    <span>{{ $review->formattedPrice() }}</span>
                    <span>★ {{ number_format($review->rating, 1) }}</span>
                </div>

                <p style="margin:1rem 0 0;white-space:pre-line;">{{ \Illuminate\Support\Str::limit($review->body, 360) }}</p>

                @if ($review->photoUrl())
                    <div class="moderation-photo media-frame">
                        <img src="{{ $review->photoUrl() }}" alt="{{ $review->bike_name }}" loading="lazy">
                    </div>
                @endif
            </article>
        @endforeach
    </div>
    <div class="pagination">{{ $reviews->links('pagination.simple') }}</div>
@endif
@endsection
