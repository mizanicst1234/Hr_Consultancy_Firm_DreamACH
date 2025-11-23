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
            <h2 class="section-title-main">Success Stories &amp; Feedback</h2>
        </div>

        <p class="section-text mb-4">
            This page displays client feedback and success stories from consulting and training projects.
            All testimonials shown here are managed dynamically from the admin panel.
        </p>

        <div class="row g-4">
            @forelse($testimonials as $testimonial)
                <div class="col-md-6">
                    <div class="card card-shadow p-4 h-100">
                        <p class="mb-3">
                            “{{ $testimonial->message }}”
                        </p>

                        <strong>- {{ $testimonial->name }}</strong><br>
                        @if($testimonial->position || $testimonial->company)
                            <small>
                                {{ $testimonial->position }}
                                @if($testimonial->position && $testimonial->company)
                                    , 
                                @endif
                                {{ $testimonial->company }}
                            </small>
                        @endif

                        @if($testimonial->rating)
                            <div class="mt-2">
                                <small>Rating:</small>
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $testimonial->rating)
                                        ★
                                    @else
                                        ☆
                                    @endif
                                @endfor
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="section-text text-center">
                        No testimonials are available yet. Please check back later.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
