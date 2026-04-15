@extends('layouts.app')

@section('title', 'About Us - Hotel Booking System')

@section('content')
<!-- Hero Section -->
<section class="page-header" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); padding: 4rem 0;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center text-white">
                <h1 class="display-4 fw-bold mb-3">About Us</h1>
                <p class="lead">Your trusted partner in finding the perfect accommodation</p>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6" data-aos="fade-right">
                <h2 class="display-5 fw-bold mb-4">Welcome to Hotel Booking System</h2>
                <p class="lead text-muted mb-4">
                    We are a leading online hotel booking platform dedicated to providing you with the best accommodation options at competitive prices.
                </p>
                <p class="mb-4">
                    Since our establishment, we have been committed to making travel planning easier and more enjoyable. Our platform connects travelers with a wide range of hotels, from budget-friendly options to luxury resorts, ensuring that everyone can find their perfect stay.
                </p>
                <p class="mb-4">
                    We understand that every traveler has unique needs and preferences. That's why we've built a comprehensive platform that allows you to search, compare, and book hotels with ease. Our user-friendly interface and advanced search filters make it simple to find exactly what you're looking for.
                </p>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <img src="https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=800&q=80" 
                     alt="Hotel Lobby" 
                     class="img-fluid rounded shadow-lg"
                     style="height: 400px; object-fit: cover; width: 100%;">
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                <i class="fas fa-bullseye fa-2x text-white"></i>
                            </div>
                        </div>
                        <h3 class="text-center mb-4">Our Mission</h3>
                        <p class="text-center text-muted">
                            To revolutionize the way people book hotels by providing a seamless, secure, and user-friendly platform that connects travelers with the best accommodation options worldwide.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                <i class="fas fa-eye fa-2x text-white"></i>
                            </div>
                        </div>
                        <h3 class="text-center mb-4">Our Vision</h3>
                        <p class="text-center text-muted">
                            To become the world's most trusted and preferred hotel booking platform, recognized for our commitment to excellence, innovation, and customer satisfaction.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold mb-3">Our Core Values</h2>
                <p class="lead text-muted">The principles that guide everything we do</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <div class="text-center p-4">
                    <div class="mb-4" style="width: 100px; height: 100px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="fas fa-heart fa-3x text-white"></i>
                    </div>
                    <h4 class="mb-3">Customer First</h4>
                    <p class="text-muted">Our customers are at the heart of everything we do. We prioritize their needs and strive to exceed expectations.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="text-center p-4">
                    <div class="mb-4" style="width: 100px; height: 100px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="fas fa-shield-alt fa-3x text-white"></i>
                    </div>
                    <h4 class="mb-3">Trust & Security</h4>
                    <p class="text-muted">We maintain the highest standards of security and transparency to build lasting trust with our users.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="text-center p-4">
                    <div class="mb-4" style="width: 100px; height: 100px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="fas fa-lightbulb fa-3x text-white"></i>
                    </div>
                    <h4 class="mb-3">Innovation</h4>
                    <p class="text-muted">We continuously innovate to improve our platform and provide the best possible user experience.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="text-center p-4">
                    <div class="mb-4" style="width: 100px; height: 100px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="fas fa-handshake fa-3x text-white"></i>
                    </div>
                    <h4 class="mb-3">Integrity</h4>
                    <p class="text-muted">We conduct our business with honesty, transparency, and ethical practices in all our interactions.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                <div class="text-center p-4">
                    <div class="mb-4" style="width: 100px; height: 100px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="fas fa-users fa-3x text-white"></i>
                    </div>
                    <h4 class="mb-3">Teamwork</h4>
                    <p class="text-muted">We believe in the power of collaboration and work together to achieve our common goals.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                <div class="text-center p-4">
                    <div class="mb-4" style="width: 100px; height: 100px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="fas fa-trophy fa-3x text-white"></i>
                    </div>
                    <h4 class="mb-3">Excellence</h4>
                    <p class="text-muted">We strive for excellence in every aspect of our service, from platform design to customer support.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); color: white;">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3" data-aos="zoom-in">
                <div class="p-4">
                    <i class="fas fa-hotel fa-3x mb-3"></i>
                    <div style="font-size: 2.5rem; font-weight: 700; margin: 1rem 0;">500+</div>
                    <div style="font-size: 1.1rem;">Partner Hotels</div>
                </div>
            </div>
            <div class="col-md-3" data-aos="zoom-in" data-aos-delay="100">
                <div class="p-4">
                    <i class="fas fa-users fa-3x mb-3"></i>
                    <div style="font-size: 2.5rem; font-weight: 700; margin: 1rem 0;">50K+</div>
                    <div style="font-size: 1.1rem;">Happy Customers</div>
                </div>
            </div>
            <div class="col-md-3" data-aos="zoom-in" data-aos-delay="200">
                <div class="p-4">
                    <i class="fas fa-globe fa-3x mb-3"></i>
                    <div style="font-size: 2.5rem; font-weight: 700; margin: 1rem 0;">100+</div>
                    <div style="font-size: 1.1rem;">Destinations</div>
                </div>
            </div>
            <div class="col-md-3" data-aos="zoom-in" data-aos-delay="300">
                <div class="p-4">
                    <i class="fas fa-star fa-3x mb-3"></i>
                    <div style="font-size: 2.5rem; font-weight: 700; margin: 1rem 0;">4.9</div>
                    <div style="font-size: 1.1rem;">Average Rating</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold mb-3">Why Choose Us</h2>
                <p class="lead text-muted">What makes us different from the rest</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-6" data-aos="fade-right">
                <div class="d-flex">
                    <div class="flex-shrink-0">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-check fa-2x text-white"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5>Best Price Guarantee</h5>
                        <p class="text-muted">We guarantee the best prices for all our hotels. Find a lower price elsewhere? We'll match it.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-left">
                <div class="d-flex">
                    <div class="flex-shrink-0">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-check fa-2x text-white"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5>24/7 Customer Support</h5>
                        <p class="text-muted">Our dedicated support team is available around the clock to assist you with any questions or concerns.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-right" data-aos-delay="100">
                <div class="d-flex">
                    <div class="flex-shrink-0">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-check fa-2x text-white"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5>Secure Payment System</h5>
                        <p class="text-muted">Your payment information is protected with industry-standard encryption and security measures.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-left" data-aos-delay="100">
                <div class="d-flex">
                    <div class="flex-shrink-0">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-check fa-2x text-white"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5>Verified Hotels</h5>
                        <p class="text-muted">All hotels on our platform are verified and regularly inspected to ensure quality standards.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@section('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    [data-aos] {
        opacity: 0;
        transition-property: opacity, transform;
    }
    [data-aos].aos-animate {
        opacity: 1;
    }
</style>
@endsection

@section('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        easing: 'ease-in-out',
        once: true
    });
</script>
@endsection
@endsection

