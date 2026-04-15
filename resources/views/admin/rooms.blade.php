@extends('layouts.app')

@section('title', 'Manage All Rooms')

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
                <h2 class="mb-0"><i class="fas fa-bed me-2"></i>Manage All Rooms</h2>
                <div>
                    <span class="badge bg-primary me-2">Total: {{ $rooms->total() }} Rooms</span>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Room Name</th>
                                    <th>Hotel</th>
                                    <th>Room Number</th>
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
                                        <td>
                                            <strong>{{ $room->name }}</strong>
                                            @if($room->description)
                                                <br><small class="text-muted">{{ Str::limit($room->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.hotels.show', $room->hotel->id) }}" class="text-decoration-none">
                                                <i class="fas fa-hotel me-1"></i>{{ $room->hotel->name }}
                                            </a>
                                            <br><small class="text-muted">{{ $room->hotel->city }}, {{ $room->hotel->country }}</small>
                                        </td>
                                        <td>{{ $room->room_number ?? 'N/A' }}</td>
                                        <td>{{ $room->max_guests }}</td>
                                        <td><strong>${{ number_format($room->price_per_night, 2) }}</strong></td>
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
                                                <a href="{{ route('admin.hotels.rooms.show', [$room->hotel->id, $room->id]) }}" 
                                                   class="btn btn-sm btn-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.hotels.rooms.edit', [$room->hotel->id, $room->id]) }}" 
                                                   class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.hotels.rooms.delete', [$room->hotel->id, $room->id]) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Are you sure you want to delete this room?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="fas fa-bed fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No rooms found in the system.</p>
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

