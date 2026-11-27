@extends('layouts.admin')

@section('title', 'Newsletter — Admin · BikeNix')
@section('heading', 'Newsletter Subscribers')

@section('content')
<div class="admin-panel">
    <div class="admin-panel-head">
        <h2>{{ $subscribers->total() }} subscribers</h2>
    </div>
    <div class="admin-table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Email</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($subscribers as $subscriber)
                    <tr>
                        <td>{{ $subscriber->email }}</td>
                        <td>{{ $subscriber->created_at->format('M j, Y g:i A') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="muted">No newsletter subscribers yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="pagination">{{ $subscribers->links('pagination.simple') }}</div>
@endsection
