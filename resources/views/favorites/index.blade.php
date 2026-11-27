@extends('layouts.app')

@section('title', 'Favorites — BikeNix')

@section('content')
<div class="container page-hero" style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;align-items:end;">
    <div>
        <div class="eyebrow">My Garage</div>
        <h1>Favorites</h1>
        <p class="muted">Motorcycles you saved for later comparison or buying research.</p>
    </div>
    <a class="btn btn-ghost" href="{{ route('account') }}">Back to Garage</a>
</div>

<section class="section" style="padding-top:0;">
    <div class="container">
        @if ($favorites->isEmpty())
            <div class="panel">
                <p class="muted" style="margin:0;">No favorites yet. Tap <strong>Save</strong> on any bike card.</p>
            </div>
        @else
            <div class="bike-grid">
                @foreach ($favorites as $review)
                    @include('partials.bike-card', ['review' => $review])
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
