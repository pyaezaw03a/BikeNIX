@extends('layouts.admin')

@section('title', 'All Reviews — Admin · BikeNix')
@section('heading', 'All Reviews')

@section('content')
<div class="admin-filters">
    <a class="{{ $status === '' ? 'active' : '' }}" href="{{ route('admin.reviews') }}">All</a>
    <a class="{{ $status === 'under_review' ? 'active' : '' }}" href="{{ route('admin.reviews', ['status' => 'under_review']) }}">Under review</a>
    <a class="{{ $status === 'published' ? 'active' : '' }}" href="{{ route('admin.reviews', ['status' => 'published']) }}">Published</a>
    <a class="{{ $status === 'rejected' ? 'active' : '' }}" href="{{ route('admin.reviews', ['status' => 'rejected']) }}">Rejected</a>
</div>

<div class="admin-panel">
    <div class="admin-table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Bike</th>
                    <th>Rider</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td>
                            <strong>{{ $review->bike_name }}</strong>
                            <div class="muted" style="font-size:.82rem;">{{ $review->categoryLabel() }}</div>
                        </td>
                        <td>{{ '@'.$review->user->username }}</td>
                        <td><span class="status status-{{ $review->status }}">{{ str_replace('_', ' ', $review->status) }}</span></td>
                        <td>{{ $review->created_at->format('M j, Y') }}</td>
                        <td>
                            <div class="table-actions">
                                @if ($review->status !== 'published')
                                    <form method="POST" action="{{ route('admin.reviews.status', $review) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="published">
                                        <button class="btn btn-primary btn-sm" type="submit">Publish</button>
                                    </form>
                                @endif
                                @if ($review->status !== 'rejected')
                                    <form method="POST" action="{{ route('admin.reviews.status', $review) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button class="btn btn-ghost btn-sm" type="submit">Reject</button>
                                    </form>
                                @endif
                                @if ($review->status !== 'under_review')
                                    <form method="POST" action="{{ route('admin.reviews.status', $review) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="under_review">
                                        <button class="btn btn-ghost btn-sm" type="submit">Queue</button>
                                    </form>
                                @endif
                                @if ($review->status === 'published')
                                    <a class="btn btn-ghost btn-sm" href="{{ route('reviews.show', $review->slug) }}" target="_blank">Open</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted">No reviews found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="pagination">{{ $reviews->links('pagination.simple') }}</div>
@endsection
