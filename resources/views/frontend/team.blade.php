@extends('frontend.layouts.app')

@section('title','HR Advisor - Our Team')

@section('content')

{{-- INTERNAL HERO STRIP --}}
<section class="internal-hero-strip">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="internal-hero-title">Our Team</div>
        <div class="breadcrumb-custom">
            Home / Feature / About Us
        </div>
    </div>
</section>

{{-- ABOUT OUR TEAM --}}
<section class="section section-light">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-title-sub">Helping You Put Systems in Place That Work</div>
            <h2 class="section-title-main">About Our Team</h2>
        </div>

        <div class="row justify-content-center mb-4">
            <div class="col-lg-10">
                <img src="{{ asset('asset/frontend/img/photo3.jpg') }}" class="img-fluid mb-4" alt="Our Team">
                <p class="section-text">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                    ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi
                    ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore
                    eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit
                    anim id est laborum.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- OUR PROFESSIONALS --}}
<section class="section section-soft">
    <div class="container">
        <div class="text-center mb-4">
            <div class="section-title-sub">Helping You Put Systems in Place That Work</div>
            <h2 class="section-title-main">Our Professionals</h2>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-4 col-lg-3">
                <div class="card team-card border-0 shadow-sm">
                    <img src="{{ asset('asset/frontend/img/avatar.png') }}" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5>Amanda Black</h5>
                        <span>HR Advisor</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card team-card border-0 shadow-sm">
                    <img src="{{ asset('asset/frontend/img/avatar2.png') }}" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5>Edward Wiley</h5>
                        <span>HR Consultant</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card team-card border-0 shadow-sm">
                    <img src="{{ asset('asset/frontend/img/avatar3.png') }}" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5>Victoria Brown</h5>
                        <span>Training Specialist</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- OUR SKILLS & WHY PEOPLE CHOOSE US --}}
<section class="section section-light">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-md-6">
                <h4 class="mb-3">Our Skills</h4>
                <p class="section-text">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                </p>

                <div class="mt-3">
                    <div class="progress-label d-flex justify-content-between">
                        <span>Talent Acquisition</span><span>93%</span>
                    </div>
                    <div class="progress progress-slim">
                        <div class="progress-bar" style="width: 93%"></div>
                    </div>

                    <div class="progress-label d-flex justify-content-between">
                        <span>Compensation Consulting</span><span>70%</span>
                    </div>
                    <div class="progress progress-slim">
                        <div class="progress-bar" style="width: 70%"></div>
                    </div>

                    <div class="progress-label d-flex justify-content-between">
                        <span>Corporate Ethics Program</span><span>82%</span>
                    </div>
                    <div class="progress progress-slim">
                        <div class="progress-bar" style="width: 82%"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <h4 class="mb-3">Why People Choose Us</h4>
                <img src="{{ asset('asset/frontend/img/photo2.png') }}" class="img-fluid mb-3" alt="Why People Choose Us">
                <p class="section-text mb-0">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore
                    et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
                    aliquip ex ea commodo consequat.
                </p>
            </div>
        </div>
    </div>
</section>

@endsection
