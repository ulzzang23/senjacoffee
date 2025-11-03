@extends('fe.layouts.app')

@push('styles')
    <style>
        [data-aos] {
            visibility: hidden;
        }

        .aos-animate {
            visibility: visible;
        }
    </style>
@endpush

@section('title', 'Testimonials - Senja Coffee Shop')

@section('content')
    <!-- Hero Section -->
    <section class="coffee-bg text-white py-5" data-aos="fade-in">
        <div class="container">
            <div class="row align-items-center min-vh-50">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Customer Testimonials</h1>
                    <p class="lead">Hear what our valued customers say about their Senja Coffee experience</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section-padding">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-normal text-coffee mb-3" data-aos="fade-up">What Our Customers Say</h2>
                    <p class="lead text-muted" data-aos="fade-up" data-aos-delay="100">Real experiences from real coffee
                        lovers</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="card border-0 shadow-sm card-hover">
                        <div class="card-body text-center p-4">
                            <div class="text-center mb-3">
                                <div class="d-flex justify-content-center mb-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 80px; height: 80px; background-color: #f8f9fa;">
                                        <i class="fas fa-user text-coffee" style="font-size: 2.5rem;"></i>
                                    </div>
                                </div>
                                <div class="text-warning mb-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                            <p class="text-muted mb-3">"The best coffee I've ever tasted! The Sumatra Arabica has such a
                                rich, complex flavor. Senja Coffee has become my daily ritual."</p>
                            <div class="text-center">
                                <h6 class="fw-normal mb-1">Davina Karamoy</h6>
                                <small class="text-muted">Content Creator</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="card h-100 border-0 shadow-sm card-hover">
                        <div class="card-body p-4">
                            <div class="text-center mb-3">
                                <div class="d-flex justify-content-center mb-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 80px; height: 80px; background-color: #f8f9fa;">
                                        <i class="fas fa-user text-coffee" style="font-size: 2.5rem;"></i>
                                    </div>
                                </div>
                                <div class="text-warning mb-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                            <p class="text-muted mb-3">"Amazing atmosphere and even better coffee! The baristas are so
                                knowledgeable and passionate. I love coming here to work."</p>
                            <div class="text-center">
                                <h6 class="fw-normal mb-1">Emma Myers</h6>
                                <small class="text-muted">Actor</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="card h-100 border-0 shadow-sm card-hover">
                        <div class="card-body p-4">
                            <div class="text-center mb-3">
                                <div class="d-flex justify-content-center mb-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 80px; height: 80px; background-color: #f8f9fa;">
                                        <i class="fas fa-user text-coffee" style="font-size: 2.5rem;"></i>
                                    </div>
                                </div>
                                <div class="text-warning mb-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                            <p class="text-muted mb-3">"Their coffee workshops are fantastic! I learned so much about
                                brewing techniques. Now I can make café-quality coffee at home."</p>
                            <div class="text-center">
                                <h6 class="fw-normal mb-1">Mitchel Cave</h6>
                                <small class="text-muted">Singer</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="card h-100 border-0 shadow-sm card-hover">
                        <div class="card-body p-4">
                            <div class="text-center mb-3">
                                <div class="d-flex justify-content-center mb-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 80px; height: 80px; background-color: #f8f9fa;">
                                        <i class="fas fa-user text-coffee" style="font-size: 2.5rem;"></i>
                                    </div>
                                </div>
                                <div class="text-warning mb-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                            <p class="text-muted mb-3">"Excellent service and quality! The delivery is always on time and
                                the coffee arrives fresh. Highly recommend their subscription service."</p>
                            <div class="text-center">
                                <h6 class="fw-normal mb-1">Bahlil</h6>
                                <small class="text-muted">Software Engineer</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                    <div class="card h-100 border-0 shadow-sm card-hover">
                        <div class="card-body p-4">
                            <div class="text-center mb-3">
                                <div class="d-flex justify-content-center mb-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 80px; height: 80px; background-color: #f8f9fa;">
                                        <i class="fas fa-user text-coffee" style="font-size: 2.5rem;"></i>
                                    </div>
                                </div>
                                <div class="text-warning mb-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                            <p class="text-muted mb-3">"Perfect venue for business meetings! Great coffee, comfortable
                                seating, and excellent WiFi. The staff is always accommodating."</p>
                            <div class="text-center">
                                <h6 class="fw-normal mb-1">Ahmad Sahroni</h6>
                                <small class="text-muted">Business Owner</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                    <div class="card h-100 border-0 shadow-sm card-hover">
                        <div class="card-body p-4">
                            <div class="text-center mb-3">
                                <div class="d-flex justify-content-center mb-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 80px; height: 80px; background-color: #f8f9fa;">
                                        <i class="fas fa-user text-coffee" style="font-size: 2.5rem;"></i>
                                    </div>
                                </div>
                                <div class="text-warning mb-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                            <p class="text-muted mb-3">"Love their commitment to sustainability! Knowing that my coffee
                                supports local farmers makes every cup taste even better."</p>
                            <div class="text-center">
                                <h6 class="fw-normal mb-1">Greg Gonzalez</h6>
                                <small class="text-muted">Singer</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="section-padding bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="h1 text-coffee fw-bold mb-2" data-aos="fade-up" data-aos-delay="100">500+</div>
                    <p class="text-muted mb-0">Happy Customers</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="h1 text-coffee fw-bold mb-2" data-aos="fade-up" data-aos-delay="200">4.9/5</div>
                    <p class="text-muted mb-0">Average Rating</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="h1 text-coffee fw-bold mb-2" data-aos="fade-up" data-aos-delay="300">1000+</div>
                    <p class="text-muted mb-0">Cups Served Daily</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="h1 text-coffee fw-bold mb-2" data-aos="fade-up" data-aos-delay="400">98%</div>
                    <p class="text-muted mb-0">Customer Satisfaction</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Review Form Section -->
    <section class="section-padding bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card border-0 shadow-sm" data-aos="fade-up" data-aos-delay="200">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <h5 class="fw-normal mb-3">Share Your Experience</h5>
                                <p class="text-muted">We'd love to hear about your Senja Coffee experience!</p>
                            </div>

                            <form data-aos="fade-up" data-aos-delay="300">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label fw-medium">Your Name</label>
                                        <input type="text" class="form-control" id="name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label fw-medium">Email Address</label>
                                        <input type="email" class="form-control" id="email" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="rating" class="form-label fw-medium">Rating</label>
                                        <select class="form-select" id="rating" required>
                                            <option value="">Select Rating</option>
                                            <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                                            <option value="4">⭐⭐⭐⭐ Very Good</option>
                                            <option value="3">⭐⭐⭐ Good</option>
                                            <option value="2">⭐⭐ Fair</option>
                                            <option value="1">⭐ Poor</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label for="review" class="form-label fw-medium">Your Review</label>
                                        <textarea class="form-control" id="review" rows="4"
                                            placeholder="Tell us about your experience..." required></textarea>
                                    </div>
                                    <div class="col-12 text-center">
                                        <button type="submit" class="btn btn-coffee btn-lg px-4">Submit Review</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="coffee-bg text-white section-padding" data-aos="fade-in">
        <div class="container text-center">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-normal mb-4">Join Our Happy Customers</h2>
                    <p class="lead mb-4">Experience the quality and service that our customers rave about. Visit us today!
                    </p>
                    <a href="{{ route('contact') }}" class="btn btn-light btn-lg px-4">Visit Our Store</a>
                </div>
            </div>
        </div>
    </section>
@endsection