@extends('layouts.app')

@section('title', 'Hotel Bookings')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 sidebar">
            <nav class="nav flex-column">
                <a class="nav-link" href="{{ route('hotel.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a class="nav-link" href="{{ route('hotel.profile.edit') }}">
                    <i class="fas fa-hotel"></i> Hotel Profile
                </a>
                <a class="nav-link" href="{{ route('hotel.rooms') }}">
                    <i class="fas fa-bed"></i> Rooms
                </a>
                <a class="nav-link active" href="{{ route('hotel.bookings') }}">
                    <i class="fas fa-calendar-check"></i> Bookings
                </a>
                <a class="nav-link" href="{{ route('hotel.financial-reports') }}">
                    <i class="fas fa-chart-line"></i> Financial Reports
                </a>
            </nav>
        </div>
        <div class="col-md-9 py-4">
            <h2 class="mb-4"><i class="fas fa-calendar-check me-2"></i>Hotel Bookings</h2>
            
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Guest Name</th>
                                    <th>Room</th>
                                    <th>Check-in</th>
                                    <th>Check-out</th>
                                    <th>Guests</th>
                                    <th>Total Amount</th>
                                    <th>Hotel Amount</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookings as $booking)
                                    <tr>
                                        <td>#{{ $booking->id }}</td>
                                        <td>{{ $booking->guest_name }}</td>
                                        <td>{{ $booking->room->name }}</td>
                                        <td>{{ $booking->check_in->format('M d, Y') }}</td>
                                        <td>{{ $booking->check_out->format('M d, Y') }}</td>
                                        <td>{{ $booking->guests }}</td>
                                        <td>${{ number_format($booking->total_amount, 2) }}</td>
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
                                                <span class="badge 
                                                    @if($booking->payment->status == 'completed') bg-success
                                                    @elseif($booking->payment->status == 'pending') bg-warning
                                                    @else bg-danger
                                                    @endif">
                                                    {{ ucfirst($booking->payment->payment_method) }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($booking->status == 'pending')
                                                <div class="d-flex gap-2">
                                                    <form action="{{ route('hotel.bookings.approve', $booking->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" 
                                                                class="btn btn-sm btn-success" 
                                                                onclick="return confirm('Are you sure you want to approve this booking?')">
                                                            <i class="fas fa-check"></i> Approve
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('hotel.bookings.reject', $booking->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" 
                                                                class="btn btn-sm btn-danger" 
                                                                onclick="return confirm('Are you sure you want to reject this booking? The payment will be refunded.')">
                                                            <i class="fas fa-times"></i> Reject
                                                        </button>
                                                    </form>
                                                </div>
                                            @elseif($booking->status == 'confirmed')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle"></i> Approved
                                                </span>
                                            @elseif($booking->status == 'cancelled')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-times-circle"></i> Rejected
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center">No bookings found</td>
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

