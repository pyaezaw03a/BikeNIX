@extends('layouts.admin')

@section('title', 'Stories — Admin · BikeNix')
@section('heading', 'Bike Stories')

@section('content')
<div class="admin-filters">
    <a class="{{ $status === '' ? 'active' : '' }}" href="{{ route('admin.stories') }}">All</a>
    <a class="{{ $status === 'live' ? 'active' : '' }}" href="{{ route('admin.stories', ['status' => 'live']) }}">Live</a>
    <a class="{{ $status === 'taken_down' ? 'active' : '' }}" href="{{ route('admin.stories', ['status' => 'taken_down']) }}">Taken down</a>
</div>

<div class="admin-panel">
    <div class="admin-table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Rider</th>
                    <th>Bike</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($stories as $story)
                    <tr>
                        <td>
                            <strong>{{ $story->title }}</strong>
                            <div class="muted" style="font-size:.82rem;">{{ \Illuminate\Support\Str::limit($story->body, 80) }}</div>
                        </td>
                        <td>{{ '@'.$story->user->username }}</td>
                        <td>{{ $story->bike_name ?: '—' }}</td>
                        <td>
                            <span class="status {{ $story->status === 'live' ? 'status-published' : 'status-rejected' }}">
                                {{ str_replace('_', ' ', $story->status) }}
                            </span>
                        </td>
                        <td>{{ $story->created_at->format('M j, Y') }}</td>
                        <td>
                            <div class="table-actions">
                                @if ($story->status === 'live')
                                    <a class="btn btn-ghost btn-sm" href="{{ route('stories.show', $story->slug) }}" target="_blank">Open</a>
                                    <form method="POST" action="{{ route('admin.stories.status', $story) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="taken_down">
                                        <button class="btn btn-ghost btn-sm" type="submit">Take down</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.stories.status', $story) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="live">
                                        <button class="btn btn-primary btn-sm" type="submit">Restore</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">No stories found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="pagination">{{ $stories->links('pagination.simple') }}</div>
@endsection
