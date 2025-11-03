@extends("fe.layouts.app")

@section('content')
    <section class="coffee-bg text-white section-padding" data-aos="fade-in">
        <div class="container" data-aos="fade-up">
            <div class="row align-items-center min-vh-75">
                <div class="col-lg-6" data-aos="fade-right">
                    <h1 class="display-4 fw-normal mb-4">Welcome to Senja Coffee</h1>
                    <p class="lead mb-4">Experience the finest Indonesian Coffee Beans, carefully selected and expertly
                        roasted to perfection. Every cup tells a story of quality, tradition, and passion.</p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('services') }}" class="btn btn-light btn-lg px-4">Explore Menu</a>
                        <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg px-4">Our Story</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center" data-aos="fade-left" data-aos-delay="200">
                    <img src="https://www.foodandwine.com/thmb/CCe2JUHfjCQ44L0YTbCu97ukUzA=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/Partners-Latte-FT-BLOG0523-09569880de524fe487831d95184495cc.jpg"
                        alt="Coffee Cup" class="img-fluid rounded-circle shadow-lg" style="max-width: 400px;">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section-padding bg-light" data-aos="fade-up">
        <div class="container" data-aos="fade-up">
            <div class="row text-center mb-5" data-aos="fade-up">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-normal text-coffee mb-3">Why Choose Senja Coffee?</h2>
                    <p class="lead text-muted">We're committed to delivering exceptional coffee experiences through quality,
                        sustainability, and innovation.</p>
                </div>
            </div>

            <div class="row g-4" data-aos="fade-up" data-aos-delay="100">
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm card-hover text-center p-4" data-aos="zoom-in" data-aos-delay="100">
                        <div class="card-body">
                            <div class="coffee-bg rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 80px; height: 80px;">
                                <i class="fas fa-seedling fa-2x text-white"></i>
                            </div>
                            <h5 class="fw-normal mb-3">Premium Quality</h5>
                            <p class="text-muted">Sourced from the finest Indonesian coffee plantations, ensuring every bean
                                meets our high standards.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm card-hover text-center p-4" data-aos="zoom-in" data-aos-delay="300">
                        <div class="card-body">
                            <div class="coffee-bg rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 80px; height: 80px;">
                                <i class="fas fa-fire fa-2x text-white"></i>
                            </div>
                            <h5 class="fw-normal mb-3">Expert Roasting</h5>
                            <p class="text-muted">Our master roasters bring out the unique flavors and aromas in every batch
                                with precision and care.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm card-hover text-center p-4" data-aos="zoom-in" data-aos-delay="500">
                        <div class="card-body">
                            <div class="coffee-bg rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 80px; height: 80px;">
                                <i class="fas fa-heart fa-2x text-white"></i>
                            </div>
                            <h5 class="fw-normal mb-3">Made with Love</h5>
                            <p class="text-muted">Every cup is crafted with passion and dedication to provide you with an
                                unforgettable coffee experience.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Coffee Showcase -->
    <section class="section-padding">
        <div class="container" data-aos="fade-up">
            <div class="row align-items-center" data-aos="fade-up">
                <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                    <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                        alt="Coffee Shop Interior" class="img-fluid rounded shadow-lg">
                </div>
                <div class="col-lg-6 ps-lg-5" data-aos="fade-left" data-aos-delay="200">
                    <h2 class="display-5 fw-normal text-coffee mb-4">Grind The Essentials</h2>
                    <p class="lead mb-4">Made from premium Indonesian coffee beans for the best daily coffee experience. Our
                        signature blends are carefully crafted to deliver consistent quality and exceptional taste.</p>

                    <div class="row g-3 mb-4">
                        <div class="col-6" data-aos="fade-up" data-aos-delay="300">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle text-coffee me-2"></i>
                                <span>100% Arabica Beans</span>
                            </div>
                        </div>
                        <div class="col-6" data-aos="fade-up" data-aos-delay="400">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle text-coffee me-2"></i>
                                <span>Freshly Roasted</span>
                            </div>
                        </div>
                        <div class="col-6" data-aos="fade-up" data-aos-delay="500">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle text-coffee me-2"></i>
                                <span>Sustainable Sourcing</span>
                            </div>
                        </div>
                        <div class="col-6" data-aos="fade-up" data-aos-delay="600">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle text-coffee me-2"></i>
                                <span>Expert Brewing</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('about') }}" class="btn btn-coffee btn-lg">Learn More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="coffee-bg text-white section-padding" data-aos="fade-in">
        <div class="container" data-aos="fade-up">
            <div class="row text-center">
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="h2 fw-normal mb-2">500+</div>
                    <p class="mb-0">Happy Customers</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="h2 fw-normal mb-2">15+</div>
                    <p class="mb-0">Coffee Varieties</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="h2 fw-normal mb-2">3</div>
                    <p class="mb-0">Years Experience</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="h2 fw-normal mb-2">24/7</div>
                    <p class="mb-0">Online Support</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section-padding bg-light" data-aos="fade-up">
        <div class="container text-center">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-normal text-coffee mb-4">Ready to Experience Amazing Coffee?</h2>
                    <p class="lead text-muted mb-4">Join thousands of coffee lovers who trust Senja Coffee for their daily
                        caffeine fix. Visit us today or order online!</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('contact') }}" class="btn btn-coffee btn-lg px-4">Visit Our Store</a>
                        <a href="{{ route('services') }}" class="btn btn-outline-dark btn-lg px-4">Order Online</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection