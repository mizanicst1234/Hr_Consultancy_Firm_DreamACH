@extends('frontend.layouts.app')

@section('title','HR Advisor - Resources')

@section('content')

<section class="internal-hero-strip">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="internal-hero-title">Resources</div>
        <div class="breadcrumb-custom">
            Home / Resources
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div class="text-center mb-4">
            <div class="section-title-sub">Knowledge Hub</div>
            <h2 class="section-title-main">Articles, Tools & Templates</h2>
        </div>

        <p class="section-text mb-4">
            This page will host HR-related articles, case studies, frameworks, and downloadable tools
            such as checklists and templates. It will help establish DreamACH as a thought leader
            in the HR space.
        </p>

        <ul>
            <li>HR trends and best-practice articles</li>
            <li>Case studies from real consultancy engagements</li>
            <li>Downloadable forms, templates, and guides</li>
            <li>Newsletter signup (to be implemented later)</li>
        </ul>
    </div>
</section>
@endsection
