@extends('layouts.app')

@section('title', $room->name)

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4 border-0 shadow-lg">
                @if($room->image)
                    <img src="{{ asset('storage/' . $room->image) }}" 
                         class="card-img-top" alt="{{ $room->name }}" 
                         style="height: 400px; object-fit: cover;">
                @else
                    <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" 
                         style="height: 400px;">
                        <i class="fas fa-bed fa-5x text-white"></i>
                    </div>
                @endif
                <div class="card-body">
                    <h2 class="card-title">{{ $room->name }}</h2>
                    <p class="text-muted mb-3">
                        <i class="fas fa-hotel me-1"></i>{{ $hotel->name }}
                    </p>
                    <p class="card-text">{{ $room->description }}</p>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <p><i class="fas fa-users me-2 text-primary"></i><strong>Max Guests:</strong> {{ $room->max_guests }}</p>
                            <p><i class="fas fa-dollar-sign me-2 text-primary"></i><strong>Price per Night:</strong> ${{ number_format($room->price_per_night, 2) }}</p>
                            @if($room->room_number)
                                <p><i class="fas fa-door-open me-2 text-primary"></i><strong>Room Number:</strong> {{ $room->room_number }}</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <p><strong>Status:</strong> 
                                <span class="badge 
                                    @if($room->status == 'available') bg-success
                                    @elseif($room->status == 'booked') bg-danger
                                    @else bg-warning
                                    @endif">
                                    {{ ucfirst($room->status) }}
                                </span>
                            </p>
                            @if($room->features)
                                <p><strong>Features:</strong></p>
                                <div>
                                    @if(is_array($room->features))
                                        @foreach($room->features as $feature)
                                            <span class="badge bg-info me-1 mb-1">{{ $feature }}</span>
                                        @endforeach
                                    @else
                                        <span class="badge bg-info">{{ $room->features }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-lg">
                <div class="card-header" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); color: white;">
                    <h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Book This Room</h5>
                </div>
                <div class="card-body">
                    @auth
                        @if(Auth::user()->isUser())
                            <form method="POST" action="{{ route('bookings.store') }}" id="bookingForm">
                                @csrf
                                <input type="hidden" name="room_id" value="{{ $room->id }}">
                                
                                <div class="mb-3">
                                    <label for="check_in" class="form-label">Check-in Date</label>
                                    <input type="date" class="form-control @error('check_in') is-invalid @enderror" 
                                           id="check_in" name="check_in" 
                                           min="{{ date('Y-m-d', strtotime('+1 day')) }}" 
                                           required>
                                    @error('check_in')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="check_out" class="form-label">Check-out Date</label>
                                    <input type="date" class="form-control @error('check_out') is-invalid @enderror" 
                                           id="check_out" name="check_out" required>
                                    @error('check_out')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="guests" class="form-label">Number of Guests</label>
                                    <input type="number" class="form-control @error('guests') is-invalid @enderror" 
                                           id="guests" name="guests" min="1" max="{{ $room->max_guests }}" 
                                           value="1" required>
                                    @error('guests')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="guest_name" class="form-label">Guest Name</label>
                                    <input type="text" class="form-control @error('guest_name') is-invalid @enderror" 
                                           id="guest_name" name="guest_name" 
                                           value="{{ Auth::user()->name }}" required>
                                    @error('guest_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="guest_email" class="form-label">Guest Email</label>
                                    <input type="email" class="form-control @error('guest_email') is-invalid @enderror" 
                                           id="guest_email" name="guest_email" 
                                           value="{{ Auth::user()->email }}" required>
                                    @error('guest_email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="guest_phone" class="form-label">Guest Phone</label>
                                    <input type="text" class="form-control @error('guest_phone') is-invalid @enderror" 
                                           id="guest_phone" name="guest_phone" 
                                           value="{{ Auth::user()->phone }}" required>
                                    @error('guest_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Payment Method <span class="text-danger">*</span></label>
                                    <div class="payment-method-selector">
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <input type="radio" class="btn-check" name="payment_method" id="payment_card" value="card" required>
                                                <label class="btn btn-outline-primary w-100 payment-option" for="payment_card" style="border-radius: 10px; padding: 15px; transition: all 0.3s ease;">
                                                    <i class="fas fa-credit-card fa-2x mb-2"></i><br>
                                                    <span>Card</span>
                                                </label>
                                            </div>
                                            <div class="col-6">
                                                <input type="radio" class="btn-check" name="payment_method" id="payment_cash" value="cash" required>
                                                <label class="btn btn-outline-primary w-100 payment-option" for="payment_cash" style="border-radius: 10px; padding: 15px; transition: all 0.3s ease;">
                                                    <i class="fas fa-money-bill-wave fa-2x mb-2"></i><br>
                                                    <span>Cash</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    @error('payment_method')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Card Payment Details -->
                                <div id="cardPaymentDetails" class="card-payment-section" style="display: none; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 20px; border-radius: 12px; margin-bottom: 20px; border: 2px solid var(--primary-color);">
                                    <h6 class="mb-3" style="color: var(--primary-color);"><i class="fas fa-credit-card me-2"></i>Card Information</h6>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Card Type <span class="text-danger">*</span></label>
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <input type="radio" class="btn-check" name="card_type" id="card_visa" value="visa">
                                                <label class="btn btn-outline-primary w-100 card-type-option" for="card_visa" style="border-radius: 8px; padding: 12px; transition: all 0.3s ease; background: white;">
                                                    <img src="https://img.icons8.com/color/48/000000/visa.png" alt="Visa" style="width: 40px; height: 30px; object-fit: contain;">
                                                    <div class="mt-1"><small>Visa</small></div>
                                                </label>
                                            </div>
                                            <div class="col-6">
                                                <input type="radio" class="btn-check" name="card_type" id="card_mastercard" value="mastercard">
                                                <label class="btn btn-outline-primary w-100 card-type-option" for="card_mastercard" style="border-radius: 8px; padding: 12px; transition: all 0.3s ease; background: white;">
                                                    <img src="https://img.icons8.com/color/48/000000/mastercard.png" alt="Mastercard" style="width: 40px; height: 30px; object-fit: contain;">
                                                    <div class="mt-1"><small>Mastercard</small></div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="card_number" class="form-label">Card Number <span class="text-danger">*</span></label>
                                        <input type="text" 
                                               class="form-control @error('card_number') is-invalid @enderror" 
                                               id="card_number" 
                                               name="card_number" 
                                               placeholder="1234 5678 9012 3456"
                                               maxlength="19"
                                               pattern="[0-9\s]{13,19}">
                                        @error('card_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="card_expiry" class="form-label">Expiry Date <span class="text-danger">*</span></label>
                                            <input type="text" 
                                                   class="form-control @error('card_expiry') is-invalid @enderror" 
                                                   id="card_expiry" 
                                                   name="card_expiry" 
                                                   placeholder="MM/YY"
                                                   maxlength="5"
                                                   pattern="[0-9]{2}/[0-9]{2}">
                                            @error('card_expiry')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="card_cvv" class="form-label">CVV <span class="text-danger">*</span></label>
                                            <input type="text" 
                                                   class="form-control @error('card_cvv') is-invalid @enderror" 
                                                   id="card_cvv" 
                                                   name="card_cvv" 
                                                   placeholder="123"
                                                   maxlength="4"
                                                   pattern="[0-9]{3,4}">
                                            @error('card_cvv')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="card_holder_name" class="form-label">Card Holder Name <span class="text-danger">*</span></label>
                                        <input type="text" 
                                               class="form-control @error('card_holder_name') is-invalid @enderror" 
                                               id="card_holder_name" 
                                               name="card_holder_name" 
                                               placeholder="John Doe"
                                               value="{{ Auth::user()->name }}">
                                        @error('card_holder_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="special_requests" class="form-label">Special Requests (Optional)</label>
                                    <textarea class="form-control" id="special_requests" name="special_requests" 
                                              rows="3"></textarea>
                                </div>

                                <div class="alert alert-info" style="background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%); border: none; border-radius: 10px;">
                                    <strong><i class="fas fa-info-circle me-2"></i>Price per Night:</strong> ${{ number_format($room->price_per_night, 2) }}
                                </div>

                                <button type="submit" class="btn btn-primary w-100" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border: none; padding: 12px; border-radius: 10px; font-weight: 600;">
                                    <i class="fas fa-calendar-check me-2"></i>Confirm Booking
                                </button>
                            </form>
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Only regular users can book rooms. Please login with a user account.
                            </div>
                        @endif
                    @else
                        <div class="alert alert-info" style="background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%); border: none; border-radius: 10px;">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Login Required</strong><br>
                            Please <a href="{{ route('login') }}" class="text-decoration-none fw-bold">login</a> or 
                            <a href="{{ route('register') }}" class="text-decoration-none fw-bold">register</a> to complete your booking.
                        </div>
                        <div class="text-center">
                            <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-2" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border: none;">
                                <i class="fas fa-sign-in-alt me-2"></i>Login to Book
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-primary w-100">
                                <i class="fas fa-user-plus me-2"></i>Create Account
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>

@section('styles')
<style>
    .payment-option:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(5, 119, 7, 0.3);
    }
    
    .btn-check:checked + .payment-option {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%) !important;
        color: white !important;
        border-color: var(--primary-color) !important;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(5, 119, 7, 0.4);
    }
    
    .card-type-option:hover {
        transform: translateY(-2px);
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    
    .btn-check:checked + .card-type-option {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%) !important;
        border-color: var(--primary-color) !important;
        color: white !important;
    }
    
    .card-payment-section {
        animation: slideDown 0.3s ease-out;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    #card_number, #card_expiry, #card_cvv, #card_holder_name {
        transition: all 0.3s ease;
    }
    
    #card_number:focus, #card_expiry:focus, #card_cvv:focus, #card_holder_name:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(5, 119, 7, 0.25);
        transform: translateY(-2px);
    }
</style>
@endsection

@section('scripts')
<script>
    document.getElementById('check_in').addEventListener('change', function() {
        const checkIn = new Date(this.value);
        checkIn.setDate(checkIn.getDate() + 1);
        document.getElementById('check_out').min = checkIn.toISOString().split('T')[0];
    });

    // Show/hide card payment details
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const cardDetails = document.getElementById('cardPaymentDetails');
            if (this.value === 'card') {
                cardDetails.style.display = 'block';
                // Make card fields required
                document.getElementById('card_number').required = true;
                document.getElementById('card_expiry').required = true;
                document.getElementById('card_cvv').required = true;
                document.getElementById('card_holder_name').required = true;
                document.getElementById('card_visa').required = true;
            } else {
                cardDetails.style.display = 'none';
                // Remove required from card fields
                document.getElementById('card_number').required = false;
                document.getElementById('card_expiry').required = false;
                document.getElementById('card_cvv').required = false;
                document.getElementById('card_holder_name').required = false;
                document.getElementById('card_visa').required = false;
            }
        });
    });

    // Format card number
    document.getElementById('card_number')?.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\s/g, '');
        let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
        e.target.value = formattedValue;
    });

    // Format expiry date
    document.getElementById('card_expiry')?.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length >= 2) {
            value = value.substring(0, 2) + '/' + value.substring(2, 4);
        }
        e.target.value = value;
    });

    // Only numbers for CVV
    document.getElementById('card_cvv')?.addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/\D/g, '');
    });
</script>
@endsection
@endsection
