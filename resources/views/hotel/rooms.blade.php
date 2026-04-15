@extends('layouts.app')

@section('title', 'Manage Rooms')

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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0"><i class="fas fa-bed me-2"></i>Manage Rooms</h2>
                <a href="{{ route('hotel.rooms.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add New Room
                </a>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Max Guests</th>
                                    <th>Price/Night</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rooms as $room)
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
                                            <a href="{{ route('hotel.rooms.edit', $room->id) }}" 
                                               class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('hotel.rooms.delete', $room->id) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this room?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No rooms found. 
                                            <a href="{{ route('hotel.rooms.create') }}">Create your first room</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $rooms->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

