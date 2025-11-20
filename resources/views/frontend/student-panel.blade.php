@extends('frontend.layouts.app')

@section('title','HR Advisor - Student Panel')

@section('content')

<section class="internal-hero-strip">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="internal-hero-title">HR Student Panel</div>
        <div class="breadcrumb-custom">
            Home / Student Panel
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div class="text-center mb-4">
            <div class="section-title-sub">For HR Students</div>
            <h2 class="section-title-main">Student Profile & Engagement</h2>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <p class="section-text">
                    This panel is designed for HR students to register, log in, and manage their
                    profiles. They will be able to update personal information, view assigned sessions,
                    and stay informed about upcoming trainings and events.
                </p>
                <p class="section-text">
                    In later steps, we will connect this page to a full authentication and
                    student profile system with database tables for students and their details.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
