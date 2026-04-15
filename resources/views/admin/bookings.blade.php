@extends('layouts.app')

@section('title', 'All Bookings')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 sidebar">
            <nav class="nav flex-column">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a class="nav-link" href="{{ route('admin.users') }}">
                    <i class="fas fa-users"></i> Users
                </a>
                <a class="nav-link" href="{{ route('admin.hotels') }}">
                    <i class="fas fa-hotel"></i> Hotels
                </a>
                <a class="nav-link" href="{{ route('admin.rooms') }}">
                    <i class="fas fa-bed"></i> All Rooms
                </a>
                <a class="nav-link active" href="{{ route('admin.bookings') }}">
                    <i class="fas fa-calendar-check"></i> Bookings
                </a>
                <a class="nav-link" href="{{ route('admin.settings') }}">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </nav>
        </div>
        <div class="col-md-9 py-4">
            <h2 class="mb-4"><i class="fas fa-calendar-check me-2"></i>All Bookings</h2>
            
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Hotel</th>
                                    <th>Room</th>
                                    <th>Check-in</th>
                                    <th>Check-out</th>
                                    <th>Guests</th>
                                    <th>Total</th>
                                    <th>Admin Commission</th>
                                    <th>Hotel Amount</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookings as $booking)
                                    <tr>
                                        <td>#{{ $booking->id }}</td>
                                        <td>{{ $booking->user->name }}</td>
                                        <td>{{ $booking->hotel->name }}</td>
                                        <td>{{ $booking->room->name }}</td>
                                        <td>{{ $booking->check_in->format('M d, Y') }}</td>
                                        <td>{{ $booking->check_out->format('M d, Y') }}</td>
                                        <td>{{ $booking->guests }}</td>
                                        <td>${{ number_format($booking->total_amount, 2) }}</td>
                                        <td>${{ number_format($booking->admin_commission, 2) }}</td>
                                        <td>${{ number_format($booking->hotel_amount, 2) }}</td>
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
                                            @if($booking->payment)
                                                <span class="badge bg-info">{{ ucfirst($booking->payment->payment_method) }}</span>
                                            @else
                                                <span class="badge bg-secondary">N/A</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="12" class="text-center">No bookings found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $bookings->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

