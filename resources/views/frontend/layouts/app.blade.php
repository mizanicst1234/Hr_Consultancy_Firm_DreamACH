<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>@yield('title','HR Advisor')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Base font --}}
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    {{-- Custom CSS (inline so it’s self-contained; move to public/assets/css/frontend.css if you want) --}}
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            color: #333;
            background-color: #ffffff;
        }

        a {
            text-decoration: none;
        }

        /* Top gradient header background strip */
        .top-gradient {
            background: linear-gradient(90deg, #005a9c, #0092c7);
            color: #fff;
        }

        .navbar-brand span.logo-square {
            display: inline-block;
            width: 28px;
            height: 28px;
            border-radius: 4px;
            margin-right: 8px;
            background: linear-gradient(135deg, #00b894, #0984e3);
            position: relative;
        }

        .navbar-brand span.logo-square::after {
            content: '';
            position: absolute;
            inset: 6px;
            border-radius: 3px;
            border: 2px solid rgba(255,255,255,0.6);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1px;
            font-size: 18px;
            text-transform: uppercase;
        }

        .navbar-nav .nav-link {
            font-size: 14px;
            text-transform: uppercase;
            padding-right: 1.4rem;
            padding-left: 1.4rem;
            color: #ffffffcc;
        }

        .navbar-nav .nav-link.active,
        .navbar-nav .nav-link:hover {
            color: #fff;
        }

        .top-contact {
            font-size: 13px;
            color: #ffffffcc;
        }

        .social-icons a {
            font-size: 14px;
            margin-left: 10px;
            color: #ffffffcc;
        }

        .social-icons a:hover {
            color: #fff;
        }

        /* Hero slider */
        .hero-wrapper {
            background: linear-gradient(90deg, #005a9c, #0092c7);
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .hero-inner {
            background-color: #fff;
            margin-top: 56px; /* align with navbar */
        }

        .hero-slide {
            padding: 60px 80px;
        }

        .hero-title-sub {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #81d4fa;
        }

        .hero-title-main {
            font-size: 32px;
            font-weight: 700;
            max-width: 340px;
            line-height: 1.3;
        }

        .hero-btn {
            margin-top: 30px;
            padding: 10px 30px;
            font-size: 13px;
            text-transform: uppercase;
            border-radius: 0;
            background-color: #00a6d6;
            border: none;
        }

        .hero-btn:hover {
            background-color: #008bb4;
        }

        .hero-image {
            object-fit: cover;
            width: 100%;
            height: 340px;
        }

        .hero-indicators {
            position: absolute;
            left: 0;
            bottom: 10px;
            width: 100%;
            text-align: center;
            color: #fff;
            font-size: 12px;
        }

        /* Generic section styling */
        section.section {
            padding: 80px 0;
        }

        section.section-light {
            background-color: #ffffff;
        }

        section.section-soft {
            background-color: #f5f9fb;
        }

        section.section-gradient {
            background: linear-gradient(90deg, rgba(0,90,156,0.9), rgba(0,146,199,0.9));
            color: #fff;
            position: relative;
        }

        .section-title-sub {
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #00a6d6;
            margin-bottom: 5px;
        }

        .section-title-main {
            font-size: 26px;
            font-weight: 600;
            margin-bottom: 18px;
        }

        .section-text {
            font-size: 14px;
            color: #777;
            line-height: 1.8;
        }

        /* Icon cards (services) */
        .service-card {
            background-color: #f4f8fb;
            text-align: center;
            padding: 30px 15px;
            border-radius: 0;
            border: 1px solid #e6eef3;
            transition: all .2s ease;
        }

        .service-card.highlight {
            background: linear-gradient(180deg, #007eb8, #005a9c);
            color: #fff;
        }

        .service-card h5 {
            font-size: 13px;
            text-transform: uppercase;
            margin-top: 18px;
            letter-spacing: 1px;
        }

        .service-card p {
            font-size: 13px;
            margin-top: 6px;
            color: inherit;
        }

        .service-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.5);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .service-card:not(.highlight) .service-icon {
            border-color: #00a6d6;
        }

        .service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.06);
        }

        /* Advantages / split section */
        .advantages-box {
            background-color: #f5f9fb;
            padding: 40px;
        }

        .advantages-box h3 {
            font-size: 22px;
            margin-bottom: 20px;
        }

        .list-unstyled li {
            font-size: 14px;
            margin-bottom: 10px;
        }

        .mini-progress-label {
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 3px;
        }

        .mini-progress {
            height: 4px;
            border-radius: 0;
        }

        /* Quote band */
        .quote-overlay {
            background: linear-gradient(90deg, rgba(0,90,156,0.93), rgba(0,146,199,0.93));
            color: #fff;
            padding: 70px 0;
        }

        .quote-overlay p {
            font-size: 20px;
        }

        .quote-overlay span {
            font-size: 14px;
        }

        /* Team cards */
        .team-card img {
            height: 190px;
            object-fit: cover;
        }

        .team-card .card-body {
            text-align: center;
            padding: 18px 10px 20px;
        }

        .team-card h5 {
            font-size: 15px;
            margin-bottom: 3px;
        }

        .team-card span {
            font-size: 12px;
            color: #8b8b8b;
        }

        /* Blog / updates */
        .blog-main img {
            height: 240px;
            object-fit: cover;
        }

        .blog-meta {
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #00a6d6;
            margin-bottom: 8px;
        }

        .blog-title {
            font-size: 17px;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .blog-text {
            font-size: 14px;
            color: #777;
        }

        .btn-small-outline {
            border-radius: 0;
            padding: 7px 18px;
            font-size: 12px;
            text-transform: uppercase;
            border: 1px solid #00a6d6;
            color: #00a6d6;
        }

        .btn-small-outline:hover {
            background-color: #00a6d6;
            color: #fff;
        }

        .sidebar-post {
            display: flex;
            margin-bottom: 18px;
        }

        .sidebar-post img {
            width: 80px;
            height: 60px;
            object-fit: cover;
            margin-right: 14px;
        }

        .sidebar-post h6 {
            font-size: 13px;
            margin-bottom: 3px;
        }

        .sidebar-post span {
            font-size: 11px;
            text-transform: uppercase;
            color: #00a6d6;
        }

        .btn-sidebar {
            background-color: #8cc34b;
            color: #fff;
            border-radius: 0;
            border: none;
            font-size: 12px;
            text-transform: uppercase;
            padding: 9px 24px;
        }

        /* Footer */
        footer.footer-main {
            background: linear-gradient(90deg, #005a9c, #0092c7);
            color: #fff;
            padding: 50px 0 30px;
            font-size: 13px;
        }

        footer .footer-title {
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        footer .footer-links a {
            display: block;
            color: #ffffffcc;
            margin-bottom: 6px;
            font-size: 13px;
        }

        footer .footer-links a:hover {
            color: #fff;
        }

        .footer-contact li {
            list-style: none;
            margin-bottom: 10px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.2);
            margin-top: 25px;
            padding-top: 10px;
            font-size: 12px;
            color: #ffffffaa;
        }

        .subscribe-input {
            border-radius: 0;
            border: none;
            padding: 8px 10px;
            font-size: 13px;
        }

        .subscribe-btn {
            border-radius: 0;
            border: none;
            margin-top: 8px;
            padding: 7px 18px;
            font-size: 12px;
            text-transform: uppercase;
            background-color: #00a6d6;
        }

        /* Internal hero (for Team / Services pages) */
        .internal-hero-strip {
            height: 80px;
            background: linear-gradient(90deg, #005a9c, #0092c7);
            color: #fff;
            display: flex;
            align-items: center;
        }

        .internal-hero-title {
            font-size: 18px;
            font-weight: 500;
        }

        .breadcrumb-custom {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #ffffffaa;
        }

        /* Team / Skills page */
        .progress-label {
            font-size: 13px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .progress-slim {
            height: 5px;
            border-radius: 0;
            margin-bottom: 15px;
        }

        /* Courses grid */
        .course-card img {
            height: 150px;
            object-fit: cover;
        }

        .course-card .card-body {
            padding: 16px 16px 18px;
        }

        .course-card h5 {
            font-size: 15px;
            margin-bottom: 6px;
        }

        .course-meta {
            font-size: 13px;
            color: #00a6d6;
        }

        .course-price {
            font-size: 20px;
            font-weight: 600;
        }

        @media (max-width: 991.98px) {
            .hero-slide {
                padding: 40px 20px 50px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

@include('frontend.partials.header')

<main>
    @yield('content')
</main>

@include('frontend.partials.footer')

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>
</html>
