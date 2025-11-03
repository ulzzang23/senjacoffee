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

@section('title', 'Services - Senja Coffee Shop')

@section('content')
    <!-- Hero Section -->
    <section class="coffee-bg text-white py-5" data-aos="fade-in">
        <div class="container">
            <div class="row align-items-center min-vh-50">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Our Services</h1>
                    <p class="lead">Discover our premium coffee offerings and exceptional services</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Coffee Menu Section -->
    <section class="section-padding">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-normal text-coffee mb-3" data-aos="fade-up">Coffee Menu</h2>
                    <p class="lead text-muted" data-aos="fade-up" data-aos-delay="100">Expertly crafted beverages using
                        premium Indonesian coffee beans</p>
                </div>
            </div>

            <div class="row g-4">
                @foreach($services as $index => $service)
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ 100 + ($index % 6) * 100 }}">
                    <div class="card h-100 border-0 shadow-sm card-hover">
                        <img src="{{ $service->gambar }}"
                            class="card-img-top" alt="{{ $service->nama }}" style="height: 250px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="fw-normal mb-2">{{ $service->nama }}</h5>
                            <p class="text-muted mb-3">{{ $service->deskripsi }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-coffee fw-bold mb-0">Rp {{ number_format($service->harga, 0, ',', '.') }}</span>
                                <button class="btn btn-coffee btn-sm">Order Now</button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Additional Services -->
    <section class="section-padding bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-normal text-coffee mb-3" data-aos="fade-up">Additional Services</h2>
                    <p class="lead text-muted" data-aos="fade-up" data-aos-delay="100">Beyond great coffee, we offer these
                        special services</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-start">
                                <div class="coffee-bg rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 60px; height: 60px;">
                                    <i class="fas fa-graduation-cap fa-lg text-white"></i>
                                </div>
                                <div>
                                    <h5 class="fw-normal mb-2">Coffee Workshops</h5>
                                    <p class="text-muted mb-3">Learn the art of coffee brewing from our expert baristas.
                                        Perfect for beginners and enthusiasts alike.</p>
                                    <ul class="list-unstyled text-muted small">
                                        <li><i class="fas fa-check text-coffee me-2"></i>Basic brewing techniques</li>
                                        <li><i class="fas fa-check text-coffee me-2"></i>Latte art classes</li>
                                        <li><i class="fas fa-check text-coffee me-2"></i>Coffee cupping sessions</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-start">
                                <div class="coffee-bg rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 60px; height: 60px;">
                                    <i class="fas fa-birthday-cake fa-lg text-white"></i>
                                </div>
                                <div>
                                    <h5 class="fw-normal mb-2">Event Catering</h5>
                                    <p class="text-muted mb-3">Bring our premium coffee experience to your special events
                                        and corporate meetings.</p>
                                    <ul class="list-unstyled text-muted small">
                                        <li><i class="fas fa-check text-coffee me-2"></i>Corporate events</li>
                                        <li><i class="fas fa-check text-coffee me-2"></i>Private parties</li>
                                        <li><i class="fas fa-check text-coffee me-2"></i>Wedding receptions</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-start">
                                <div class="coffee-bg rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 60px; height: 60px;">
                                    <i class="fas fa-shipping-fast fa-lg text-white"></i>
                                </div>
                                <div>
                                    <h5 class="fw-normal mb-2">Coffee Delivery</h5>
                                    <p class="text-muted mb-3">Fresh coffee delivered to your doorstep. Subscribe for
                                        regular deliveries or order on-demand.</p>
                                    <ul class="list-unstyled text-muted small">
                                        <li><i class="fas fa-check text-coffee me-2"></i>Same-day delivery</li>
                                        <li><i class="fas fa-check text-coffee me-2"></i>Subscription plans</li>
                                        <li><i class="fas fa-check text-coffee me-2"></i>Bulk orders available</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-start">
                                <div class="coffee-bg rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 60px; height: 60px;">
                                    <i class="fas fa-gift fa-lg text-white"></i>
                                </div>
                                <div>
                                    <h5 class="fw-normal mb-2">Gift Cards</h5>
                                    <p class="text-muted mb-3">Share the love of great coffee with friends and family
                                        through our digital and physical gift cards.</p>
                                    <ul class="list-unstyled text-muted small">
                                        <li><i class="fas fa-check text-coffee me-2"></i>Digital gift cards</li>
                                        <li><i class="fas fa-check text-coffee me-2"></i>Physical gift cards</li>
                                        <li><i class="fas fa-check text-coffee me-2"></i>Custom amounts</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Coffee Beans Section -->
    <section class="section-padding">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-normal text-coffee mb-3" data-aos="fade-up">Premium Coffee Beans</h2>
                    <p class="lead text-muted" data-aos="fade-up" data-aos-delay="100">Take home our freshly roasted beans
                        for the perfect home brewing experience</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="card h-100 border-0 shadow-sm card-hover">
                        <div class="card-body text-center p-4">
                            <img src="https://images.unsplash.com/photo-1559056199-641a0ac8b55e?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80"
                                alt="Arabica Beans" class="img-fluid rounded mb-3"
                                style="height: 200px; object-fit: cover;">
                            <h5 class="fw-normal mb-2">Sumatra Arabica</h5>
                            <p class="text-muted mb-3">Full-bodied with earthy undertones and low acidity</p>
                            <span class="h5 text-coffee fw-bold">Rp 120,000/kg</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="card h-100 border-0 shadow-sm card-hover">
                        <div class="card-body text-center p-4">
                            <img src="https://sumatrahighlands.myshopify.com/cdn/shop/products/IMG_8999.jpg?v=1603537838"
                                alt="Java Beans" class="img-fluid rounded mb-3" style="height: 200px; object-fit: cover;">
                            <h5 class="fw-normal mb-2">Java Robusta</h5>
                            <p class="text-muted mb-3">Strong, bold flavor with high caffeine content </p>
                            <span class="h5 text-coffee fw-bold">Rp 95,000/kg</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="card h-100 border-0 shadow-sm card-hover">
                        <div class="card-body text-center p-4">
                            <img src="https://images.unsplash.com/photo-1610632380989-680fe40816c6?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80"
                                alt="Blend Beans" class="img-fluid rounded mb-3" style="height: 200px; object-fit: cover;">
                            <h5 class="fw-normal mb-2">Senja Signature Blend</h5>
                            <p class="text-muted mb-3">Perfect balance of Arabica and Robusta for everyday enjoyment</p>
                            <span class="h5 text-coffee fw-bold">Rp 110,000/kg</span>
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
                    <h2 class="display-5 fw-normal mb-4">Ready to Order?</h2>
                    <p class="lead mb-4">Experience our premium coffee services today. Visit our store or order online for
                        delivery.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('contact') }}" class="btn btn-light btn-lg px-4">Visit Store</a>
                        <a href="#" class="btn btn-outline-light btn-lg px-4">Order Online</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection