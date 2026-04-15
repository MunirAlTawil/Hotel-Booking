@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 sidebar">
            <nav class="nav flex-column">
                <a class="nav-link" href="{{ route('user.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a class="nav-link" href="{{ route('user.bookings') }}">
                    <i class="fas fa-calendar-check"></i> My Bookings
                </a>
                <a class="nav-link active" href="{{ route('user.notifications') }}">
                    <i class="fas fa-bell"></i> Notifications
                </a>
                <a class="nav-link" href="{{ route('user.profile') }}">
                    <i class="fas fa-user"></i> Profile
                </a>
            </nav>
        </div>
        <div class="col-md-9 py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0"><i class="fas fa-bell me-2"></i>Notifications</h2>
                @if($notifications->where('is_read', false)->count() > 0)
                    <form action="{{ route('user.notifications.read-all') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check-double me-2"></i>Mark All as Read
                        </button>
                    </form>
                @endif
            </div>
            
            <div class="card">
                <div class="card-body">
                    @if($notifications->count() > 0)
                        <div class="list-group">
                            @foreach($notifications as $notification)
                                <div class="list-group-item {{ !$notification->is_read ? 'bg-light border-start border-primary border-3' : '' }}">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <h6 class="mb-0 me-2">{{ $notification->title }}</h6>
                                                @if(!$notification->is_read)
                                                    <span class="badge bg-primary">New</span>
                                                @endif
                                            </div>
                                            <p class="mb-2">{{ $notification->message }}</p>
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>{{ $notification->created_at->format('F d, Y h:i A') }}
                                            </small>
                                        </div>
                                        @if(!$notification->is_read)
                                            <form action="{{ route('user.notifications.read', $notification->id) }}" 
                                                  method="POST" 
                                                  class="ms-3">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-check"></i> Mark as Read
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-3">
                            {{ $notifications->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-bell-slash fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">No notifications</h4>
                            <p class="text-muted">You're all caught up!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

