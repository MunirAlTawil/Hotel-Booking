@extends('layouts.app')

@section('title', 'Edit Hotel Profile')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-3 sidebar">
            <nav class="nav flex-column">
                <a class="nav-link" href="{{ route('hotel.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a class="nav-link active" href="{{ route('hotel.profile.edit') }}">
                    <i class="fas fa-hotel"></i> Hotel Profile
                </a>
                <a class="nav-link" href="{{ route('hotel.rooms') }}">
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
            <h2 class="mb-4"><i class="fas fa-hotel me-2"></i>Edit Hotel Profile</h2>
            
            <div class="card">
                <div class="card-body p-4">
                    @if($hotel->image)
                        <div class="mb-3 text-center">
                            <img src="{{ asset('storage/' . $hotel->image) }}" 
                                 alt="{{ $hotel->name }}" 
                                 class="img-thumbnail" 
                                 style="max-height: 200px;">
                        </div>
                    @endif

                    <form method="POST" action="{{ route('hotel.profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Hotel Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $hotel->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" required>{{ old('description', $hotel->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Hotel Image (Leave empty to keep current)</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" class="form-control @error('address') is-invalid @enderror" 
                                       id="address" name="address" value="{{ old('address', $hotel->address) }}" required>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label">City</label>
                                <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                       id="city" name="city" value="{{ old('city', $hotel->city) }}" required>
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="country" class="form-label">Country</label>
                                <input type="text" class="form-control @error('country') is-invalid @enderror" 
                                       id="country" name="country" value="{{ old('country', $hotel->country) }}" required>
                                @error('country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="star_rating" class="form-label">Star Rating</label>
                                <select class="form-select @error('star_rating') is-invalid @enderror" 
                                        id="star_rating" name="star_rating">
                                    <option value="">Select Rating</option>
                                    @for($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}" {{ old('star_rating', $hotel->star_rating) == $i ? 'selected' : '' }}>
                                            {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                                        </option>
                                    @endfor
                                </select>
                                @error('star_rating')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone', $hotel->phone) }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email', $hotel->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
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
                                    $selectedAmenities = old('amenities', $hotel->amenities ?? []);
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
                            <i class="fas fa-save me-2"></i>Update Hotel Profile
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

