@extends('layouts.app')

@section('title', 'Home - Hotel Booking System')

@section('content')
<!-- Hero Section -->
<section class="hero-section" style="background: linear-gradient(135deg, rgba(7, 113, 120, 0.68) 0%, rgba(32, 141, 24, 0.9) 100%), url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1920') center/cover; min-height: 600px; display: flex; align-items: center; color: white; margin-bottom: 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-3 fw-bold mb-4">Your Next Adventure Starts Here</h1>
                <p class="lead mb-5"><strong> Unlock premium rooms and unforgettable experiences <br>We are committed to hassle-free travel planning</strong></p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="{{ route('hotels.index') }}" class="btn btn-outline-light btn-lg px-5">
                        <i class="fas fa-search me-2"></i>Book Now
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-5">
                            <i class="fas fa-user-plus me-2"></i>Sign Up Now
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="search-section py-5" style="background: #f8f9fa; margin-top: -50px; position: relative; z-index: 10;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <h4 class="text-center mb-4"><i class="fas fa-search me-2 text-primary"></i>Search for Hotels</h4>
                        <form action="{{ route('hotels.index') }}" method="GET" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Destination</label>
                                <input type="text" class="form-control" name="search" placeholder="City or Hotel Name">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Check-in</label>
                                <input type="date" class="form-control" name="check_in" min="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Check-out</label>
                                <input type="date" class="form-control" name="check_out">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-1"></i>Search
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="stats-section py-5">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="stat-card">
                    <i class="fas fa-hotel fa-3x mb-3" style="color: var(--primary-color);"></i>
                    <div class="stat-value">{{ $totalHotels }}</div>
                    <div class="stat-label">Hotels Available</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <i class="fas fa-bed fa-3x mb-3" style="color: var(--primary-color);"></i>
                    <div class="stat-value">{{ $totalRooms }}</div>
                    <div class="stat-label">Rooms Available</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <i class="fas fa-users fa-3x mb-3" style="color: var(--primary-color);"></i>
                    <div class="stat-value">10K+</div>
                    <div class="stat-label">Happy Guests</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <i class="fas fa-star fa-3x mb-3" style="color: var(--primary-color);"></i>
                    <div class="stat-value">4.8</div>
                    <div class="stat-label">Average Rating</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Hotels Section -->
