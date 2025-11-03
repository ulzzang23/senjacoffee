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

@section('title', 'About Us - Senja Coffee Shop')

@section('content')
    <!-- Hero Section -->
    <section class="coffee-bg text-white py-5" data-aos="fade-in">
        <div class="container" data-aos="fade-up">
            <div class="row align-items-center min-vh-50">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">About Senja Coffee</h1>
                    <p class="lead">Discover our journey of bringing premium Indonesian coffee to coffee lovers worldwide
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="section-padding" data-aos="fade-up">
        <div class="container" data-aos="fade-up">
            <div class="row align-items-center" data-aos="fade-up">
                <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                    <img src="https://topcareer.id/wp-content/uploads/2019/08/70441565578797_barista_coffe_shop-1024x576.jpg"
                        alt="Coffee plantation" class="img-fluid rounded shadow-lg">
                </div>
                <div class="col-lg-6 ps-lg-5" data-aos="fade-left" data-aos-delay="200">
                    <h2 class="display-5 fw-normal text-coffee mb-4">Our Story</h2>
                    <p class="mb-4">Founded in 2022 , Senja Coffee began as a passion project to showcase the incredible
                        diversity and quality of Indonesian coffee beans. Like a forest that grows strong and tall, we
                        aspire to create a thriving community around exceptional coffee.</p>
                    <p class="mb-4">Our name "Senja" means "twilight" in Indonesian, reflecting those perfect moments when
                        day meets night - just like how our coffee brings people together in perfect harmony.</p>
                    <p class="mb-4">We work directly with local farmers across Indonesia's coffee-growing regions, ensuring
                        fair trade practices and sustainable farming methods that benefit both our partners and the
                        environment.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="section-padding bg-light" data-aos="fade-up">
        <div class="container" data-aos="fade-up">
            <div class="row" data-aos="fade-up" data-aos-delay="100">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm" data-aos="zoom-in" data-aos-delay="100">
                        <div class="card-body p-5">
                            <div class="coffee-bg rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 60px; height: 60px;">
                                <i class="fas fa-bullseye fa-lg text-white"></i>
                            </div>
                            <h3 class="fw-normal text-coffee mb-3">Our Mission</h3>
                            <p class="text-muted">To elevate the coffee experience by delivering exceptional quality,
                                fostering sustainable practices, and building meaningful connections within our community.
                                We strive to make every cup a moment of joy and discovery.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm" data-aos="zoom-in" data-aos-delay="200">
                        <div class="card-body p-5">
                            <div class="coffee-bg rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 60px; height: 60px;">
                                <i class="fas fa-eye fa-lg text-white"></i>
                            </div>
                            <h3 class="fw-normal text-coffee mb-3">Our Vision</h3>
                            <p class="text-muted">To become the leading specialty coffee brand that celebrates Indonesian
                                coffee heritage while setting new standards for quality, sustainability, and community
                                impact in the global coffee industry.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values -->
    <section class="section-padding" data-aos="fade-up">
        <div class="container" data-aos="fade-up">
            <div class="row text-center mb-5" data-aos="fade-up">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-normal text-coffee mb-3">Our Values</h2>
                    <p class="lead text-muted">The principles that guide everything we do</p>
                </div>
            </div>

            <div class="row g-4" data-aos="fade-up" data-aos-delay="100">
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-center">
                        <div class="coffee-bg rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-leaf fa-2x text-white"></i>
                        </div>
                        <h5 class="fw-normal mb-3">Sustainability</h5>
                        <p class="text-muted">Committed to environmental responsibility and supporting sustainable farming
                            practices.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-center">
                        <div class="coffee-bg rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-star fa-2x text-white"></i>
                        </div>
                        <h5 class="fw-normal mb-3">Excellence</h5>
                        <p class="text-muted">Pursuing perfection in every bean, every roast, and every cup we serve.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-center">
                        <div class="coffee-bg rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-handshake fa-2x text-white"></i>
                        </div>
                        <h5 class="fw-normal mb-3">Community</h5>
                        <p class="text-muted">Building strong relationships with farmers, customers, and our local
                            community.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="text-center">
                        <div class="coffee-bg rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-lightbulb fa-2x text-white"></i>
                        </div>
                        <h5 class="fw-normal mb-3">Innovation</h5>
                        <p class="text-muted">Continuously improving our processes and exploring new ways to enhance coffee
                            experiences.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="section-padding bg-light" data-aos="fade-up">
        <div class="container" data-aos="fade-up">
            <div class="row text-center mb-5" data-aos="fade-up">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-normal text-coffee mb-3">Meet Our Team</h2>
                    <p class="lead text-muted">The passionate people behind Senja Coffee</p>
                </div>
            </div>

            <div class="row g-4" data-aos="fade-up" data-aos-delay="100">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="card border-0 shadow-sm card-hover">
                        <div class="card-body text-center p-4">
                            <div class="coffee-bg rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 120px; height: 120px;">
                                <i class="fas fa-user fa-3x text-white"></i>
                            </div>
                            <h5 class="fw-normal mb-2">Akbar</h5>
                            <p class="text-coffee fw-medium mb-2">Founder & CEO</p>
                            <p class="text-muted small">Passionate about coffee since childhood, Akbar started this journey
                                to share Indonesia's coffee heritage with the world.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="card border-0 shadow-sm card-hover">
                        <div class="card-body text-center p-4">
                            <div class="coffee-bg rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 120px; height: 120px;">
                                <i class="fas fa-user fa-3x text-white"></i>
                            </div>
                            <h5 class="fw-normal mb-2">Zidan</h5>
                            <p class="text-coffee fw-medium mb-2">Head Roaster</p>
                            <p class="text-muted small">With 10+ years of roasting experience, Zidan ensures every batch
                                meets our exceptional quality standards.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="card border-0 shadow-sm card-hover">
                        <div class="card-body text-center p-4">
                            <div class="coffee-bg rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 120px; height: 120px;">
                                <i class="fas fa-user fa-3x text-white"></i>
                            </div>
                            <h5 class="fw-normal mb-2">Agus</h5>
                            <p class="text-coffee fw-medium mb-2">Quality Manager</p>
                            <p class="text-muted small">Agus oversees our quality control processes and maintains
                                relationships with our coffee farming partners.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="coffee-bg text-white section-padding" data-aos="fade-in">
        <div class="container text-center">
            <div class="row" data-aos="fade-up" data-aos-delay="100">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-normal mb-4">Join Our Coffee Journey</h2>
                    <p class="lead mb-4">Experience the passion, quality, and community that makes Senja Coffee special.
                        Visit us today and taste the difference.</p>
                    <a href="{{ route('contact') }}" class="btn btn-light btn-lg px-4">Get In Touch</a>
                </div>
            </div>
        </div>
    </section>
@endsection