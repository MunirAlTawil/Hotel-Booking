@extends('layouts.app')

@section('title', 'All Hotels')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="mb-0">All Hotels</h1>
        <p class="mb-0"><strong> Explore our extensive inventory.</strong> Browse hundreds of high-quality hotels across all our featured destinations worldwide</p>
    </div>
</div>

<div class="container my-5">
    @if($hotels->count() > 0)
        <div class="row g-4">
            @foreach($hotels as $hotel)
                <div class="col-md-4">
                    <div class="card h-100">
                        @if($hotel->image)
                            <img src="{{ asset('storage/' . $hotel->image) }}" 
                                 class="card-img-top" alt="{{ $hotel->name }}" 
                                 style="height: 250px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" 
                                 style="height: 250px;">
                                <i class="fas fa-hotel fa-4x text-white"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $hotel->name }}</h5>
                            <p class="card-text text-muted">
                                {{ Str::limit($hotel->description, 120) }}
                            </p>
                            <div class="mb-2">
                                @for($i = 0; $i < $hotel->star_rating; $i++)
                                    <i class="fas fa-star text-warning"></i>
                                @endfor
                            </div>
                            <p class="text-muted mb-2">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ $hotel->address }}, {{ $hotel->city }}, {{ $hotel->country }}
                            </p>
                            <p class="text-muted mb-2">
                                <i class="fas fa-phone me-1"></i>{{ $hotel->phone }}
                            </p>
                            <p class="mb-2">
                                <span class="badge bg-primary">{{ $hotel->rooms->count() }} Rooms</span>
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('hotels.show', $hotel->id) }}" 
                               class="btn btn-primary w-100">
                                <i class="fas fa-eye me-2"></i>View Details & Book
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4">
            {{ $hotels->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-hotel fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">No hotels available at the moment</h4>
        </div>
    @endif
</div>
@endsection

