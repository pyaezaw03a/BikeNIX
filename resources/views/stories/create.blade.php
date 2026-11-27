@extends('layouts.app')

@section('title', 'Write a Bike Story — BikeNix')

@section('content')
<div class="container page-hero">
    <div class="eyebrow">Community</div>
    <h1>Share Your Bike Story</h1>
    <p class="muted">No admin approval needed — your story goes live right away. Admins can only take it down if needed.</p>
</div>

<section class="section" style="padding-top:0;">
    <div class="container" style="max-width:680px;">
        <form class="form-card stack" method="POST" action="{{ route('stories.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($errors->any())
                <div class="flash" style="width:100%;margin:0;">
                    <ul style="margin:.5rem 0 0;padding-left:1.1rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="field">
                <label for="title">Story Title *</label>
                <input id="title" name="title" value="{{ old('title') }}" required placeholder="My first mountain pass on the R15">
            </div>
            <div class="field">
                <label for="bike_name">Bike (optional)</label>
                <input id="bike_name" name="bike_name" value="{{ old('bike_name') }}" placeholder="Yamaha R15 V4">
            </div>
            <div class="field">
                <label for="body">Your Story *</label>
                <textarea id="body" name="body" required placeholder="Tell riders what happened, how it felt, and what you learned...">{{ old('body') }}</textarea>
            </div>
            <div class="field">
                <label for="photo">Photo (optional)</label>
                <input id="photo" type="file" name="photo" accept="image/*">
            </div>
            <div style="display:flex;gap:.7rem;flex-wrap:wrap;">
                <button class="btn btn-primary" type="submit">Publish Story</button>
                <a class="btn btn-ghost" href="{{ route('stories.index') }}">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection
