@extends('admin.layouts.master')
@section('title', 'Push Notifications')
@section('after_styles')
@endsection

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Push Notifications</h3>
            <a href="{{ route('admin.manual-notifications.create') }}" class="btn btn-primary">Create Notification</a>
        </div>

        {{-- Filters --}}
        <form method="GET" class="mb-4 row g-3">
            <div class="col-md-2">
                <input type="text" name="title" class="form-control" placeholder="Search Title" value="{{ request('title') }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                    <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="repeat" class="form-select">
                    <option value="">Repeat?</option>
                    <option value="none" {{ request('repeat') == 'none' ? 'selected' : '' }}>None</option>
                    <option value="daily" {{ request('repeat') == 'daily' ? 'selected' : '' }}>Daily</option>
                    <option value="weekly" {{ request('repeat') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                    <option value="monthly" {{ request('repeat') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="priority" class="form-select">
                    <option value="">Priority</option>
                    <option value="1st" {{ request('priority') == '1st' ? 'selected' : '' }}>1st</option>
                    <option value="2nd" {{ request('priority') == '2nd' ? 'selected' : '' }}>2nd</option>
                    <option value="3rd" {{ request('priority') == '3rd' ? 'selected' : '' }}>3rd</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-secondary w-100">Filter</button>
            </div>
        </form>

        {{-- Notification Table --}}
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Platform</th>
                    <th>Segment</th>
                    <th>Schedule Time</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Repeat</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($notifications as $notification)
                    <tr>
                        <td>{{ $notification->title }}</td>
                        <td>{{ ucfirst($notification->target_platform) }}</td>
                        <td>{{ ucfirst($notification->segment_slug) }}</td>

                        <td>{{ $notification->trigger_at ? $notification->trigger_at->format('d M Y, h:i A') : '-' }}</td>
                        <td><span class="badge bg-{{ $notification->status == 'sent' ? 'success' : ($notification->status == 'failed' ? 'danger' : 'warning') }}">
                            {{ ucfirst($notification->status) }}
                        </span></td>
                        <td>{{ $notification->priority ?? '—' }}</td>
                        <td>{{ ucfirst($notification->repeat) }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.manual-notifications.toggle', $notification) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-{{ $notification->is_active ? 'success' : 'secondary' }}">
                                    {{ $notification->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td class="d-flex gap-2">
                            <a href="{{ route('admin.manual-notifications.edit', $notification) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('admin.manual-notifications.destroy', $notification) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center">No notifications found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center">
            {{ $notifications->withQueryString()->links() }}
        </div>
    </div>

@endsection