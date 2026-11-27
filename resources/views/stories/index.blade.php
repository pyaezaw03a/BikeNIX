@extends('layouts.app')

@section('title', 'Bike Stories — BikeNix')

@section('content')
<div class="container page-hero" style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;align-items:end;">
    <div>
        <div class="eyebrow">Rider Stories</div>
        <h1>Share Your Bike Story</h1>
        <p class="muted">Real rides, road trips, and ownership moments from the community. Stories go live instantly.</p>
    </div>
    <div>
        @auth
            <a class="btn btn-primary" href="{{ route('stories.create') }}">Write a Story</a>
        @else
            <a class="btn btn-primary" href="{{ route('login') }}">Log in to share</a>
        @endauth
    </div>
</div>

<section class="section" style="padding-top:0;">
    <div class="container">
        @if ($stories->isEmpty())
            <div class="panel">
                <p class="muted" style="margin:0;">No stories yet. Be the first to share a ride story.</p>
            </div>
        @else
            <div class="story-grid">
                @foreach ($stories as $story)
                    <article class="story-card">
                        <a href="{{ route('stories.show', $story->slug) }}" class="story-card-media media-frame">
                            <img src="{{ $story->displayImage() }}" alt="{{ $story->title }}" loading="lazy">
                        </a>
                        <div class="story-card-body">
                            <h3><a href="{{ route('stories.show', $story->slug) }}">{{ $story->title }}</a></h3>
                            <p class="muted" style="margin:0;">
                                {{ '@'.$story->user->username }}
                                @if ($story->bike_name) · {{ $story->bike_name }} @endif
                                · {{ $story->created_at->diffForHumans() }}
                            </p>
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($story->body), 140) }}</p>
                            <a class="btn btn-ghost btn-sm" href="{{ route('stories.show', $story->slug) }}">Read story</a>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="pagination">{{ $stories->links('pagination.simple') }}</div>
        @endif
    </div>
</section>
@endsection