<section class="featured-hotels py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold mb-3">Featured Hotels</h2>
                <p class="lead text-muted"><strong> Step into excellence.</strong> View our exclusive portfolio of 5-star hotels and resorts known for world-class amenities and exceptional hospitality</p>
            </div>
        </div>

        @if($featuredHotels->count() > 0)
            <div class="row g-4">
                @foreach($featuredHotels as $hotel)
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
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
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title mb-0">{{ $hotel->name }}</h5>
                                    <div>
                                        @for($i = 0; $i < $hotel->star_rating; $i++)
                                            <i class="fas fa-star text-warning"></i>
                                        @endfor
                                    </div>
                                </div>
                                <p class="card-text text-muted mb-3">
                                    {{ Str::limit($hotel->description, 120) }}
                                </p>
                                <p class="text-muted mb-2">
                                    <i class="fas fa-map-marker-alt me-1 text-primary"></i>
                                    {{ $hotel->city }}, {{ $hotel->country }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-primary">{{ $hotel->rooms->count() }} Rooms</span>
                                    @if($hotel->rooms->count() > 0)
                                        <small class="text-muted">
                                            From ${{ number_format($hotel->rooms->min('price_per_night'), 2) }}/night
                                        </small>
                                    @endif
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0">
                                <a href="{{ route('hotels.show', $hotel->id) }}" 
                                   class="btn btn-primary w-100">
                                    <i class="fas fa-eye me-2"></i>View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-5">
                <a href="{{ route('hotels.index') }}" class="btn btn-outline-primary btn-lg px-5">
                    <i class="fas fa-search me-2"></i>View All Hotels
                </a>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-hotel fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No featured hotels available at the moment</h4>
            </div>
        @endif
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="why-choose-us py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold mb-3">Why Choose Us</h2>
                <p class="lead text-muted">We are dedicated to delivering a seamless, reliable, and superior hotel booking service tailored to your needs</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <div class="text-center p-4">
                    <div class="mb-4 feature-icon" style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 4px 15px rgba(5, 119, 7, 0.3);">
                        <i class="fas fa-shield-alt fa-2x text-white"></i>
                    </div>
                    <h4 class="mb-3">Secure Booking</h4>
                    <p class="text-muted">Your personal details and financial information are handled with the highest level of care and regulatory compliance.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="text-center p-4">
                    <div class="mb-4 feature-icon" style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 4px 15px rgba(5, 119, 7, 0.3);">
                        <i class="fas fa-dollar-sign fa-2x text-white"></i>
                    </div>
                    <h4 class="mb-3">Best Prices</h4>
                    <p class="text-muted">Book with 100% confidence in your savings. We constantly monitor the market to deliver the best available prices directly to you.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="text-center p-4">
                    <div class="mb-4 feature-icon" style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 4px 15px rgba(5, 119, 7, 0.3);">
                        <i class="fas fa-headset fa-2x text-white"></i>
                    </div>
                    <h4 class="mb-3">Support 24/7 </h4>
                    <p class="text-muted">Our dedicated, global support team is here to assist you with any inquiry, ensuring help is just a call or click away, day or night.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="text-center p-4">
                    <div class="mb-4 feature-icon" style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 4px 15px rgba(5, 119, 7, 0.3);">
                        <i class="fas fa-calendar-check fa-2x text-white"></i>
                    </div>
                    <h4 class="mb-3">Easy Booking</h4>
                    <p class="text-muted">Book now and secure your room effortlessly. Our streamlined process ensures a highly efficient and seamless reservation experience every time.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                <div class="text-center p-4">
                    <div class="mb-4 feature-icon" style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 4px 15px rgba(5, 119, 7, 0.3);">
                        <i class="fas fa-undo fa-2x text-white"></i>
                    </div>
                    <h4 class="mb-3">Cancellation is Flexible  </h4>
                    <p class="text-muted">We understand plans change. Easily modify or cancel your reservation according to our fair and transparent policy, giving you full control.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                <div class="text-center p-4">
                    <div class="mb-4 feature-icon" style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 4px 15px rgba(5, 119, 7, 0.3);">
                        <i class="fas fa-award fa-2x text-white"></i>
                    </div>
                    <h4 class="mb-3">Verified Hotels</h4>
                    <p class="text-muted">We partner only with trusted accommodations. Each hotel undergoes strict quality control to guarantee a safe and satisfactory stay.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Hotels Section -->
@if($recentHotels->count() > 0)
<section class="recent-hotels py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold mb-3">Discover Our Newest Destinations</h2>
                <p class="lead text-muted">Be the first to experience our latest handpicked accommodations added to the collection.</p>
            </div>
        </div>
        <div class="row g-4">
            @foreach($recentHotels as $hotel)
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        @if($hotel->image)
                            <img src="{{ asset('storage/' . $hotel->image) }}" 
                                 class="card-img-top" alt="{{ $hotel->name }}" 
                                 style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" 
                                 style="height: 200px;">
                                <i class="fas fa-hotel fa-3x text-white"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $hotel->name }}</h5>
                            <p class="card-text text-muted">
                                {{ Str::limit($hotel->description, 100) }}
                            </p>
                            <div class="mb-2">
                                @for($i = 0; $i < $hotel->star_rating; $i++)
                                    <i class="fas fa-star text-warning"></i>
                                @endfor
                            </div>
                            <p class="text-muted mb-2">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ $hotel->city }}, {{ $hotel->country }}
                            </p>
                        </div>
                        <div class="card-footer bg-transparent border-0">
                            <a href="{{ route('hotels.show', $hotel->id) }}" 
                               class="btn btn-outline-primary w-100">
                                <i class="fas fa-eye me-2"></i>View Details
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Testimonials Section -->
<section class="testimonials py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold mb-3">What Our Guests Say</h2>
                <p class="lead text-muted">Read reviews from our satisfied customers</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <div class="card h-100 border-0 shadow-sm testimonial-card">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            @for($i = 0; $i < 5; $i++)
                                <i class="fas fa-star text-warning"></i>
                            @endfor
                        </div>
                        <p class="card-text mb-3">"The platform is incredibly user-friendly! I was able to find and secure a perfect last-minute deal. The whole process was transparent and quick. Highly recommend for any traveler."</p>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; margin-right: 15px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <strong>John Smith</strong>
                                <p class="text-muted mb-0 small">Verified Guest</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm testimonial-card">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            @for($i = 0; $i < 5; $i++)
                                <i class="fas fa-star text-warning"></i>
                            @endfor
                        </div>
                        <p class="card-text mb-3">"Exceptional selection of high-quality hotels. Their flexible cancellation policy gave me peace of mind when planning my trip. A truly premium booking service."</p>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; margin-right: 15px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <strong>Sarah Johnson</strong>
                                <p class="text-muted mb-0 small">Verified Guest</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm testimonial-card">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            @for($i = 0; $i < 5; $i++)
                                <i class="fas fa-star text-warning"></i>
                            @endfor
                        </div>
                        <p class="card-text mb-3">"Impressed with the competitive pricing and the clarity of the hotel information. Their customer service team responded promptly when I had a question. Five stars!"</p>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; margin-right: 15px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <strong>Michael Brown</strong>
                                <p class="text-muted mb-0 small">Verified Guest</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); color: white;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="display-6 fw-bold mb-3">Don't Miss Out on Exclusive Offers</h2>
                <p class="lead mb-0"><strong>Join Our Insider Community </strong> Thousands of smart travelers trust us for the best deals. Sign up to see why!</p>
            </div>
            <div class="col-lg-4 text-lg-end text-center mt-4 mt-lg-0">
                @guest
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5">
                        <i class="fas fa-user-plus me-2"></i>Sign Up Free
                    </a>
                @else
                    <a href="{{ route('hotels.index') }}" class="btn btn-light btn-lg px-5">
                        <i class="fas fa-search me-2"></i>Browse Hotels
                    </a>
                @endguest
            </div>
        </div>
    </div>
