@extends('layouts.admin')

@section('title', 'Sign up Admin — BikeNix')
@section('heading', 'Sign up Admin Account')

@section('content')
<div class="admin-form-wrap">
    <form class="admin-panel stack" method="POST" action="{{ route('admin.accounts.store') }}" style="max-width:560px;">
        @csrf
        <p class="muted" style="margin:0;">Create a new admin or rider account. Admins can access this control panel.</p>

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
            <label for="role">Account Type</label>
            <select id="role" name="role" required>
                <option value="admin" @selected(old('role', 'admin') === 'admin')>Admin</option>
                <option value="user" @selected(old('role') === 'user')>Rider</option>
            </select>
            @error('role') <div class="error">{{ $message }}</div> @enderror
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

        <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
            <button class="btn btn-primary" type="submit">Create Account</button>
            <a class="btn btn-ghost" href="{{ route('admin.accounts') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection
