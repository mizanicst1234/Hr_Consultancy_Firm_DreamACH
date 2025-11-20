@extends('frontend.layouts.app')

@section('title','HR Advisor - Services')

@section('content')

<section class="internal-hero-strip">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="internal-hero-title">Our Services</div>
        <div class="breadcrumb-custom">
            Home / SERVICES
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
