@extends('layouts.app')

@section('title', 'Post Your Bike — BikeNix')

@section('content')
<div class="container page-hero">
    <div class="eyebrow">Rider Submission</div>
    <h1>Post Your Bike</h1>
    <p class="muted">A short review is enough. Admins will check it before it goes live.</p>
</div>

<section class="section" style="padding-top:0;">
    <div class="container" style="max-width:640px;">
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

            <div class="field">
                <label for="bike_name">Bike Name *</label>
                <input id="bike_name" name="bike_name" value="{{ old('bike_name') }}" required placeholder="Yamaha R15 V4">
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
                <label for="title">Review Title *</label>
                <input id="title" name="title" value="{{ old('title') }}" required placeholder="Great for city rides">
            </div>

            <div class="field">
                <label for="body">Your Review *</label>
                <textarea id="body" name="body" required placeholder="How does it feel to ride?">{{ old('body') }}</textarea>
            </div>

            <div class="field">
                <label for="rating">Overall Rating (1–5) *</label>
                <input id="rating" type="number" step="0.1" min="1" max="5" name="rating" value="{{ old('rating', 4) }}" required>
            </div>

            <div class="field">
                <label for="photo">Bike Photo (optional)</label>
                <input id="photo" type="file" name="photo" accept="image/*">
                <p class="muted" style="margin:.4rem 0 0;font-size:.82rem;">Any photo size or orientation is fine — cards auto-crop to a matching banner.</p>
            </div>

            <div style="display:flex;gap:.7rem;flex-wrap:wrap;">
                <button class="btn btn-primary" type="submit">Submit for Review</button>
                <a class="btn btn-ghost" href="{{ route('account') }}">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection
