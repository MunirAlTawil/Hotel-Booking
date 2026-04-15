@extends('layouts.app')

@section('title', 'Manage Hotels')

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
            <h2 class="mb-4"><i class="fas fa-hotel me-2"></i>Manage Hotels</h2>
            
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Owner</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($hotels as $hotel)
                                    <tr>
                                        <td>#{{ $hotel->id }}</td>
                                        <td>{{ $hotel->name }}</td>
                                        <td>{{ $hotel->user->name }}</td>
                                        <td>{{ $hotel->city }}, {{ $hotel->country }}</td>
                                        <td>
                                            @if($hotel->is_banned)
                                                <span class="badge bg-danger">Banned</span>
                                            @else
                                                <span class="badge bg-success">Active</span>
                                            @endif
                                        </td>
                                        <td>{{ $hotel->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.hotels.show', $hotel->id) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                                <a href="{{ route('admin.hotels.edit', $hotel->id) }}" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                @if($hotel->is_banned)
                                                    <form action="{{ route('admin.hotels.unban', $hotel->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success">
                                                            <i class="fas fa-check"></i> Unban
                                                        </button>
                                                    </form>
                                                @else
                                                    <form action="{{ route('admin.hotels.ban', $hotel->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-warning" 
                                                                onclick="return confirm('Are you sure you want to ban this hotel?')">
                                                            <i class="fas fa-ban"></i> Ban
                                                        </button>
                                                    </form>
                                                @endif
                                                <form action="{{ route('admin.hotels.delete', $hotel->id) }}" method="POST" class="d-inline" 
                                                      onsubmit="return confirm('Are you sure you want to delete this hotel? This will also delete all rooms. This action cannot be undone!')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No hotels found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $hotels->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

