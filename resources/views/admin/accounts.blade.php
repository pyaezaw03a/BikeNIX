@extends('layouts.admin')

@section('title', 'Accounts — Admin · BikeNix')
@section('heading', 'Accounts')

@section('content')
<div class="admin-toolbar">
    <div class="admin-filters" style="margin:0;">
        <a class="{{ $role === '' ? 'active' : '' }}" href="{{ route('admin.accounts') }}">All</a>
        <a class="{{ $role === 'admin' ? 'active' : '' }}" href="{{ route('admin.accounts', ['role' => 'admin']) }}">Admins</a>
        <a class="{{ $role === 'user' ? 'active' : '' }}" href="{{ route('admin.accounts', ['role' => 'user']) }}">Riders</a>
    </div>
    <a class="btn btn-primary btn-sm" href="{{ route('admin.accounts.create') }}">Sign up Admin</a>
</div>

@error('role')
    <div class="flash admin-flash" style="margin-bottom:1rem;">{{ $message }}</div>
@enderror

<div class="admin-panel">
    <div class="admin-table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Posts</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($accounts as $account)
                    <tr>
                        <td>{{ $account->name }}</td>
                            <td>{{ '@'.$account->username }}</td>
                        <td>{{ $account->email }}</td>
                        <td>
                            <span class="status {{ $account->role === 'admin' ? 'status-published' : 'status-under_review' }}">
                                {{ $account->role }}
                            </span>
                        </td>
                        <td>{{ $account->bike_reviews_count }}</td>
                        <td>{{ $account->created_at->format('M j, Y') }}</td>
                        <td>
                            @if ($account->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.accounts.role', $account) }}">
                                    @csrf
                                    @method('PATCH')
                                    @if ($account->role === 'admin')
                                        <input type="hidden" name="role" value="user">
                                        <button class="btn btn-ghost btn-sm" type="submit">Make rider</button>
                                    @else
                                        <input type="hidden" name="role" value="admin">
                                        <button class="btn btn-primary btn-sm" type="submit">Make admin</button>
                                    @endif
                                </form>
                            @else
                                <span class="muted">You</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="muted">No accounts found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="pagination">{{ $accounts->links('pagination.simple') }}</div>
@endsection
