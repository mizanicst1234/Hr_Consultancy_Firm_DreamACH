@extends('frontend.layouts.app')

@section('title','HR Advisor - Testimonials')

@section('content')

<section class="internal-hero-strip">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="internal-hero-title">Client Testimonials</div>
        <div class="breadcrumb-custom">
            Home / Testimonials
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-title-sub">What Our Clients Say</div>
            <h2 class="section-title-main">Success Stories & Feedback</h2>
        </div>

        <p class="section-text mb-4">
            This page will display client feedback and success stories from consulting and training projects.
            In future steps we will make this dynamic, so the admin can add and manage testimonials.
        </p>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card card-shadow p-4">
                    <p class="mb-3">
                        “Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer posuere erat a ante.”
                    </p>
                    <strong>- Sample Client 1</strong><br>
                    <small>HR Director, Sample Company</small>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-shadow p-4">
                    <p class="mb-3">
                        “Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.”
                    </p>
                    <strong>- Sample Client 2</strong><br>
                    <small>CEO, Another Company</small>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
