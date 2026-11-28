@extends('layouts.app')

@section('title', 'AI Recommendations — BikeNix')

@section('content')
<div class="container page-hero">
    <div class="eyebrow">AI Recommendation System</div>
    <h1>Find your next ride</h1>
    <p class="muted">Pick a category, budget, and ride style — or describe what you want. BikeNix ranks community bikes using your garage signals, specs, and rider ratings.</p>
</div>

<section class="section" style="padding-top:0;">
    <div class="container">
        <form class="ai-recommend-panel" method="GET" action="{{ route('recommendations.index') }}">
            <div class="ai-filter-grid">
                <div class="field">
                    <label for="ai-category">Category</label>
                    <select id="ai-category" name="category">
                        <option value="">Any category</option>
                        @foreach ($categories as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['category'] ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="ai-budget">Budget</label>
                    <select id="ai-budget" name="max_price">
                        @foreach ($budgetOptions as $value => $label)
                            <option value="{{ $value }}" @selected((string) ($filters['max_price'] ?? '') === (string) $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="ai-focus">Ride style</label>
                    <select id="ai-focus" name="focus">
                        @foreach ($focusOptions as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['focus'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <label class="ai-recommend-label" for="ai-prompt" style="margin-top:1rem;">Or describe it in your own words</label>
            <div class="ai-recommend-row">
                <input
                    id="ai-prompt"
                    type="text"
                    name="q"
                    value="{{ $prompt }}"
                    maxlength="280"
                    placeholder="e.g. Beginner scooter for Yangon traffic under $2000"
                    autocomplete="off"
                >
                <button class="btn btn-primary" type="submit">Recommend</button>
            </div>
            <div class="ai-suggest-row">
                @foreach ($suggestions as $suggestion)
                    <a class="ai-chip" href="{{ route('recommendations.index', ['q' => $suggestion]) }}">{{ $suggestion }}</a>
                @endforeach
            </div>
            <p class="muted ai-meta">
                @if ($personalized)
                    Personalized from your favorites and published reviews.
                @else
                    @auth
                        Save favorites or publish a review to unlock stronger personalization.
                    @else
                        <a href="{{ route('login') }}" style="color:var(--red);font-weight:700;">Log in</a> to personalize from your garage.
                    @endauth
                @endif
                @if ($openaiReady)
                    · OpenAI intent parsing enabled
                @else
                    · On-device intent matching active
                @endif
                @if ($hasFilters)
                    · <a href="{{ route('recommendations.index') }}" style="color:var(--red);font-weight:700;">Clear filters</a>
                @endif
            </p>
        </form>
    </div>
</section>

@if ($hasFilters || $recommendations->isNotEmpty())
<section class="section" style="padding-top:0;">
    <div class="container">
        <div class="ai-intent-banner">
            <div>
                <strong>{{ $hasFilters ? 'Matched your brief' : 'Top AI picks' }}</strong>
                <p class="muted" style="margin:.35rem 0 0;">{{ $intent['summary'] }}</p>
            </div>
            @if (!empty($intent['category']) || !empty($intent['max_price']) || !empty($intent['max_cc']) || !empty($filters['focus']))
                <div class="ai-intent-tags">
                    @if (!empty($intent['category']))
                        <span>{{ \App\Models\BikeReview::CATEGORIES[$intent['category']] ?? $intent['category'] }}</span>
                    @endif
                    @if (!empty($filters['focus']))
                        <span>{{ $focusOptions[$filters['focus']] ?? $filters['focus'] }}</span>
                    @endif
                    @if (!empty($intent['max_price']))
                        <span>Under ${{ number_format($intent['max_price'], 0) }}</span>
                    @endif
                    @if (!empty($intent['min_cc']) || !empty($intent['max_cc']))
                        <span>
                            @if (!empty($intent['min_cc']) && !empty($intent['max_cc']))
                                {{ $intent['min_cc'] }}–{{ $intent['max_cc'] }} cc
                            @elseif (!empty($intent['max_cc']))
                                Under {{ $intent['max_cc'] }} cc
                            @else
                                From {{ $intent['min_cc'] }} cc
                            @endif
                        </span>
                    @endif
                </div>
            @endif
        </div>

        @if ($recommendations->isEmpty())
            <div class="panel">
                <p class="muted" style="margin:0;">No published bikes matched that brief yet. Try a broader filter or <a href="{{ route('reviews.index') }}" style="color:var(--red);font-weight:700;">browse all reviews</a>.</p>
            </div>
        @else
            <div class="bike-grid">
                @foreach ($recommendations as $review)
                    @include('partials.bike-card', [
                        'review' => $review,
                        'aiReasons' => $review->ai_reasons ?? [],
                        'aiScore' => $review->ai_score ?? null,
                    ])
                @endforeach
            </div>
        @endif
    </div>
</section>
@endif
@endsection
