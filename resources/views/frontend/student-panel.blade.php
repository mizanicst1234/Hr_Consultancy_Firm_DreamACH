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

        <div class="row justify-content-center mb-4">
            <div class="col-lg-10">
                <p class="section-text">
                    This panel is designed for HR students to register, log in, and manage their
                    profiles. They are listed below once created from the admin panel.
                </p>
                <p class="section-text">
                    Admin can manage student details (university, department, contact information, status)
                    from the backend. Active students will be displayed here dynamically.
                </p>
            </div>
        </div>

        {{-- Dynamic list of students --}}
        <div class="row g-4">
            @forelse($students as $student)
                <div class="col-md-4">
                    <div class="card card-shadow h-100 text-center">
                        {{-- Student Image --}}
                        <div class="mt-3">
                            <img src="{{ $student->image ? asset('storage/' . $student->image) : asset('asset/frontend/img/default-user.png') }}"
                                 alt="{{ $student->name }}"
                                 style="width:100px; height:100px; object-fit:cover; border-radius:50%; border:1px solid #ddd; padding:2px;">
                        </div>

                        <div class="card-body">
                            <h5 class="card-title mb-1">{{ $student->name }}</h5>
                            @if($student->university || $student->department)
                                <p class="mb-1">
                                    <strong>{{ $student->university }}</strong>
                                    @if($student->department)
                                        <br><small>{{ $student->department }}</small>
                                    @endif
                                </p>
                            @endif

                            @if($student->city || $student->country)
                                <p class="mb-1">
                                    <small>{{ $student->city }}{{ $student->city && $student->country ? ', ' : '' }}{{ $student->country }}</small>
                                </p>
                            @endif

                            @if($student->semester)
                                <p class="mb-1">
                                    <small>Semester: {{ $student->semester }}</small>
                                </p>
                            @endif

                            <span class="badge bg-success mt-2">Active Student</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center section-text">
                        No students are available yet. Please check again later.
                    </p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="row mt-4">
            <div class="col-12 d-flex justify-content-center">
                {{ $students->links() }}
            </div>
        </div>
    </div>
</section>
@endsection
