<article class="bike-card">
    <div class="bike-media media-frame">
        <span class="bike-badge">{{ $review->categoryLabel() }}</span>
        @if (!empty($aiScore ?? null))
            <span class="bike-ai-badge">AI {{ number_format(min(99, max(55, ($aiScore ?? 0) * 28)), 0) }}% match</span>
        @endif
        <img src="{{ $review->displayImage() }}" alt="{{ $review->bike_name }}" loading="lazy">
    </div>
    <div class="bike-body">
        <div>
            <h3>{{ $review->bike_name }}</h3>
            <div class="bike-price">{{ $review->formattedPrice() }} · {{ number_format($review->rating, 1) }}/5</div>
            @if ($review->brand)
                <div class="muted" style="font-size:.82rem;">{{ $review->brand }}</div>
            @endif
            @if (!empty($aiReasons ?? []))
                <div class="ai-reason-list">
                    @foreach (array_slice($aiReasons ?? [], 0, 2) as $reason)
                        <span>{{ $reason }}</span>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="bike-specs">
            <div><span>Engine</span><strong>{{ $review->engine_cc ? $review->engine_cc.'cc' : '—' }}</strong></div>
            <div><span>Weight</span><strong>{{ $review->weight_kg ? $review->weight_kg.'kg' : '—' }}</strong></div>
            <div><span>Top Speed</span><strong>{{ $review->top_speed_kmh ? $review->top_speed_kmh.'km/h' : '—' }}</strong></div>
        </div>
        <div class="bike-card-actions">
            <a class="btn btn-dark btn-sm bike-card-cta" href="{{ route('reviews.show', $review->slug) }}">View Details</a>
            <a class="btn btn-ghost btn-sm" href="{{ route('compare.add', $review) }}">Compare</a>
            @auth
                <form method="POST" action="{{ route('favorites.toggle', $review) }}">
                    @csrf
                    <button class="btn btn-ghost btn-sm" type="submit">
                        {{ auth()->user()->hasFavorited($review) ? 'Saved' : 'Save' }}
                    </button>
                </form>
            @endauth
        </div>
    </div>
</article>
