@extends('frontend.layouts.app')

@section('title','HR Advisor - About Us')

@section('content')

{{-- INTERNAL HERO STRIP --}}
<section class="internal-hero-strip">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="internal-hero-title">About DreamACH</div>
        <div class="breadcrumb-custom">
            Home / About Us
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-title-sub">Who We Are</div>
            <h2 class="section-title-main">HR Consultancy & Training Partner</h2>
        </div>

        <div class="row justify-content-center mb-4">
            <div class="col-lg-10">
                <p class="section-text">
                    DreamACH is a human resource consultancy focused on developing people and organizations
                    through strategic HR solutions, training, and student engagement.
                </p>
                <p class="section-text">
                    The platform connects HR professionals, organizations, and HR students, enabling them to
                    access services, manage profiles, and participate in training and events.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <h4 class="mb-3">Our Mission</h4>
                <p class="section-text">
                    To empower HR professionals and students with practical skills, tools, and knowledge
                    so they can create better workplaces and stronger organizations.
                </p>
            </div>
            <div class="col-md-6">
                <h4 class="mb-3">Our Vision</h4>
                <p class="section-text">
                    To be a leading HR consultancy and training partner, recognized for innovation,
                    professionalism, and impact in the HR community.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
