@extends('layouts.admin')

@section('title', 'Dashboard — Admin · BikeNix')
@section('heading', 'Dashboard')

@section('content')
<div class="admin-stats admin-stats-wide">
    <div class="admin-stat">
        <strong>{{ $pending }}</strong>
        <div class="muted">Pending reviews</div>
        <a href="{{ route('admin.moderation') }}">Open queue →</a>
    </div>
    <div class="admin-stat">
        <strong>{{ $published }}</strong>
        <div class="muted">Published bikes</div>
        <a href="{{ route('admin.reviews', ['status' => 'published']) }}">View all →</a>
    </div>
    <div class="admin-stat">
        <strong>{{ $rejected }}</strong>
        <div class="muted">Rejected</div>
        <a href="{{ route('admin.reviews', ['status' => 'rejected']) }}">View all →</a>
    </div>
    <div class="admin-stat">
        <strong>{{ $users }}</strong>
        <div class="muted">Riders</div>
        <a href="{{ route('admin.accounts', ['role' => 'user']) }}">Manage →</a>
    </div>
    <div class="admin-stat">
        <strong>{{ $admins }}</strong>
        <div class="muted">Admins</div>
        <a href="{{ route('admin.accounts', ['role' => 'admin']) }}">Manage →</a>
    </div>
    <div class="admin-stat">
        <strong>{{ $subscribers }}</strong>
        <div class="muted">Newsletter</div>
        <a href="{{ route('admin.newsletter') }}">View list →</a>
    </div>
    <div class="admin-stat">
        <strong>{{ $storiesLive }}</strong>
        <div class="muted">Live stories</div>
        <a href="{{ route('admin.stories', ['status' => 'live']) }}">Manage →</a>
    </div>
    <div class="admin-stat">
        <strong>{{ $storiesDown }}</strong>
        <div class="muted">Taken down</div>
        <a href="{{ route('admin.stories', ['status' => 'taken_down']) }}">Review →</a>
    </div>
</div>

<div class="admin-panel">
    <div class="admin-panel-head">
        <h2>Latest Submissions</h2>
        <a class="btn btn-ghost btn-sm" href="{{ route('admin.reviews') }}">All reviews</a>
    </div>
    <div class="admin-table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Bike</th>
                    <th>Rider</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($latest as $review)
                    <tr>
                        <td>
                            <strong>{{ $review->bike_name }}</strong>
                            <div class="muted" style="font-size:.82rem;">{{ $review->title }}</div>
                        </td>
                            <td>{{ '@'.$review->user->username }}</td>
                        <td>{{ $review->categoryLabel() }}</td>
                        <td><span class="status status-{{ $review->status }}">{{ str_replace('_', ' ', $review->status) }}</span></td>
                        <td>{{ $review->created_at->format('M j, Y') }}</td>
                        <td>
                            @if ($review->status === 'published')
                                <a href="{{ route('reviews.show', $review->slug) }}" target="_blank">View</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">No submissions yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
