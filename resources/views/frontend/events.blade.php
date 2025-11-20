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
            This page will highlight upcoming webinars, paid training events, and past event highlights.
            In later steps we’ll build a dynamic event management module in the admin panel.
        </p>

        <ul>
            <li>List of upcoming events with date, time and type</li>
            <li>Registration links or buttons</li>
            <li>Past event gallery and summaries</li>
        </ul>
    </div>
</section>
@endsection
