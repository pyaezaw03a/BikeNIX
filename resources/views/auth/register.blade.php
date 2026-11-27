@extends('layouts.app')

@section('title', 'Join BikeNix')

@section('content')
<div class="auth-wrap">
    <form class="auth-card stack" method="POST" action="{{ route('register') }}">
        @csrf
        <div>
            <div class="eyebrow">Join the garage</div>
            <h1>Create Account</h1>
            <p class="muted" style="margin:0;">Sign up to post reviews about your motorcycle.</p>
        </div>
        <div class="field">
            <label for="name">Full Name</label>
            <input id="name" name="name" value="{{ old('name') }}" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="username">Username</label>
            <input id="username" name="username" value="{{ old('username') }}" required>
            @error('username') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            @error('password') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>
        </div>
        <button class="btn btn-primary" type="submit">Create Account</button>
        <p class="muted" style="margin:0;">Already riding with us? <a href="{{ route('login') }}" style="color:var(--red);font-weight:700;">Log in</a></p>
    </form>
</div>
@endsection
