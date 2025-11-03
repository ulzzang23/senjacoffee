<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Senja Coffee Shop')</title>
    @if(isset($profile) && $profile->favicon)
    <link rel="icon" type="image/png" href="{{ $profile->favicon }}">
    @endif

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .navbar-brand {
            font-weight: 400;
            font-size: 1.5rem;
            color: #00704A !important;
        }

        .navbar-nav .nav-link {
            font-weight: 400;
            margin: 0 10px;
            color: #333 !important;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: #00704A !important;
        }

        .btn-coffee {
            background-color: #00704A;
            border-color: #00704A;
            color: white;
            font-weight: 400;
            padding: 10px 25px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .btn-coffee:hover {
            background-color: #005A3C;
            border-color: #005A3C;
            color: white;
            transform: translateY(-2px);
        }

        .coffee-bg {
            background: linear-gradient(135deg, #00704A 0%, #005A3C 100%);
        }

        .text-coffee {
            color: #00704A;
        }

        .section-padding {
            padding: 80px 0;
        }

        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        footer {
            background-color: #2c1810;
            color: white;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            background-color: #00704A;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .social-icon:hover {
            background-color: #005A3C;
            color: white;
        }
    </style>

    @yield('styles')
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-coffee me-2"></i>Senja Coffee
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('services') }}">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('testimonials') }}">Testimonials</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">Contact Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main style="margin-top: 76px;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-5 coffee-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="text-white fw-normal mb-3">
                        <i class="fas fa-coffee me-2"></i>Senja Coffee
                    </h5>
                    <p class="text-light mb-3">Bringing you the finest coffee experience with premium Indonesian coffee
                        beans. Every cup tells a story of quality and passion.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="social-icon">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.instagram.com/kaiskuukzky/" class="social-icon">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://x.com/chillwhithkaii" class="social-icon">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.linkedin.com/in/arief-akbar/" class="social-icon">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="text-white fw-normal mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-light text-decoration-none">Home</a></li>
                        <li><a href="{{ route('about') }}" class="text-light text-decoration-none">About</a></li>
                        <li><a href="{{ route('services') }}" class="text-light text-decoration-none">Services</a></li>
                        <li><a href="{{ route('contact') }}" class="text-light text-decoration-none">Contact</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="text-white fw-normal mb-3">Contact Info</h6>
                    <p class="text-light mb-2"><i class="fas fa-map-marker-alt me-2"></i>Bandung, Indonesia</p>
                    <p class="text-light mb-2"><i class="fas fa-phone me-2"></i>+62 812-8786-7137</p>
                    <p class="text-light mb-2"><i class="fas fa-envelope me-2"></i>info@senjacoffee.com</p>
                </div>

                <div class="col-lg-3 mb-4">
                    <h6 class="text-white fw-normal mb-3">Opening Hours</h6>
                    <p class="text-light mb-2">Monday - Friday: 7:00 AM - 10:00 PM</p>
                    <p class="text-light mb-2">Saturday - Sunday: 8:00 AM - 11:00 PM</p>
                </div>
            </div>

            <hr class="my-4 border-light">

            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="text-light mb-0">&copy; 2025 Senja Coffee. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-light mb-0">Made with <i class="fas fa-heart text-danger"></i> for coffee lovers</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        document.addEventListener('DOMContentLoaded', function () {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true,
                mirror: false
            });
        });
    </script>

    @yield('scripts')
</body>

</html>