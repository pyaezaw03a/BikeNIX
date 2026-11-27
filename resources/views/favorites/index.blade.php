@extends('layouts.app')

@section('title', 'Favorites — BikeNix')

@section('content')
<div class="container page-hero">
    <div class="eyebrow">Saved bikes</div>
    <h1>Your Favorites</h1>
    <p class="muted">Motorcycles you saved for later comparison or buying research.</p>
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
