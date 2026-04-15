@extends('layouts.app')

@section('title', 'Room Details')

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
                <a class="nav-link active" href="{{ route('admin.rooms') }}">
                    <i class="fas fa-bed"></i> All Rooms
                </a>
                <a class="nav-link" href="{{ route('admin.bookings') }}">
                    <i class="fas fa-calendar-check"></i> Bookings
                </a>
                <a class="nav-link" href="{{ route('admin.settings') }}">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </nav>
        </div>
        <div class="col-md-9 py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0"><i class="fas fa-bed me-2"></i>{{ $room->name }}</h2>
                <div>
                    <a href="{{ route('admin.hotels.rooms.edit', [$hotel->id, $room->id]) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-2"></i>Edit Room
                    </a>
                    <a href="{{ route('admin.hotels.show', $hotel->id) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Hotel
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            @if($room->image)
                                <img src="{{ asset('storage/' . $room->image) }}" 
                                     alt="{{ $room->name }}" 
                                     class="img-fluid rounded mb-3">
                            @endif
                            
                            <h4>Room Information</h4>
                            <hr>
                            <p><strong>Description:</strong> {{ $room->description }}</p>
                            <p><strong>Hotel:</strong> {{ $hotel->name }}</p>
                            <p><strong>Room Number:</strong> {{ $room->room_number ?? 'N/A' }}</p>
                            <p><strong>Max Guests:</strong> {{ $room->max_guests }}</p>
                            <p><strong>Price per Night:</strong> ${{ number_format($room->price_per_night, 2) }}</p>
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
                                <ul>
                                    @foreach($room->features as $feature)
                                        <li>{{ $feature }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            @if($room->amenities)
                                <p><strong>Amenities:</strong></p>
                                <ul>
                                    @foreach($room->amenities as $amenity)
                                        <li>{{ $amenity }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

