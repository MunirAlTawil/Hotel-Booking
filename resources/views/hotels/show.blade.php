@extends('layouts.app')

@section('title', $hotel->name)

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                @if($hotel->image)
                    <img src="{{ asset('storage/' . $hotel->image) }}" 
                         class="card-img-top" alt="{{ $hotel->name }}" 
                         style="height: 400px; object-fit: cover;">
                @else
                    <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" 
                         style="height: 400px;">
                        <i class="fas fa-hotel fa-5x text-white"></i>
                    </div>
                @endif
                <div class="card-body">
                    <h2 class="card-title">{{ $hotel->name }}</h2>
                    <div class="mb-3">
                        @for($i = 0; $i < $hotel->star_rating; $i++)
                            <i class="fas fa-star text-warning"></i>
                        @endfor
                    </div>
                    <p class="card-text">{{ $hotel->description }}</p>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <p><i class="fas fa-map-marker-alt me-2 text-primary"></i><strong>Address:</strong><br>
                            {{ $hotel->address }}, {{ $hotel->city }}, {{ $hotel->country }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><i class="fas fa-phone me-2 text-primary"></i><strong>Phone:</strong><br>
                            {{ $hotel->phone }}</p>
                            <p><i class="fas fa-envelope me-2 text-primary"></i><strong>Email:</strong><br>
                            {{ $hotel->email }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Hotel Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Location:</strong><br>{{ $hotel->city }}, {{ $hotel->country }}</p>
                    <p><strong>Total Rooms:</strong> {{ $hotel->rooms->count() }}</p>
                    <p><strong>Star Rating:</strong> 
                        @for($i = 0; $i < $hotel->star_rating; $i++)
                            <i class="fas fa-star text-warning"></i>
                        @endfor
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <h3 class="mb-4">Available Rooms</h3>
            @if($hotel->rooms->count() > 0)
                <div class="row g-4">
                    @foreach($hotel->rooms as $room)
                        <div class="col-md-6">
                            <div class="card h-100">
                                @if($room->image)
                                    <img src="{{ asset('storage/' . $room->image) }}" 
                                         class="card-img-top" alt="{{ $room->name }}" 
                                         style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" 
                                         style="height: 200px;">
                                        <i class="fas fa-bed fa-3x text-white"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title">{{ $room->name }}</h5>
                                    <p class="card-text text-muted">
                                        {{ Str::limit($room->description, 100) }}
                                    </p>
                                    <p class="mb-2">
                                        <i class="fas fa-users me-1"></i>
                                        <strong>Max Guests:</strong> {{ $room->max_guests }}
                                    </p>
                                    <p class="mb-2">
                                        <i class="fas fa-dollar-sign me-1"></i>
                                        <strong>Price per Night:</strong> ${{ number_format($room->price_per_night, 2) }}
                                    </p>
                                    @if($room->features)
                                        <p class="mb-2">
                                            <strong>Features:</strong><br>
                                            @if(is_array($room->features))
                                                @foreach($room->features as $feature)
                                                    <span class="badge bg-info me-1">{{ $feature }}</span>
                                                @endforeach
                                            @else
                                                <span class="badge bg-info">{{ $room->features }}</span>
                                            @endif
                                        </p>
                                    @endif
                                    <p class="mb-2">
                                        <span class="badge 
                                            @if($room->status == 'available') bg-success
                                            @elseif($room->status == 'booked') bg-danger
                                            @else bg-warning
                                            @endif">
                                            {{ ucfirst($room->status) }}
                                        </span>
                                    </p>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <a href="{{ route('rooms.show', ['hotelId' => $hotel->id, 'roomId' => $room->id]) }}" 
                                       class="btn btn-primary w-100">
                                        <i class="fas fa-calendar-check me-2"></i>Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>No rooms available for this hotel.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

