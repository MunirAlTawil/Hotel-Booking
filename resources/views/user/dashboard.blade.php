@extends('layouts.app')

@section('title', 'My Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 sidebar">
            <nav class="nav flex-column">
                <a class="nav-link active" href="{{ route('user.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a class="nav-link" href="{{ route('user.bookings') }}">
                    <i class="fas fa-calendar-check"></i> My Bookings
                </a>
                <a class="nav-link" href="{{ route('user.notifications') }}">
                    <i class="fas fa-bell"></i> Notifications
                                    @if($unreadCount > 0)
                                        <span class="badge bg-danger ms-2">{{ $unreadCount }}</span>
                                    @endif
                </a>
                <a class="nav-link" href="{{ route('user.profile') }}">
                    <i class="fas fa-user"></i> Profile
                </a>
            </nav>
        </div>
        <div class="col-md-9 py-4">
            <h2 class="mb-4"><i class="fas fa-tachometer-alt me-2"></i>My Dashboard</h2>
            
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-value">{{ $bookings->total() }}</div>
                        <div class="stat-label">Total Bookings</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-value">{{ $unreadCount }}</div>
                        <div class="stat-label">Unread Notifications</div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Recent Bookings</h5>
                </div>
                <div class="card-body">
                    @if($bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Hotel</th>
                                        <th>Room</th>
                                        <th>Check-in</th>
                                        <th>Check-out</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookings->take(5) as $booking)
                                        <tr>
                                            <td>#{{ $booking->id }}</td>
                                            <td>{{ $booking->hotel->name }}</td>
                                            <td>{{ $booking->room->name }}</td>
                                            <td>{{ $booking->check_in->format('M d, Y') }}</td>
                                            <td>{{ $booking->check_out->format('M d, Y') }}</td>
                                            <td>${{ number_format($booking->total_amount, 2) }}</td>
                                            <td>
                                                <span class="badge 
                                                    @if($booking->status == 'confirmed') bg-success
                                                    @elseif($booking->status == 'pending') bg-warning
                                                    @elseif($booking->status == 'cancelled') bg-danger
                                                    @else bg-info
                                                    @endif">
                                                    {{ ucfirst($booking->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('user.bookings.show', $booking->id) }}" 
                                                   class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('user.bookings') }}" class="btn btn-outline-primary">
                                View All Bookings
                            </a>
                        </div>
                    @else
                        <p class="text-center text-muted">No bookings yet. 
                            <a href="{{ route('hotels.index') }}">Browse hotels</a> to make your first booking.
                        </p>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Notifications</h5>
                </div>
                <div class="card-body">
                    @if($notifications->count() > 0)
                        <div class="list-group">
                            @foreach($notifications as $notification)
                                <div class="list-group-item {{ !$notification->is_read ? 'bg-light' : '' }}">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">{{ $notification->title }}</h6>
                                            <p class="mb-1">{{ $notification->message }}</p>
                                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                        </div>
                                        @if(!$notification->is_read)
                                            <span class="badge bg-primary">New</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('user.notifications') }}" class="btn btn-outline-primary">
                                View All Notifications
                            </a>
                        </div>
                    @else
                        <p class="text-center text-muted">No notifications</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

