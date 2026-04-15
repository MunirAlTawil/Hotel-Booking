@extends('layouts.app')

@section('title', 'Add New Room')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-3 sidebar">
            <nav class="nav flex-column">
                <a class="nav-link" href="{{ route('hotel.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a class="nav-link" href="{{ route('hotel.profile.edit') }}">
                    <i class="fas fa-hotel"></i> Hotel Profile
                </a>
                <a class="nav-link active" href="{{ route('hotel.rooms') }}">
                    <i class="fas fa-bed"></i> Rooms
                </a>
                <a class="nav-link" href="{{ route('hotel.bookings') }}">
                    <i class="fas fa-calendar-check"></i> Bookings
                </a>
                <a class="nav-link" href="{{ route('hotel.financial-reports') }}">
                    <i class="fas fa-chart-line"></i> Financial Reports
                </a>
            </nav>
        </div>
        <div class="col-md-9 py-4">
            <h2 class="mb-4"><i class="fas fa-plus me-2"></i>Add New Room</h2>
            
            <div class="card">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('hotel.rooms.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Room Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Room Image</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="max_guests" class="form-label">Max Guests</label>
                                <input type="number" class="form-control @error('max_guests') is-invalid @enderror" 
                                       id="max_guests" name="max_guests" value="{{ old('max_guests') }}" 
                                       min="1" max="20" required>
                                @error('max_guests')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="price_per_night" class="form-label">Price per Night ($)</label>
                                <input type="number" class="form-control @error('price_per_night') is-invalid @enderror" 
                                       id="price_per_night" name="price_per_night" value="{{ old('price_per_night') }}" 
                                       min="0" step="0.01" required>
                                @error('price_per_night')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="room_number" class="form-label">Room Number (Optional)</label>
                                <input type="number" class="form-control @error('room_number') is-invalid @enderror" 
                                       id="room_number" name="room_number" value="{{ old('room_number') }}">
                                @error('room_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="features" class="form-label">Features (Comma-separated or one per line)</label>
                            <textarea class="form-control @error('features') is-invalid @enderror" 
                                      id="features" name="features" rows="3" 
                                      placeholder="e.g., WiFi, TV, AC, Mini Bar">{{ old('features') }}</textarea>
                            @error('features')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Enter features separated by commas or new lines</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Amenities</label>
                            <div class="row">
                                @php
                                    $amenities = [
                                        'Free WiFi',
                                        'Parking',
                                        'Swimming Pool',
                                        'Gym',
                                        'Restaurant',
                                        'Bar',
                                        'Room Service',
                                        'Air Conditioning',
                                        'TV',
                                        'Mini Bar',
                                        'Safe',
                                        'Elevator',
                                        'Laundry Service',
                                        'Kids Club'
                                    ];
                                    $selectedAmenities = old('amenities', []);
                                @endphp
                                @foreach($amenities as $amenity)
                                    <div class="col-md-4 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   name="amenities[]" 
                                                   value="{{ $amenity }}" 
                                                   id="amenity_{{ str_replace(' ', '_', $amenity) }}"
                                                   {{ in_array($amenity, $selectedAmenities) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="amenity_{{ str_replace(' ', '_', $amenity) }}">
                                                {{ $amenity }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('amenities')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-2"></i>Create Room
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

