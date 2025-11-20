@extends('frontend.layouts.app')

@section('title','HR Advisor - Training Services')

@section('content')

<section class="internal-hero-strip">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="internal-hero-title">Training Services</div>
        <div class="breadcrumb-custom">
            Home / Training
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-title-sub">DreamACH Training Framework</div>
            <h2 class="section-title-main">
                Corporate & Public HR Training Programs
            </h2>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <h4 class="mb-3">Corporate Training Solutions</h4>
                <p class="section-text">
                    Customized programs designed for organizations based on their HR needs, policies,
                    and strategic goals. Topics may include performance management, leadership,
                    recruitment, and organizational development.
                </p>
                <ul>
                    <li>Needs-based training design</li>
                    <li>On-site and virtual delivery options</li>
                    <li>Post-training evaluation and reports</li>
                </ul>
            </div>

            <div class="col-lg-6">
                <h4 class="mb-3">Public Training Programs</h4>
                <p class="section-text">
                    Open registration programs for HR professionals and students who want to grow their
                    skills with industry-relevant training.
                </p>
                <ul>
                    <li>Regular public workshops and bootcamps</li>
                    <li>Certification focused sessions</li>
                    <li>Networking opportunities with HR peers</li>
                </ul>
            </div>
        </div>

        <div class="mt-5">
            <h4 class="mb-3">Upcoming Schedule (Static Placeholder)</h4>
            <p class="section-text">
                In later steps, this section will be dynamic, managed from the admin panel.
                Admin will create training programs, dates, and allow registrations.
            </p>
        </div>
    </div>
</section>
@endsection
