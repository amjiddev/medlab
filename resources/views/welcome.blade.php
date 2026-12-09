<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $settings['home_browser_title'] ?? $settings['lab_name'] ?? 'MedLab Diagnostic Center' }}</title>

    <meta name="description" content="{{ $settings['home_hero_description'] ?? 'Professional and reliable medical laboratory testing services.' }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #087f8c;
            --dark: #123b4a;
            --light: #f3f9fa;
        }

        * {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            color: #263b45;
            margin: 0;
        }

        /* NAVBAR */

        .navbar {
            background: #fff;
            box-shadow: 0 2px 15px rgba(0,0,0,.06);
        }

        .brand {
            color: var(--dark);
            font-size: 23px;
            font-weight: 800;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link {
            color: #344b55;
            font-weight: 600;
            margin: 0 7px;
        }

        .nav-link:hover {
            color: var(--primary);
        }

        .btn-main {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 7px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
        }

        .btn-main:hover {
            background: #06636d;
            color: white;
        }

        /* HERO */

        .hero {
            min-height: 650px;
            display: flex;
            align-items: center;
            color: white;
            background:
                linear-gradient(90deg, rgba(8,35,48,.88), rgba(8,35,48,.48)),
                url('{{ !empty($settings["home_hero_image"]) ? asset("storage/" . $settings["home_hero_image"]) : "https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=2000&q=85" }}');
            background-size: cover;
            background-position: center;
        }

        .hero-content {
            max-width: 680px;
        }

        .hero h1 {
            font-size: clamp(38px, 5vw, 62px);
            font-weight: 800;
            line-height: 1.15;
            margin: 20px 0;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.8;
            color: #e2eef0;
        }

        /* GENERAL SECTIONS */

        .section-padding {
            padding: 85px 0;
        }

        .section-title {
            color: var(--dark);
            font-weight: 800;
            font-size: 36px;
        }

        .section-subtitle {
            color: #71828a;
            max-width: 650px;
            margin: 12px auto 40px;
        }

        /* TEST CARDS */

        .test-card {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #fff;
            border: 1px solid #e5edef;
            border-radius: 12px;
            padding: 18px 12px;
            height: 100%;
            transition: .25s;
        }

        .test-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(0,0,0,.07);
            border-color: #c5e5e8;
        }

        .test-icon {
            flex: 0 0 45px;
            width: 45px;
            height: 45px;
            display: grid;
            place-items: center;
            background: #e6f6f7;
            color: #087f8c;
            border-radius: 10px;
            font-size: 20px;
        }

        .test-info {
            min-width: 0;
            flex: 1;
        }

        .test-info h6 {
            font-size: 14px;
            font-weight: 750;
            color: #123b4a;
            margin: 0 0 7px;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .test-info h6 span {
            color: #71828a;
            font-weight: 500;
            font-size: 12px;
        }

        .test-time {
            font-size: 12px;
            color: #087f8c;
            font-weight: 700;
        }

        /* FOUR CARDS PER ROW ON DESKTOP */

        @media (min-width: 992px) {
            #services .row > .test-column {
                flex: 0 0 25%;
                max-width: 25%;
                width: 25%;
            }
        }

        /* ABOUT */

        .about-section {
            background: var(--light);
        }

        .about-image {
            width: 100%;
            min-height: 350px;
            height: 100%;
            object-fit: cover;
            border-radius: 15px;
        }

        .about-point {
            display: flex;
            gap: 12px;
            margin: 20px 0;
        }

        .about-point i {
            color: var(--primary);
            margin-top: 4px;
        }

        /* CONTACT */

        .contact-card {
            background: white;
            border: 1px solid #e7eff1;
            padding: 25px;
            border-radius: 12px;
            height: 100%;
        }

        .contact-card i {
            color: var(--primary);
            font-size: 25px;
            margin-bottom: 15px;
        }

        /* FOOTER */

        footer {
            background: #102f3d;
            color: #d5e2e6;
            padding: 45px 0 20px;
        }

        footer h5 {
            color: white;
        }

        footer a {
            color: #d5e2e6;
            text-decoration: none;
        }

        footer a:hover {
            color: white;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.15);
            padding-top: 20px;
            margin-top: 30px;
        }

        /* RESPONSIVE */

        @media (max-width: 991px) {
            .hero {
                min-height: 580px;
            }
        }

        @media (max-width: 767px) {
            .section-padding {
                padding: 60px 0;
            }

            .section-title {
                font-size: 29px;
            }

            .test-card {
                padding: 15px 12px;
            }
        }

        @media (max-width: 575px) {
            .hero {
                min-height: 570px;
            }

            .brand {
                font-size: 19px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->

@if(($settings['home_nav_visible'] ?? '1') == '1')

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container py-2">

        <a class="brand" href="{{ route('home') }}">

            @if(!empty($settings['lab_logo']))
                <img
                    src="{{ asset('storage/' . $settings['lab_logo']) }}"
                    alt="Lab Logo"
                    style="height:42px;max-width:65px;object-fit:contain;"
                >
            @else
                <i class="fas fa-flask" style="color:#087f8c;"></i>
            @endif

            {{ $settings['lab_name'] ?? 'MedLab Diagnostic Center' }}

        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="#home">Home</a>
                </li>

                @if(($settings['home_tests_visible'] ?? '1') == '1')
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Our Tests</a>
                    </li>
                @endif

                
                @if(($settings['home_about_visible'] ?? '1') == '1')
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                @endif

                @if(($settings['home_contact_visible'] ?? '1') == '1')
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                @endif

                @auth

                    <li class="nav-item ms-lg-2">
                        <a href="{{ route('dashboard') }}" class="btn-main">
                            <i class="fas fa-gauge-high"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="btn btn-outline-danger" type="submit">
                                Logout
                            </button>
                        </form>
                    </li>

                @else

                    <li class="nav-item ms-lg-2">
                        <a href="{{ route('login') }}" class="btn-main">
                            <i class="fas fa-user-lock"></i>
                            {{ $settings['home_login_button_text'] ?? 'Admin Login' }}
                        </a>
                    </li>

                @endauth

            </ul>

        </div>
    </div>
</nav>

@endif


<!-- HERO SECTION -->

<section class="hero" id="home">
    <div class="container">

        <div class="hero-content">

            <span class="badge bg-info text-dark px-3 py-2">
                <i class="fas fa-heartbeat"></i>
                Your Health, Our Priority
            </span>

            <h1>
                {{ $settings['home_hero_title'] ?? 'Reliable Laboratory Testing for a Healthier Life' }}
            </h1>

            <p>
                {{ $settings['home_hero_description'] ?? 'We are committed to providing reliable laboratory services with professional care and attention.' }}
            </p>

            <div class="mt-4 d-flex flex-wrap gap-3">

                @if(($settings['home_hero_button_visible'] ?? '1') == '1')
                    <a href="#contact" class="btn-main">
                        {{ $settings['home_hero_button_text'] ?? 'Contact Us' }}
                    </a>
                @endif

                @if(($settings['home_tests_visible'] ?? '1') == '1')
                    <a href="#services" class="btn btn-outline-light px-4 py-3">
                        <i class="fas fa-microscope"></i>
                        {{ $settings['home_view_tests_button_text'] ?? 'View Our Tests' }}
                    </a>
                @endif

            </div>

        </div>
    </div>
</section>


<!-- OUR LABORATORY TESTS -->

@if(($settings['home_tests_visible'] ?? '1') == '1')

<section class="section-padding text-center" id="services">

    <div class="container">

        <h2 class="section-title">
            {{ $settings['home_tests_title'] ?? 'Our Laboratory Tests' }}
        </h2>

        <p class="section-subtitle">
            {{ $settings['home_tests_description'] ?? 'Explore our available laboratory tests and diagnostic services.' }}
        </p>

        <div class="row g-3 text-start">

            @forelse($tests as $test)

                <div class="col-12 col-sm-6 col-lg-3 test-column">

                    <div class="test-card">

                        <div class="test-icon">
                            <i class="fas fa-vial"></i>
                        </div>

                        <div class="test-info">

                            <h6>
                                {{ $test->name }}

                                @if($test->test_code)
                                    <span>({{ $test->test_code }})</span>
                                @endif
                            </h6>

                            <div class="test-time">
                                <i class="far fa-clock"></i>
                                {{ $test->processing_time ?: 'Time not specified' }}
                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center">
                    <p class="text-muted">
                        Our test information will be available soon.
                    </p>
                </div>

            @endforelse

        </div>

    </div>
</section>

@endif


<!-- ABOUT SECTION -->

@if(($settings['home_about_visible'] ?? '1') == '1')

<section class="section-padding about-section" id="about">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <img
                    class="about-image"
                    src="{{ !empty($settings['home_about_image']) ? asset('storage/' . $settings['home_about_image']) : 'https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1100&q=85' }}"
                    alt="Medical laboratory"
                >

            </div>

            <div class="col-lg-6">

                <span class="text-uppercase fw-bold" style="color:#087f8c;">
                    {{ $settings['home_about_title'] ?? 'About Our Laboratory' }}
                </span>

                <h2 class="section-title mt-2">
                    Quality Testing With Professional Care
                </h2>

                <p class="text-muted mt-3" style="line-height:1.9;">
                    {{ $settings['home_about_description'] ?? 'We provide professional laboratory testing services with a focus on accuracy, quality and patient care.' }}
                </p>

                <div class="about-point">
                    <i class="fas fa-circle-check"></i>
                    <div>
                        <strong>Reliable Services</strong>
                        <p class="text-muted mb-0">
                            Careful handling of laboratory testing services.
                        </p>
                    </div>
                </div>

                <div class="about-point">
                    <i class="fas fa-circle-check"></i>
                    <div>
                        <strong>Professional Care</strong>
                        <p class="text-muted mb-0">
                            A commitment to patient service and support.
                        </p>
                    </div>
                </div>

                <div class="about-point">
                    <i class="fas fa-circle-check"></i>
                    <div>
                        <strong>Convenient Support</strong>
                        <p class="text-muted mb-0">
                            Contact our laboratory for information and assistance.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endif


<!-- CONTACT SECTION -->

@if(($settings['home_contact_visible'] ?? '1') == '1')

<section class="section-padding" id="contact">

    <div class="container text-center">

        <h2 class="section-title">
            {{ $settings['home_contact_title'] ?? 'Contact Our Laboratory' }}
        </h2>

        <p class="section-subtitle">
            {{ $settings['home_contact_description'] ?? 'Get in touch with us for information about our laboratory services.' }}
        </p>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="contact-card">
                    <i class="fas fa-location-dot"></i>
                    <h5>Our Address</h5>
                    <p class="text-muted mb-0">
                        {{ $settings['lab_address'] ?? 'Contact us for our laboratory address.' }}
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-card">
                    <i class="fas fa-phone"></i>
                    <h5>Phone Number</h5>
                    <p class="text-muted mb-0">
                        {{ $settings['lab_phone'] ?? 'Contact number not available.' }}
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-card">
                    <i class="fas fa-envelope"></i>
                    <h5>Email Address</h5>
                    <p class="text-muted mb-0">
                        {{ $settings['lab_email'] ?? 'Email address not available.' }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

@endif


<!-- FOOTER -->

<footer>

    <div class="container">

        <div class="row g-4">

            <div class="col-lg-6">

                <h5>
                    <i class="fas fa-flask"></i>
                    {{ $settings['lab_name'] ?? 'MedLab Diagnostic Center' }}
                </h5>

                @if(($settings['home_footer_visible'] ?? '1') == '1')
                    <p class="mt-3">
                        {{ $settings['home_footer_description'] ?? $settings['report_footer'] ?? 'Providing reliable and professional laboratory diagnostic services.' }}
                    </p>
                @endif

            </div>

            <div class="col-lg-3">

                <h5>Quick Links</h5>

                <p><a href="#home">Home</a></p>

                @if(($settings['home_about_visible'] ?? '1') == '1')
                    <p><a href="#about">About Us</a></p>
                @endif

                @if(($settings['home_tests_visible'] ?? '1') == '1')
                    <p><a href="#services">Our Tests</a></p>
                @endif

            </div>

            <div class="col-lg-3">

                <h5>Admin</h5>

                <p>
                    <a href="{{ route('login') }}">
                        {{ $settings['home_login_button_text'] ?? 'Admin Login' }}
                    </a>
                </p>
                
                @if(($settings['home_contact_visible'] ?? '1') == '1')
                    <p><a href="#contact">Contact</a></p>
                @endif

            </div>

        </div>

        <div class="footer-bottom text-center">

            <small>
                &copy; {{ date('Y') }}
                {{ $settings['lab_name'] ?? 'MedLab Diagnostic Center' }}.
                All rights reserved.
            </small>

        </div>

    </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
