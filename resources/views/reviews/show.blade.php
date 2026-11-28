@extends('layouts.app')

@section('title', $review->bike_name.' — BikeNix')

@section('content')
<div class="container page-hero">
    <div class="eyebrow">{{ $review->categoryLabel() }} · {{ $review->brand ?: 'Rider Post' }}</div>
    <h1>{{ $review->bike_name }}</h1>
    <p class="muted">{{ $review->title }} · by {{ '@'.$review->user->username }} · {{ $review->created_at->format('M j, Y') }}</p>
    <div style="display:flex;gap:.6rem;flex-wrap:wrap;margin-top:1rem;">
        <a class="btn btn-primary btn-sm" href="{{ route('compare.add', $review) }}">Compare</a>
        @auth
            <form method="POST" action="{{ route('favorites.toggle', $review) }}">
                @csrf
                <button class="btn btn-ghost btn-sm" type="submit">{{ $isFavorited ? 'Remove Favorite' : 'Save to Favorites' }}</button>
            </form>
        @else
            <a class="btn btn-ghost btn-sm" href="{{ route('login') }}">Log in to save</a>
        @endauth
        <a class="btn btn-ghost btn-sm" href="{{ route('reviews.index', ['category' => $review->category]) }}">More {{ $review->categoryLabel() }}s</a>
    </div>
</div>

<section class="container detail-layout">
    <div class="stack">
        <div class="detail-media media-frame">
            <img src="{{ $review->displayImage() }}" alt="{{ $review->bike_name }}" loading="lazy">
        </div>
        <div class="panel">
            <h2 style="margin-top:0;font-family:var(--font-display);text-transform:uppercase;">Rider Story</h2>
            <p style="white-space:pre-line;">{{ $review->body }}</p>
            <h3>Pros</h3>
            <div>
                @foreach ($review->pros as $pro)
                    <span class="list-chip">{{ $pro }}</span>
                @endforeach
            </div>
            <h3>Cons</h3>
            <div>
                @foreach ($review->cons as $con)
                    <span class="list-chip">{{ $con }}</span>
                @endforeach
            </div>
        </div>
    </div>

    <div class="stack">
        <div class="panel">
            <div style="display:flex;justify-content:space-between;align-items:end;gap:1rem;">
                <div>
                    <div class="muted">Overall</div>
                    <div style="font-family:var(--font-display);font-size:3rem;color:var(--red);line-height:1;">{{ number_format($review->rating, 1) }}</div>
                </div>
                <div class="bike-price">{{ $review->formattedPrice() }}</div>
            </div>
            <div class="rating-bars" style="margin-top:1.2rem;">
                @foreach ($review->category_ratings as $label => $score)
                    <div class="row">
                        <span>{{ ucfirst($label) }}</span>
                        <div class="bar"><i style="width: {{ ($score / 5) * 100 }}%"></i></div>
                        <strong>{{ number_format($score, 1) }}</strong>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="panel">
            <h3 style="margin-top:0;">Bike Specs</h3>
            <div class="spec-table">
                <div><span>Engine</span><strong>{{ $review->engine_cc ? $review->engine_cc.' cc' : '—' }}</strong></div>
                <div><span>Horsepower</span><strong>{{ $review->horsepower ? $review->horsepower.' hp' : '—' }}</strong></div>
                <div><span>Torque</span><strong>{{ $review->torque_nm ? $review->torque_nm.' Nm' : '—' }}</strong></div>
                <div><span>Weight</span><strong>{{ $review->weight_kg ? $review->weight_kg.' kg' : '—' }}</strong></div>
                <div><span>Top Speed</span><strong>{{ $review->top_speed_kmh ? $review->top_speed_kmh.' km/h' : '—' }}</strong></div>
                <div><span>Mileage</span><strong>{{ $review->mileage_kmpl ? $review->mileage_kmpl.' km/l' : '—' }}</strong></div>
                <div><span>Year</span><strong>{{ $review->year ?: '—' }}</strong></div>
                <div><span>Owned</span><strong>{{ $review->ownership ?: '—' }}</strong></div>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <div class="panel">
                <h3 style="margin-top:0;">AI Similar Rides</h3>
                <p class="muted" style="margin:0 0 .8rem;font-size:.88rem;">Matched on category, specs, and ride character.</p>
                <div class="stack">
                    @foreach ($related as $item)
                        <a href="{{ route('reviews.show', $item->slug) }}" style="display:block;border-bottom:1px solid var(--line);padding-bottom:.7rem;">
                            <div style="display:flex;justify-content:space-between;gap:1rem;">
                                <strong>{{ $item->bike_name }}</strong>
                                <span class="muted">{{ number_format($item->rating, 1) }}/5</span>
                            </div>
                            @if (!empty($item->ai_reasons))
                                <div class="ai-reason-list" style="margin-top:.35rem;">
                                    @foreach (array_slice($item->ai_reasons, 0, 2) as $reason)
                                        <span>{{ $reason }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
