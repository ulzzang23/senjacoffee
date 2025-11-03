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

@section('title', 'Contact Us - Senja Coffee Shop')

@section('content')
    <!-- Hero Section -->
    <section class="coffee-bg text-white py-5">
        <div class="container">
            <div class="row align-items-center min-vh-50">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Contact Us</h1>
                    <p class="lead">Get in touch with us for any questions, feedback, or to plan your visit</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Information -->
    <section class="section-padding">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="card h-100 border-0 shadow-sm text-center animate__animated animate__fadeIn">
                        <div class="card-body p-4">
                            <div class="coffee-bg rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 80px; height: 80px;">
                                <i class="fas fa-map-marker-alt fa-2x text-white"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Visit Our Store</h5>
                            <p class="text-muted mb-2">Jl. Buah Batu No.159,</p>
                            <p class="text-muted mb-2">Kota Bandung, Jawa Bara</p>
                            <p class="text-muted">Indonesia 40264</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="card h-100 border-0 shadow-sm text-center">
                        <div class="card-body p-4">
                            <div class="coffee-bg rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 80px; height: 80px;">
                                <i class="fas fa-phone fa-2x text-white"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Call Us</h5>
                            <p class="text-muted mb-2">Phone: +62 895 1965 8853</p>
                            <p class="text-muted mb-2">WhatsApp: +62 812 8786 7137</p>
                            <p class="text-muted">Available 7 AM - 10 PM</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="card h-100 border-0 shadow-sm text-center">
                        <div class="card-body p-4">
                            <div class="coffee-bg rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 80px; height: 80px;">
                                <i class="fas fa-envelope fa-2x text-white"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Email Us</h5>
                            <p class="text-muted mb-2">info@senjacoffe.com</p>
                            <p class="text-muted mb-2">orders@senjacoffe.com</p>
                            <p class="text-muted">We reply within 24 hours</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form & Map -->
    <section class="section-padding bg-light">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-5">
                            <h3 class="fw-bold text-coffee mb-4">Send Us a Message</h3>
                            <form>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="firstName" class="form-label fw-medium">First Name</label>
                                        <input type="text" class="form-control" id="firstName" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="lastName" class="form-label fw-medium">Last Name</label>
                                        <input type="text" class="form-control" id="lastName" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="email" class="form-label fw-medium">Email Address</label>
                                        <input type="email" class="form-control" id="email" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="phone" class="form-label fw-medium">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone">
                                    </div>
                                    <div class="col-12">
                                        <label for="subject" class="form-label fw-medium">Subject</label>
                                        <select class="form-select" id="subject" required>
                                            <option value="">Select a subject</option>
                                            <option value="general">General Inquiry</option>
                                            <option value="order">Order Support</option>
                                            <option value="catering">Catering Services</option>
                                            <option value="workshop">Coffee Workshops</option>
                                            <option value="feedback">Feedback</option>
                                            <option value="partnership">Partnership</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label for="message" class="form-label fw-medium">Message</label>
                                        <textarea class="form-control" id="message" rows="5"
                                            placeholder="Tell us how we can help you..." required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="newsletter">
                                            <label class="form-check-label" for="newsletter">
                                                Subscribe to our newsletter for updates and special offers
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-coffee btn-lg w-100">Send Message</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-0">
                            <div class="position-relative h-100" style="min-height: 400px;">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d253478.08076526996!2d107.32003211975096!3d-6.938909108962636!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e86323db09f1%3A0x8a185909e0829521!2sStarbucks%20Experience%20Bar%20Buah%20Batu!5e0!3m2!1sen!2sid!4v1756731469628!5m2!1sen!2sid"
                                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                                </iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Opening Hours -->
    <section class="section-padding">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-bold text-coffee mb-3" data-aos="fade-up" data-aos-delay="100">Opening Hours
                    </h2>
                    <p class="lead text-muted" data-aos="fade-up" data-aos-delay="150">Visit us during these hours for the
                        best coffee experience</p>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm" data-aos="zoom-in" data-aos-delay="100">
                        <div class="card-body p-5">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom"
                                        data-aos="fade-right" data-aos-delay="100">
                                        <span class="fw-medium">Monday</span>
                                        <span class="text-muted">7:00 AM - 10:00 PM</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom"
                                        data-aos="fade-right" data-aos-delay="150">
                                        <span class="fw-medium">Tuesday</span>
                                        <span class="text-muted">7:00 AM - 10:00 PM</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom"
                                        data-aos="fade-right" data-aos-delay="200">
                                        <span class="fw-medium">Wednesday</span>
                                        <span class="text-muted">7:00 AM - 10:00 PM</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center py-2"
                                        data-aos="fade-right" data-aos-delay="250">
                                        <span class="fw-medium">Thursday</span>
                                        <span class="text-muted">7:00 AM - 10:00 PM</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom"
                                        data-aos="fade-right" data-aos-delay="250">
                                        <span class="fw-medium">Friday</span>
                                        <span class="text-muted">7:00 AM - 10:00 PM</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom"
                                        data-aos="fade-right" data-aos-delay="300">
                                        <span class="fw-medium text-coffee">Saturday</span>
                                        <span class="text-coffee fw-medium">8:00 AM - 11:00 PM</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom"
                                        data-aos="fade-right" data-aos-delay="350">
                                        <span class="fw-medium text-coffee">Sunday</span>
                                        <span class="text-coffee fw-medium">8:00 AM - 11:00 PM</span>
                                    </div>
                                    <div class="py-2">
                                        <small class="text-muted">* Extended hours on weekends</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section-padding bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-bold text-coffee mb-3" data-aos="fade-up" data-aos-delay="100">Frequently Asked
                        Questions</h2>
                    <p class="lead text-muted" data-aos="fade-up" data-aos-delay="150">Quick answers to common questions</p>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        @foreach($faqs as $index => $faq)
                        <div class="accordion-item border-0 shadow-sm {{ $loop->last ? '' : 'mb-3' }}" data-aos="fade-up" data-aos-delay="{{ 100 + ($index * 50) }}">
                            <h2 class="accordion-header">
                                <button class="accordion-button {{ $index == 0 ? '' : 'collapsed' }} fw-medium" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq{{ $faq->id }}">
                                    {{ $faq->tanya }}
                                </button>
                            </h2>
                            <div id="faq{{ $faq->id }}" class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    {{ $faq->jawab }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="coffee-bg text-white section-padding">
        <div class="container text-center" data-aos="fade-up">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-bold mb-4">Ready to Visit Us?</h2>
                    <p class="lead mb-4">Come experience the warmth of our coffee shop and taste the difference quality
                        makes. We can't wait to serve you!</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="https://goo.gl/maps/example" class="btn btn-light btn-lg px-4" target="_blank">Get
                            Directions</a>
                        <a href="tel:+6221234567" class="btn btn-outline-light btn-lg px-4">Call Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection