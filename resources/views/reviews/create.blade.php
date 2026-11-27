@extends('layouts.app')

@section('title', 'Write a Review — BikeNix')

@section('content')
<div class="container page-hero">
    <div class="eyebrow">Rider Review</div>
    <h1>Post Your Bike Review</h1>
    <p class="muted">Share ownership experience with ratings, specs, and photos. Reviews are moderated before going live.</p>
</div>

<section class="section" style="padding-top:0;">
    <div class="container" style="max-width:760px;">
        <form class="form-card stack" method="POST" action="{{ route('reviews.store') }}" enctype="multipart/form-data">
            @csrf

            @if ($errors->any())
                <div class="flash" style="width:100%;margin:0;">
                    Please fix the fields below.
                    <ul style="margin:.5rem 0 0;padding-left:1.1rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-grid">
                <div class="field">
                    <label for="bike_name">Bike Name *</label>
                    <input id="bike_name" name="bike_name" value="{{ old('bike_name') }}" required placeholder="Yamaha R15 V4">
                </div>
                <div class="field">
                    <label for="brand">Brand</label>
                    <input id="brand" name="brand" value="{{ old('brand') }}" placeholder="Yamaha">
                </div>
                <div class="field">
                    <label for="category">Category *</label>
                    <select id="category" name="category" required>
                        @foreach ($categories as $key => $label)
                            <option value="{{ $key }}" @selected(old('category') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="year">Year</label>
                    <input id="year" type="number" name="year" value="{{ old('year') }}" min="1970" max="{{ date('Y') + 1 }}">
                </div>
                <div class="field">
                    <label for="engine_cc">Engine (cc)</label>
                    <input id="engine_cc" type="number" name="engine_cc" value="{{ old('engine_cc') }}">
                </div>
                <div class="field">
                    <label for="horsepower">Horsepower</label>
                    <input id="horsepower" type="number" step="0.1" name="horsepower" value="{{ old('horsepower') }}">
                </div>
                <div class="field">
                    <label for="weight_kg">Weight (kg)</label>
                    <input id="weight_kg" type="number" name="weight_kg" value="{{ old('weight_kg') }}">
                </div>
                <div class="field">
                    <label for="top_speed_kmh">Top Speed (km/h)</label>
                    <input id="top_speed_kmh" type="number" name="top_speed_kmh" value="{{ old('top_speed_kmh') }}">
                </div>
                <div class="field">
                    <label for="price">Price (USD)</label>
                    <input id="price" type="number" step="0.01" name="price" value="{{ old('price') }}">
                </div>
                <div class="field">
                    <label for="ownership">Ownership</label>
                    <input id="ownership" name="ownership" value="{{ old('ownership') }}" placeholder="1 year / currently owned">
                </div>
                <div class="field full">
                    <label for="title">Review Title *</label>
                    <input id="title" name="title" value="{{ old('title') }}" required>
                </div>
                <div class="field full">
                    <label for="body">Your Review *</label>
                    <textarea id="body" name="body" required>{{ old('body') }}</textarea>
                </div>
                <div class="field">
                    <label for="pros">Pros (one per line)</label>
                    <textarea id="pros" name="pros">{{ old('pros') }}</textarea>
                </div>
                <div class="field">
                    <label for="cons">Cons (one per line)</label>
                    <textarea id="cons" name="cons">{{ old('cons') }}</textarea>
                </div>

                @foreach (['power' => 'Engine / Power', 'handling' => 'Handling', 'comfort' => 'Comfort', 'design' => 'Design', 'value' => 'Value'] as $key => $label)
                    <div class="field">
                        <label for="rating_{{ $key }}">{{ $label }} (1–5) *</label>
                        <input id="rating_{{ $key }}" type="number" step="0.1" min="1" max="5" name="rating_{{ $key }}" value="{{ old('rating_'.$key, 4) }}" required>
                    </div>
                @endforeach

                <div class="field full">
                    <label for="photo">Bike Photo</label>
                    <input id="photo" type="file" name="photo" accept="image/*">
                    <p class="muted" style="margin:.4rem 0 0;font-size:.82rem;">Any photo size or orientation is fine — cards auto-crop to a matching banner.</p>
                </div>
            </div>

            <div style="display:flex;gap:.7rem;flex-wrap:wrap;">
                <button class="btn btn-primary" type="submit">Submit for Review</button>
                <a class="btn btn-ghost" href="{{ route('account') }}">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection
