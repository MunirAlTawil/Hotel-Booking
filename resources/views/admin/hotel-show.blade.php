@extends('layouts.app')

@section('title', 'Hotel Details')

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
                <a class="nav-link active" href="{{ route('admin.hotels') }}">
                    <i class="fas fa-hotel"></i> Hotels
                </a>
                <a class="nav-link" href="{{ route('admin.rooms') }}">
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
                <h2 class="mb-0"><i class="fas fa-hotel me-2"></i>{{ $hotel->name }}</h2>
                <div>
                    <a href="{{ route('admin.hotels.edit', $hotel->id) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-2"></i>Edit Hotel
                    </a>
                    <a href="{{ route('admin.hotels') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Hotels
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            @if($hotel->image)
                                <img src="{{ asset('storage/' . $hotel->image) }}" 
                                     alt="{{ $hotel->name }}" 
                                     class="img-fluid rounded mb-3">
                            @endif
                            
                            <h4>Hotel Information</h4>
                            <hr>
                            <p><strong>Description:</strong> {{ $hotel->description }}</p>
                            <p><strong>Address:</strong> {{ $hotel->address }}</p>
                            <p><strong>City:</strong> {{ $hotel->city }}</p>
                            <p><strong>Country:</strong> {{ $hotel->country }}</p>
                            <p><strong>Phone:</strong> {{ $hotel->phone }}</p>
                            <p><strong>Email:</strong> {{ $hotel->email }}</p>
                            <p><strong>Star Rating:</strong> 
                                @for($i = 0; $i < $hotel->star_rating; $i++)
                                    <i class="fas fa-star text-warning"></i>
                                @endfor
                            </p>
                            <p><strong>Status:</strong> 
                                @if($hotel->is_banned)
                                    <span class="badge bg-danger">Banned</span>
                                @else
                                    <span class="badge bg-success">Active</span>
                                @endif
                            </p>
                            <p><strong>Owner:</strong> {{ $hotel->user->name }} ({{ $hotel->user->email }})</p>
                            
                            @if($hotel->amenities)
                                <p><strong>Amenities:</strong></p>
                                <ul>
                                    @foreach($hotel->amenities as $amenity)
                                        <li>{{ $amenity }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-bed me-2"></i>Rooms ({{ $hotel->rooms->count() }})</h5>
                    <a href="{{ route('admin.hotels.rooms.create', $hotel->id) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus me-2"></i>Add New Room
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Room Number</th>
                                    <th>Max Guests</th>
                                    <th>Price/Night</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($hotel->rooms as $room)
                                    <tr>
                                        <td>
                                            @if($room->image)
                                                <img src="{{ asset('storage/' . $room->image) }}" 
                                                     alt="{{ $room->name }}" 
                                                     class="img-thumbnail" 
                                                     style="width: 80px; height: 80px; object-fit: cover;">
                                            @else
                                                <i class="fas fa-bed fa-2x text-muted"></i>
                                            @endif
                                        </td>
                                        <td>{{ $room->name }}</td>
                                        <td>{{ $room->room_number ?? 'N/A' }}</td>
                                        <td>{{ $room->max_guests }}</td>
                                        <td>${{ number_format($room->price_per_night, 2) }}</td>
                                        <td>
                                            <span class="badge 
                                                @if($room->status == 'available') bg-success
                                                @elseif($room->status == 'booked') bg-danger
                                                @else bg-warning
                                                @endif">
                                                {{ ucfirst($room->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.hotels.rooms.show', [$hotel->id, $room->id]) }}" 
                                                   class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.hotels.rooms.edit', [$hotel->id, $room->id]) }}" 
                                                   class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.hotels.rooms.delete', [$hotel->id, $room->id]) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Are you sure you want to delete this room?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No rooms found. 
                                            <a href="{{ route('admin.hotels.rooms.create', $hotel->id) }}">Create the first room</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

