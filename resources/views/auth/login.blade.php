@extends('layouts.app')

@section('title', 'Log in — BikeNix')

@section('content')
<div class="auth-wrap">
    <form class="auth-card stack" method="POST" action="{{ route('login') }}">
        @csrf
        <div>
            <div class="eyebrow">Welcome back</div>
            <h1>Rider Login</h1>
            <p class="muted" style="margin:0;">Access your garage and post bike reviews.</p>
        </div>
        <div class="field">
            <label for="login">Email or Username</label>
            <input id="login" name="login" value="{{ old('login') }}" required autofocus>
            @error('login') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </div>
        <label style="display:flex;align-items:center;gap:.5rem;font-weight:500;">
            <input type="checkbox" name="remember" value="1"> Remember me
        </label>
        <button class="btn btn-primary" type="submit">Log in</button>
        <p class="muted" style="margin:0;">New rider? <a href="{{ route('register') }}" style="color:var(--red);font-weight:700;">Create an account</a></p>
    </form>
</div>
@endsection
