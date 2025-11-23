@extends('frontend.layouts.app')

@section('title','HR Advisor - Events')

@section('content')

<section class="internal-hero-strip">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="internal-hero-title">Events</div>
        <div class="breadcrumb-custom">
            Home / Events
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div class="text-center mb-4">
            <div class="section-title-sub">Engage with DreamACH</div>
            <h2 class="section-title-main">Webinars, Trainings & Community Events</h2>
        </div>

        <p class="section-text mb-4">
            This page highlights upcoming webinars, paid training events, and past event highlights.
            All data is dynamically managed from the admin panel.
        </p>

        <div class="row g-5">
            {{-- Upcoming events --}}
            <div class="col-lg-6">
                <h4 class="mb-3">Upcoming Events</h4>

                @forelse($upcomingEvents as $event)
                    <div class="card card-shadow mb-3">
                        <div class="card-body">
                            <h5 class="card-title mb-1">{{ $event->title }}</h5>

                            @if($event->short_description)
                                <p class="mb-2">{{ $event->short_description }}</p>
                            @endif

                            <p class="mb-1">
                                <small>
                                    @if($event->event_datetime)
                                        <strong>Date &amp; Time:</strong>
                                        {{ $event->event_datetime->format('d M Y, h:i A') }}
                                    @else
                                        <strong>Date &amp; Time:</strong> To be announced
                                    @endif
                                </small>
                            </p>

                            @if($event->location)
                                <p class="mb-1">
                                    <small><strong>Location:</strong> {{ $event->location }}</small>
                                </p>
                            @endif

                            @if($event->is_paid && !is_null($event->fee))
                                <p class="mb-1">
                                    <small><strong>Fee:</strong> {{ number_format($event->fee, 2) }}</small>
                                </p>
                            @endif

                            @if($event->registration_link)
                                <a href="{{ $event->registration_link }}" target="_blank"
                                   class="btn btn-sm btn-primary mt-2">
                                    Register Now
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="section-text">
                        No upcoming events at the moment. Please check back later.
                    </p>
                @endforelse
            </div>

            {{-- Past events --}}
            <div class="col-lg-6">
                <h4 class="mb-3">Past Events & Highlights</h4>

                @forelse($pastEvents as $event)
                    <div class="card card-shadow mb-3">
                        <div class="card-body">
                            <h5 class="card-title mb-1">{{ $event->title }}</h5>

                            @if($event->short_description)
                                <p class="mb-2">{{ $event->short_description }}</p>
                            @endif

                            <p class="mb-1">
                                <small>
                                    @if($event->event_datetime)
                                        <strong>Date &amp; Time:</strong>
                                        {{ $event->event_datetime->format('d M Y, h:i A') }}
                                    @endif
                                </small>
                            </p>

                            @if($event->location)
                                <p class="mb-1">
                                    <small><strong>Location:</strong> {{ $event->location }}</small>
                                </p>
                            @endif

                            <span class="badge
                                @if($event->status === 'completed') bg-success
                                @elseif($event->status === 'cancelled') bg-danger
                                @else bg-secondary @endif">
                                {{ ucfirst($event->status) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="section-text">
                        No past events to show yet.
                    </p>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
