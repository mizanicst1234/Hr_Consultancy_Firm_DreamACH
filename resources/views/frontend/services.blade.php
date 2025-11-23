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

{{-- ONLINE COURSES / TRAINING SECTION --}}
<section class="section section-light">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-title-sub">DreamACH Training Framework</div>
            <h2 class="section-title-main">
                Corporate & Public HR Training Programs
            </h2>
        </div>

        {{-- Dynamic upcoming schedule --}}
        <div class="mt-3">
            <h4 class="mb-3">Upcoming Training Schedule</h4>
            <p class="section-text mb-4">
                The following programs are dynamically managed from the admin panel. Admin can create,
                edit and publish trainings, which will appear here when status is set to "published".
            </p>

            <div class="row">
                {{-- Corporate trainings --}}
                <div class="col-lg-6 mb-4">
                    <h5 class="mb-3">Corporate Trainings</h5>

                    @forelse($corporateTrainings as $training)
                        <div class="card card-shadow mb-3">
                            <div class="card-body">
                                <h6 class="card-title mb-1">{{ $training->title }}</h6>

                                @if($training->short_description)
                                    <p class="mb-2">{{ $training->short_description }}</p>
                                @endif

                                <p class="mb-1">
                                    <small>
                                        @if($training->start_date)
                                            <strong>Start:</strong>
                                            {{ $training->start_date->format('d M Y') }}
                                        @endif

                                        @if($training->end_date)
                                            &nbsp; | &nbsp; <strong>End:</strong>
                                            {{ $training->end_date->format('d M Y') }}
                                        @endif
                                    </small>
                                </p>

                                @if($training->location)
                                    <p class="mb-1">
                                        <small><strong>Location:</strong> {{ $training->location }}</small>
                                    </p>
                                @endif

                                @if(!is_null($training->fee))
                                    <p class="mb-1">
                                        <small><strong>Fee:</strong> {{ number_format($training->fee, 2) }}</small>
                                    </p>
                                @endif

                                <span class="badge {{ $training->is_online ? 'bg-info' : 'bg-secondary' }}">
                                    {{ $training->is_online ? 'Online' : 'In Person' }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="section-text">
                            No corporate trainings are currently published.
                        </p>
                    @endforelse
                </div>

                {{-- Public trainings --}}
                <div class="col-lg-6 mb-4">
                    <h5 class="mb-3">Public Trainings</h5>

                    @forelse($publicTrainings as $training)
                        <div class="card card-shadow mb-3">
                            <div class="card-body">
                                <h6 class="card-title mb-1">{{ $training->title }}</h6>

                                @if($training->short_description)
                                    <p class="mb-2">{{ $training->short_description }}</p>
                                @endif

                                <p class="mb-1">
                                    <small>
                                        @if($training->start_date)
                                            <strong>Start:</strong>
                                            {{ $training->start_date->format('d M Y') }}
                                        @endif

                                        @if($training->end_date)
                                            &nbsp; | &nbsp; <strong>End:</strong>
                                            {{ $training->end_date->format('d M Y') }}
                                        @endif
                                    </small>
                                </p>

                                @if($training->location)
                                    <p class="mb-1">
                                        <small><strong>Location:</strong> {{ $training->location }}</small>
                                    </p>
                                @endif

                                @if(!is_null($training->fee))
                                    <p class="mb-1">
                                        <small><strong>Fee:</strong> {{ number_format($training->fee, 2) }}</small>
                                    </p>
                                @endif

                                <span class="badge {{ $training->is_online ? 'bg-info' : 'bg-secondary' }}">
                                    {{ $training->is_online ? 'Online' : 'In Person' }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="section-text">
                            No public trainings are currently published.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
