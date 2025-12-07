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
                            @if($training->image)
                                <img src="{{ asset('storage/' . $training->image) }}" 
                                     class="card-img-top" 
                                     alt="{{ $training->title }}"
                                     style="height: 200px; object-fit: cover; width: 100%;">
                            @endif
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
                            @if($training->image)
                                <img src="{{ asset('storage/' . $training->image) }}" 
                                     class="card-img-top" 
                                     alt="{{ $training->title }}"
                                     style="height: 200px; object-fit: cover; width: 100%;">
                            @endif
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


