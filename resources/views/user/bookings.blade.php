@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 sidebar">
            <nav class="nav flex-column">
                <a class="nav-link" href="{{ route('user.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a class="nav-link active" href="{{ route('user.bookings') }}">
                    <i class="fas fa-calendar-check"></i> My Bookings
                </a>
                <a class="nav-link" href="{{ route('user.notifications') }}">
                    <i class="fas fa-bell"></i> Notifications
                </a>
                <a class="nav-link" href="{{ route('user.profile') }}">
                    <i class="fas fa-user"></i> Profile
                </a>
            </nav>
        </div>
        <div class="col-md-9 py-4">
            <h2 class="mb-4"><i class="fas fa-calendar-check me-2"></i>My Bookings</h2>
            
            <div class="card">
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
                                        <th>Guests</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookings as $booking)
                                        <tr>
                                            <td>#{{ $booking->id }}</td>
                                            <td>{{ $booking->hotel->name }}</td>
                                            <td>{{ $booking->room->name }}</td>
                                            <td>{{ $booking->check_in->format('M d, Y') }}</td>
                                            <td>{{ $booking->check_out->format('M d, Y') }}</td>
                                            <td>{{ $booking->guests }}</td>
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
                        <div class="mt-3">
                            {{ $bookings->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">No bookings found</h4>
                            <p class="text-muted">Start exploring hotels and make your first booking!</p>
                            <a href="{{ route('hotels.index') }}" class="btn btn-primary mt-3">
                                <i class="fas fa-search me-2"></i>Browse Hotels
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