</section>

@section('styles')
<style>
    .hero-section {
        position: relative;
    }
    
    .stat-card {
        padding: 2rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 25px rgba(5, 119, 7, 0.2);
    }
    
    .stat-value {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--primary-color);
        margin: 1rem 0;
    }
    
    .stat-label {
        color: var(--text-light);
        font-size: 1rem;
        font-weight: 500;
    }
    
    .card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
    }
    
    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 35px rgba(5, 119, 7, 0.2);
    }
    
    .card-img-top {
        transition: transform 0.5s ease;
    }
    
    .card:hover .card-img-top {
        transform: scale(1.1);
    }
    
    .btn-primary {
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .btn-primary::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }
    
    .btn-primary:hover::before {
        width: 300px;
        height: 300px;
    }
    
    .feature-icon {
        transition: all 0.4s ease;
    }
    
    .feature-icon:hover {
        transform: rotate(360deg) scale(1.1);
    }
    
    .search-section {
        animation: slideUp 0.8s ease-out;
    }
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    [data-aos] {
        transition-property: opacity, transform;
    }
    
    [data-aos].aos-animate {
        opacity: 1 !important;
    }
    
    .testimonial-card {
        transition: all 0.3s ease;
    }
    
    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
</style>
@endsection

@section('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        easing: 'ease-in-out',
        once: true,
        offset: 100
    });
</script>
@endsection
@endsection
