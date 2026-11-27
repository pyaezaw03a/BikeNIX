@extends('layouts.app')

@section('title', $story->title.' — BikeNix')

@section('content')
<div class="container page-hero">
    <div class="eyebrow">Bike Story</div>
    <h1>{{ $story->title }}</h1>
    <p class="muted">
        by {{ '@'.$story->user->username }}
        @if ($story->bike_name) · {{ $story->bike_name }} @endif
        · {{ $story->created_at->format('M j, Y') }}
    </p>
</div>

<section class="container detail-layout">
    <div class="stack">
        <div class="detail-media media-frame">
            <img src="{{ $story->displayImage() }}" alt="{{ $story->title }}" loading="lazy">
        </div>
        <div class="panel">
            <p style="white-space:pre-line;margin:0;font-size:1.05rem;">{{ $story->body }}</p>
        </div>
    </div>
    <div class="stack">
        <div class="panel">
            <h3 style="margin-top:0;">Share yours</h3>
            <p class="muted">Stories publish instantly — no waiting for moderation.</p>
            @auth
                <a class="btn btn-primary btn-sm" href="{{ route('stories.create') }}">Write a Story</a>
            @else
                <a class="btn btn-primary btn-sm" href="{{ route('login') }}">Log in to share</a>
            @endauth
            <a class="btn btn-ghost btn-sm" href="{{ route('stories.index') }}" style="margin-left:.4rem;">All Stories</a>
        </div>
        @if ($more->isNotEmpty())
            <div class="panel">
                <h3 style="margin-top:0;">More Stories</h3>
                <div class="stack">
                    @foreach ($more as $item)
                        <a href="{{ route('stories.show', $item->slug) }}" style="display:flex;justify-content:space-between;gap:1rem;border-bottom:1px solid var(--line);padding-bottom:.7rem;">
                            <strong>{{ $item->title }}</strong>
                            <span class="muted">{{ '@'.$item->user->username }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
