@extends('layouts.app')

@section('title', 'Admin Settings')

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
                <a class="nav-link" href="{{ route('admin.rooms') }}">
                    <i class="fas fa-bed"></i> All Rooms
                </a>
                <a class="nav-link" href="{{ route('admin.bookings') }}">
                    <i class="fas fa-calendar-check"></i> Bookings
                </a>
                <a class="nav-link active" href="{{ route('admin.settings') }}">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </nav>
        </div>
        <div class="col-md-9 py-4">
            <h2 class="mb-4"><i class="fas fa-cog me-2"></i>Admin Settings</h2>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Profit Percentage Settings</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.settings.update') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="profit_percentage" class="form-label">Profit Percentage (%)</label>
                            <input type="number" 
                                   class="form-control @error('profit_percentage') is-invalid @enderror" 
                                   id="profit_percentage" 
                                   name="profit_percentage" 
                                   value="{{ old('profit_percentage', $profitPercentage) }}" 
                                   min="0" 
                                   max="100" 
                                   step="0.01" 
                                   required>
                            @error('profit_percentage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                This percentage will be deducted from each booking as admin commission. 
                                The remaining amount will go to the hotel.
                            </div>
                        </div>
                        <div class="alert alert-info">
                            <strong>Current Setting:</strong> {{ $profitPercentage }}% of each booking goes to admin.
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Settings
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

