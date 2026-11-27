@php
    $img = $review->photoUrl() ?: asset('images/bike-placeholder.svg');
@endphp
<article class="bike-card">
    <div class="bike-media">
        <span class="bike-badge">{{ $review->categoryLabel() }}</span>
        <img src="{{ $img }}" alt="{{ $review->bike_name }}">
    </div>
    <div class="bike-body">
        <div>
            <h3>{{ $review->bike_name }}</h3>
            <div class="bike-price">{{ $review->formattedPrice() }} · {{ number_format($review->rating, 1) }}/5</div>
        </div>
        <div class="bike-specs">
            <div><span>Engine</span><strong>{{ $review->engine_cc ? $review->engine_cc.'cc' : '—' }}</strong></div>
            <div><span>Weight</span><strong>{{ $review->weight_kg ? $review->weight_kg.'kg' : '—' }}</strong></div>
            <div><span>Top Speed</span><strong>{{ $review->top_speed_kmh ? $review->top_speed_kmh.'km/h' : '—' }}</strong></div>
        </div>
        <a class="btn {{ $loop->iteration === 1 ? 'btn-primary' : 'btn-dark' }} btn-sm" href="{{ route('reviews.show', $review->slug) }}">
            View Details
        </a>
    </div>
</article>
