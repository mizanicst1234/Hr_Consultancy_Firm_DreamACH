@extends('frontend.layouts.app')

@section('title','HR Advisor - Home')

@section('content')

{{-- HERO --}}
<section class="hero-wrapper">
    <div class="container hero-inner">
        <div class="row g-0">
            <div class="col-lg-7">
                <div class="hero-slide">
                    <div class="hero-title-sub">Your Strategic</div>
                    <h1 class="hero-title-main">Human Resource Solution Partner</h1>
                    <button class="btn btn-primary hero-btn">More Info</button>
                </div>
            </div>
            <div class="col-lg-5">
                <img src="{{ asset('asset/frontend/img/hero-1.jpg') }}" alt="HR Hero" class="hero-image">
            </div>
        </div>
    </div>
    <div class="hero-indicators">
        <span>1 / 3</span>
    </div>
</section>

{{-- CORE SERVICES --}}
<section class="section section-light">
    <div class="container">
        <div class="row align-items-start mb-4">
            <div class="col-lg-6">
                <div class="section-title-sub">Core Services</div>
                <div class="section-title-main">
                    We deliver HR outsourcing services through an integrated technology
                </div>
            </div>
            <div class="col-lg-6">
                <p class="section-text mb-0">
                    We offer comprehensive employment services such as payroll and benefits administration,
                    HR management, and assistance with employer compliance. With our company as your strategic HR partner,
                    you can focus on developing your products, services and employees, instead of HR.
                </p>
            </div>
        </div>

        <div class="row g-0">
            <div class="col-md-3">
                <div class="service-card h-100">
                    <div class="service-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <h5>Talent Acquisition</h5>
                    <p>Identify and attract the right talent for your organization.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="service-card highlight h-100">
                    <div class="service-icon">
                        <i class="bi bi-bar-chart-line"></i>
                    </div>
                    <h5>Leadership Training</h5>
                    <p>Develop leadership competencies to drive your business forward.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="service-card h-100">
                    <div class="service-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <h5>Compensation Consulting</h5>
                    <p>Design fair, transparent and competitive reward systems.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="service-card h-100">
                    <div class="service-icon">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <h5>Corporate Ethics Program</h5>
                    <p>Promote compliance, ethics and robust corporate culture.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ADVANTAGES / SPLIT --}}
<section class="section section-soft">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="section-title-sub">Core Services</div>
                <h3 class="section-title-main">Advantages</h3>
                <p class="section-text">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt
                    ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.
                </p>

                <div class="mt-4">
                    <div class="mini-progress-label d-flex justify-content-between">
                        <span>Talent Acquisition</span>
                        <span>93%</span>
                    </div>
                    <div class="progress mini-progress">
                        <div class="progress-bar" style="width: 93%"></div>
                    </div>

                    <div class="mini-progress-label d-flex justify-content-between">
                        <span>Compensation Consulting</span>
                        <span>79%</span>
                    </div>
                    <div class="progress mini-progress">
                        <div class="progress-bar" style="width: 79%"></div>
                    </div>

                    <div class="mini-progress-label d-flex justify-content-between">
                        <span>Corporate Ethics Program</span>
                        <span>85%</span>
                    </div>
                    <div class="progress mini-progress">
                        <div class="progress-bar" style="width: 85%"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                {{-- nice office image --}}
                <img src="{{ asset('asset/frontend/img/photo3.jpg') }}" class="img-fluid" alt="Advantages">
            </div>
        </div>
    </div>
</section>

{{-- QUOTE BAND --}}
<section class="section-gradient">
    <div class="container quote-overlay">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <p>“ Focus on Your Mission While We Focus on Our HR ”</p>
                <span>Team HR Advisor</span>
            </div>
        </div>
    </div>
</section>

{{-- TEAM PREVIEW --}}
<section class="section section-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-6">
                <div class="section-title-sub">Our Team</div>
                <div class="section-title-main">Helping You Put Systems in Place that Work</div>
            </div>
            <div class="col-lg-6">
                <p class="section-text mb-0">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                    ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card team-card border-0 shadow-sm">
                    <img src="{{ asset('asset/frontend/img/avatar.png') }}" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5>Amanda Black</h5>
                        <span>HR Advisor</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card team-card border-0 shadow-sm">
                    <img src="{{ asset('asset/frontend/img/avatar2.png') }}" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5>Edward Wiley</h5>
                        <span>HR Consultant</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card team-card border-0 shadow-sm">
                    <img src="{{ asset('asset/frontend/img/avatar3.png') }}" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5>Rebecca Gordon</h5>
                        <span>Training Specialist</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- BLOG / UPDATES --}}
<section id="blog" class="section section-soft">
    <div class="container">
        <div class="section-title-sub">Our Updates</div>
        <h3 class="section-title-main mb-4">Skills, Capabilities &amp; Characteristic Assessment</h3>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm blog-main">
                    <img src="{{ asset('asset/frontend/img/photo4.jpg') }}" class="card-img-top" alt="">
                    <div class="card-body">
                        <div class="blog-meta">Posted February 3, 2016 • Motivation</div>
                        <h4 class="blog-title">Skills, Capabilities &amp; Characteristic Assessment</h4>
                        <p class="blog-text">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                            incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation
                            ullamco laboris nisi ut aliquip ex ea commodo consequat.
                        </p>
                        <button class="btn btn-small-outline mt-2">Keep Reading</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="section-title-sub mb-0">All Posts</div>
                </div>

                <div class="sidebar-post">
                    <img src="{{ asset('asset/frontend/img/avatar4.png') }}" alt="">
                    <div>
                        <h6>Developing Performance Goals and Standards</h6>
                        <span>February 3, 2016 • Motivation</span>
                    </div>
                </div>
                <div class="sidebar-post">
                    <img src="{{ asset('asset/frontend/img/avatar5.png') }}" alt="">
                    <div>
                        <h6>Essential Skills of Communicating</h6>
                        <span>February 3, 2016 • Motivation</span>
                    </div>
                </div>

                <button class="btn btn-sidebar mt-3 w-100">View All Posts</button>
            </div>
        </div>
    </div>
</section>

@endsection
