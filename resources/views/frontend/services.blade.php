@extends('frontend.layouts.app')

@section('title','HR Advisor - Services')

@section('content')

{{-- HERO --}}
<section class="hero-wrapper">
    <div class="container hero-inner">
        <div class="row g-0">
            <div class="col-lg-7">
                <div class="hero-slide">
                    <div class="hero-title-sub">Expert Knowledge</div>
                    <h1 class="hero-title-main">Transforming The Work Place</h1>
                    <button class="btn btn-primary hero-btn">More Info</button>
                </div>
            </div>
            <div class="col-lg-5">
                <img src="{{ asset('asset/frontend/img/hero-1.jpg') }}" alt="Transforming" class="hero-image">
            </div>
        </div>
    </div>
    <div class="hero-indicators">
        <span>2 / 3</span>
    </div>
</section>

{{-- HOW WE ARE DIFFERENT --}}
<section class="section section-light">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="section-title-sub">How We Are Different</div>
                <div class="section-title-main">
                    Helping to create engaging, productive and profitable organizations
                </div>
                <p class="section-text">
                    HR Advisor is a recruitment company that provides a comprehensive service that identifies
                    the role requirements, the experience and skills needed and the key competencies of the job.
                </p>
                <p class="section-text mb-0">
                    We provide a broad menu of Human Resource Outsourcing services for companies, from a complete HR department,
                    to strategic partnerships and HR consulting.
                </p>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('asset/frontend/img/photo2.png') }}" class="img-fluid" alt="Different">
            </div>
        </div>
    </div>
</section>

{{-- COMPANIES BENEFITS --}}
<section class="section section-soft">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="section-title-sub">HR Consulting Services</div>
                <h3 class="section-title-main">Companies Benefits</h3>
                <p class="section-text">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                    labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris,
                    nisi ut aliquip ex ea commodo consequat.
                </p>
                <button class="btn btn-small-outline mt-3">More Info</button>
            </div>
            <div class="col-lg-6">
                <div class="row text-center">
                    <div class="col-6 mb-4">
                        <div class="display-6 fw-bold">536</div>
                        <div class="section-text">Companies Helped</div>
                    </div>
                    <div class="col-6 mb-4">
                        <div class="display-6 fw-bold">103</div>
                        <div class="section-text">Leadership Programs</div>
                    </div>
                    <div class="col-6">
                        <div class="display-6 fw-bold">663</div>
                        <div class="section-text">Training Courses</div>
                    </div>
                    <div class="col-6">
                        <div class="display-6 fw-bold">245</div>
                        <div class="section-text">Strategic Partners</div>
                    </div>
                </div>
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
                    We offer comprehensive employment services such as payroll and benefits administration, HR management,
                    and assistance with employer compliance. With our company as your strategic HR partner, you can focus on
                    developing your products, services and employees, instead of HR.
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
                    <p>Identify and attract the right talent.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="service-card highlight h-100">
                    <div class="service-icon">
                        <i class="bi bi-bar-chart"></i>
                    </div>
                    <h5>Leadership Training</h5>
                    <p>Build strong leaders at every level.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="service-card h-100">
                    <div class="service-icon">
                        <i class="bi bi-cash"></i>
                    </div>
                    <h5>Compensation Consulting</h5>
                    <p>Design effective compensation models.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="service-card h-100">
                    <div class="service-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5>Corporate Ethics Program</h5>
                    <p>Promote ethics and compliance.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- TESTIMONIAL + IMAGE --}}
<section class="section section-soft">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="advantages-box">
                    <p class="mb-2 section-text">
                        HR Advisor responded quickly to questions and were a pleasure to work with.
                    </p>
                    <strong>Jessica Williams</strong><br>
                    <span class="text-muted" style="font-size: 13px;">Founder, New Look</span>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('asset/frontend/img/photo3.jpg') }}" class="img-fluid" alt="Testimonial">
            </div>
        </div>
    </div>
</section>

{{-- ONLINE COURSES --}}
<section class="section section-light">
    <div class="container">
        <h3 class="section-title-main mb-4">Online Courses</h3>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card course-card border-0 shadow-sm">
                    <img src="{{ asset('asset/frontend/img/boxed-bg.jpg') }}" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5>Operational Management and Strategic Planning</h5>
                        <div class="course-price">$120</div>
                        <div class="course-meta">per year</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card course-card border-0 shadow-sm">
                    <img src="{{ asset('asset/frontend/img/boxed-bg.png') }}" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5>Team Building and Team Management</h5>
                        <div class="course-price">Free!</div>
                        <div class="course-meta">&nbsp;</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card course-card border-0 shadow-sm">
                    <img src="{{ asset('asset/frontend/img/photo4.jpg') }}" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5>Improving Resource Management</h5>
                        <div class="course-price">$80</div>
                        <div class="course-meta">monthly</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card course-card border-0 shadow-sm">
                    <img src="{{ asset('asset/frontend/img/photo2.png') }}" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5>Leadership Essentials</h5>
                        <div class="course-price">$65</div>
                        <div class="course-meta">per course</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <button class="btn btn-small-outline">More Info</button>
        </div>
    </div>
</section>

@endsection
