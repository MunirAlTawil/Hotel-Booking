@extends('layouts.app')

@section('title', 'Booking Details')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); color: white;">
                    <h4 class="mb-0">Booking Details #{{ $booking->id }}</h4>
                </div>
                <div class="card-body">
                    @if($booking->status == 'pending')
                        <div class="alert alert-warning" style="background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%); border: 2px solid #ffc107; border-radius: 10px;">
                            <h5 class="alert-heading"><i class="fas fa-clock me-2"></i>Booking Pending Approval</h5>
                            <p class="mb-0">Your booking request is waiting for hotel approval. You will receive a notification once the hotel responds.</p>
                        </div>
                    @elseif($booking->status == 'cancelled')
                        <div class="alert alert-danger" style="background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%); border: 2px solid #dc3545; border-radius: 10px;">
                            <h5 class="alert-heading"><i class="fas fa-times-circle me-2"></i>Booking Rejected</h5>
                            <p class="mb-0">Your booking has been rejected by the hotel. Your payment will be refunded. Please check your notifications for more details.</p>
                        </div>
                    @elseif($booking->status == 'confirmed')
                        <div class="alert alert-success" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); border: 2px solid #28a745; border-radius: 10px;">
                            <h5 class="alert-heading"><i class="fas fa-check-circle me-2"></i>Booking Confirmed</h5>
                            <p class="mb-0">Your booking has been confirmed! We look forward to hosting you.</p>
                        </div>
                    @endif
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5>Hotel Information</h5>
                            <p><strong>Hotel:</strong> {{ $booking->hotel->name }}</p>
                            <p><strong>Location:</strong> {{ $booking->hotel->city }}, {{ $booking->hotel->country }}</p>
                            <p><strong>Address:</strong> {{ $booking->hotel->address }}</p>
                            <p><strong>Phone:</strong> {{ $booking->hotel->phone }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Room Information</h5>
                            <p><strong>Room:</strong> {{ $booking->room->name }}</p>
                            <p><strong>Max Guests:</strong> {{ $booking->room->max_guests }}</p>
                            @if($booking->room->room_number)
                                <p><strong>Room Number:</strong> {{ $booking->room->room_number }}</p>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5>Booking Information</h5>
                            <p><strong>Check-in:</strong> {{ $booking->check_in->format('F d, Y') }}</p>
                            <p><strong>Check-out:</strong> {{ $booking->check_out->format('F d, Y') }}</p>
                            <p><strong>Number of Nights:</strong> 
                                {{ $booking->check_in->diffInDays($booking->check_out) }} nights
                            </p>
                            <p><strong>Guests:</strong> {{ $booking->guests }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Guest Information</h5>
                            <p><strong>Name:</strong> {{ $booking->guest_name }}</p>
                            <p><strong>Email:</strong> {{ $booking->guest_email }}</p>
                            <p><strong>Phone:</strong> {{ $booking->guest_phone }}</p>
                            @if($booking->special_requests)
                                <p><strong>Special Requests:</strong> {{ $booking->special_requests }}</p>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5>Payment Information</h5>
                            @if($booking->payment)
                                <p><strong>Payment Method:</strong> {{ ucfirst($booking->payment->payment_method) }}</p>
                                <p><strong>Amount:</strong> ${{ number_format($booking->payment->amount, 2) }}</p>
                                <p><strong>Status:</strong> 
                                    <span class="badge 
                                        @if($booking->payment->status == 'completed') bg-success
                                        @elseif($booking->payment->status == 'pending') bg-warning
                                        @else bg-danger
                                        @endif">
                                        {{ ucfirst($booking->payment->status) }}
                                    </span>
                                </p>
                                @if($booking->payment->transaction_id)
                                    <p><strong>Transaction ID:</strong> {{ $booking->payment->transaction_id }}</p>
                                @endif
                            @else
                                <p class="text-muted">No payment information available</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <h5>Booking Summary</h5>
                            <p><strong>Total Amount:</strong> ${{ number_format($booking->total_amount, 2) }}</p>
                            <p><strong>Status:</strong> 
                                <span class="badge 
                                    @if($booking->status == 'confirmed') bg-success
                                    @elseif($booking->status == 'pending') bg-warning
                                    @elseif($booking->status == 'cancelled') bg-danger
                                    @else bg-info
                                    @endif">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </p>
                            <p><strong>Booking Date:</strong> {{ $booking->created_at->format('F d, Y h:i A') }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    @if($booking->status == 'confirmed')
                        <a href="{{ route('bookings.pdf', $booking->id) }}" 
                           class="btn btn-primary" 
                           style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border: none;">
                            <i class="fas fa-file-pdf me-2"></i>Download PDF
                        </a>
                    @endif
                    <a href="{{ route('user.bookings') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Bookings
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

