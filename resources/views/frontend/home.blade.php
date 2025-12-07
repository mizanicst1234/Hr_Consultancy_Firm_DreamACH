@extends('frontend.layouts.app')

@section('title','HR Advisor - Home')

@section('content')

{{-- HERO SLIDER --}}
<section class="hero-wrapper bg-light">
    <div class="container">
        <div id="homeHero" class="carousel slide hero-carousel"
             data-bs-ride="carousel"
             data-bs-interval="6000">
            {{-- Indicators --}}
            <div class="carousel-indicators hero-indicators">
                <button type="button" data-bs-target="#homeHero" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#homeHero" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#homeHero" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>


            <div class="carousel-inner">

                {{-- SLIDE 1 --}}
                <div class="carousel-item active">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-6 order-2 order-lg-1 d-flex">
                            <div class="hero-slide">
                                <span class="hero-badge">Expert Knowledge</span>
                                <h1 class="hero-title-main mt-3">
                                    Transform Your Workplace, <span class="hero-title-highlight">Not Just HR</span>
                                </h1>
                                <p class="mt-3 mb-0 section-text hero-text">
                                    HR Advisor combines strategic HR consulting with modern technology to build
                                    engaging, productive and profitable organizations.
                                </p>

                                <div class="hero-cta-group mt-4">
                                    <a href="#contact" class="btn btn-primary hero-btn">
                                        Book a Consultation
                                    </a>
                                    <a href="#services" class="btn btn-outline-primary hero-btn hero-btn-outline">
                                        Explore Services
                                    </a>
                                </div>

                                <div class="hero-meta mt-3">
                                    <span><i class="bi bi-shield-check me-1"></i>Trusted by 500+ Companies</span>
                                    <span class="dot-separator d-none d-md-inline">•</span>
                                    <span><i class="bi bi-clock-history me-1"></i>15+ Years Experience</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 order-1 order-lg-2">
                            <div class="hero-image-wrapper">
                                <img src="{{ asset('asset/frontend/img/hero-1.jpg') }}" alt="HR Hero" class="hero-image-main">
                                <div class="hero-floating-card d-none d-sm-flex">
                                    <div>
                                        <div class="hero-floating-number">536+</div>
                                        <div class="hero-floating-text">Companies Supported</div>
                                    </div>
                                    <div class="hero-floating-divider"></div>
                                    <div>
                                        <div class="hero-floating-number">663</div>
                                        <div class="hero-floating-text">Training Courses</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SLIDE 2 --}}
                <div class="carousel-item">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-6 order-2 order-lg-1 d-flex">
                            <div class="hero-slide">
                                <span class="hero-badge">People &amp; Culture</span>
                                <h1 class="hero-title-main mt-3">
                                    Build High-Performing <span class="hero-title-highlight">Teams</span>
                                </h1>
                                <p class="mt-3 mb-0 section-text hero-text">
                                    From recruitment to retention, we design HR programs that attract top
                                    talent and keep your people motivated.
                                </p>

                                <div class="hero-cta-group mt-4">
                                    <a href="#services" class="btn btn-primary hero-btn">
                                        Our Services
                                    </a>
                                    <a href="#benefits" class="btn btn-outline-primary hero-btn hero-btn-outline">
                                        View Company Benefits
                                    </a>
                                </div>

                                <div class="hero-meta mt-3">
                                    <span><i class="bi bi-people me-1"></i>Culture-First Approach</span>
                                    <span class="dot-separator d-none d-md-inline">•</span>
                                    <span><i class="bi bi-bar-chart-line me-1"></i>Data-Driven Insights</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 order-1 order-lg-2">
                            <div class="hero-image-wrapper">
                                <img src="{{ asset('asset/frontend/img/photo3.jpg') }}" alt="Team Work" class="hero-image-main">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SLIDE 3 --}}
                <div class="carousel-item">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-6 order-2 order-lg-1 d-flex">
                            <div class="hero-slide">
                                <span class="hero-badge">Learning &amp; Development</span>
                                <h1 class="hero-title-main mt-3">
                                    Upskill Your <span class="hero-title-highlight">Leaders &amp; Managers</span>
                                </h1>
                                <p class="mt-3 mb-0 section-text hero-text">
                                    Practical workshops and online courses that turn managers into effective
                                    leaders and coaches.
                                </p>

                                <div class="hero-cta-group mt-4">
                                    <a href="#courses" class="btn btn-primary hero-btn">
                                        View Courses
                                    </a>
                                    <a href="#quote" class="btn btn-outline-primary hero-btn hero-btn-outline">
                                        Why HR Advisor?
                                    </a>
                                </div>

                                <div class="hero-meta mt-3">
                                    <span><i class="bi bi-mortarboard me-1"></i>Certified Trainers</span>
                                    <span class="dot-separator d-none d-md-inline">•</span>
                                    <span><i class="bi bi-laptop me-1"></i>Online &amp; On-site</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 order-1 order-lg-2">
                            <div class="hero-image-wrapper">
                                <img src="{{ asset('asset/frontend/img/photo4.jpg') }}" alt="Training Session" class="hero-image-main">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Prev / Next controls --}}
            <button class="carousel-control-prev hero-control" type="button" data-bs-target="#homeHero" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next hero-control" type="button" data-bs-target="#homeHero" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>



{{-- HOW WE ARE DIFFERENT --}}
<section class="section section-light">
    <div class="container">
        <div class="row align-items-start mb-5">
            <div class="col-lg-12">
                <div class="section-title-sub">How We Are Different</div>
                <h2 class="section-title-main">
                    Helping to create engaging, productive and profitable organizations
                </h2>
            </div>
        </div>

        <!-- IMAGE + TEXT IN SAME ROW -->
        <div class="row align-items-center g-4">
            <!-- IMAGE -->
            <div class="col-lg-7 position-relative">
                <img src="{{ asset('asset/frontend/img/photo3.jpg') }}" alt="HR Discussion" class="img-fluid shadow-sm">

                {{-- teal floating box - DESKTOP (lg and up) --}}
                <div class="position-absolute bg-info text-white p-4 shadow-sm d-none d-lg-block"
                    style="max-width:330px; left:0; bottom:10%; transform:translateX(-15%);">
                    <p class="mb-0" style="font-size:14px; line-height:1.7;">
                        With our specialists and experts at your disposal, you will face complex HR issues
                        with confidence and clarity.
                    </p>
                </div>

                {{-- teal box - MOBILE --}}
                <div class="bg-info text-white p-3 shadow-sm d-block d-lg-none mt-3 ms-3" style="max-width:330px;">
                    <p class="mb-0" style="font-size:14px; line-height:1.7;">
                        With our specialists and experts at your disposal, you will face complex HR issues
                        with confidence and clarity.
                    </p>
                </div>
            </div>

            <!-- TEXT BESIDE IMAGE (RIGHT SIDE) -->
            <div class="col-lg-5">
                <p class="section-text mb-0">
                    HR Advisor is a recruitment and HR consulting company that provides a comprehensive
                    service. We address the real requirements in the organization and design job
                    descriptions, role expectations and performance standards that are clear and measurable.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- COMPANIES BENEFITS --}}
<section class="section section-soft">
    <div class="container">
        <div class="row g-0 shadow-sm">
            <div class="col-lg-7 p-5 bg-white">
                <div class="section-title-sub">HR Consulting Services</div>
                <h3 class="section-title-main">Companies Benefits</h3>
                <p class="section-text mb-4">
                    We work with small, mid-size and large organizations to create HR strategies that support
                    growth and profitability. Whether you want to streamline HR processes, improve employee
                    engagement or reduce turnover, we provide the tools and expertise to get there.
                </p>
                <button class="btn btn-primary hero-btn">More Info</button>
            </div>
            <div class="col-lg-5 p-5 bg-light">
                <div class="row gy-4">
                    <div class="col-6 text-center">
                        <div class="mb-2">
                            <i class="bi bi-bullseye" style="font-size:26px;"></i>
                        </div>
                        <div class="fw-bold" style="font-size:26px;">536</div>
                        <div style="font-size:13px;">Companies Helped</div>
                    </div>
                    <div class="col-6 text-center">
                        <div class="mb-2">
                            <i class="bi bi-briefcase" style="font-size:26px;"></i>
                        </div>
                        <div class="fw-bold" style="font-size:26px;">103</div>
                        <div style="font-size:13px;">Corporate Programs</div>
                    </div>
                    <div class="col-6 text-center">
                        <div class="mb-2">
                            <i class="bi bi-mortarboard" style="font-size:26px;"></i>
                        </div>
                        <div class="fw-bold" style="font-size:26px;">663</div>
                        <div style="font-size:13px;">Training Courses</div>
                    </div>
                    <div class="col-6 text-center">
                        <div class="mb-2">
                            <i class="bi bi-people" style="font-size:26px;"></i>
                        </div>
                        <div class="fw-bold" style="font-size:26px;">245</div>
                        <div style="font-size:13px;">Strategic Partners</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- QUOTE BAND (OVERLAY) --}}
<section class="section-gradient">
    <div class="container quote-overlay">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <p>“ Focus on Your Mission While We Focus on Our HR ”</p>
                <span>Team HR Advisor</span>
            </div>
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
                    We offer comprehensive employment services such as payroll and benefits administration,
                    HR management and assistance with employer compliance. With HR Advisor as your strategic
                    HR partner, you can focus on developing your products, services and employees.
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
                    <p>Identify and attract the right talent for your organization.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="service-card highlight h-100">
                    <div class="service-icon">
                        <i class="bi bi-bar-chart-line"></i>
                    </div>
                    <h5>Leadership Training</h5>
                    <p>Develop leadership competencies to drive your business forward.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="service-card h-100">
                    <div class="service-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <h5>Compensation Consulting</h5>
                    <p>Design fair, transparent and competitive reward systems.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="service-card h-100">
                    <div class="service-icon">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <h5>Corporate Ethics Program</h5>
                    <p>Promote compliance, ethics and a robust corporate culture.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- TESTIMONIAL + IMAGE --}}
<section class="section section-soft">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="p-4 bg-white shadow-sm">
                    <div class="section-title-sub">Client Feedback</div>
                    <p class="section-text mb-3">
                        “HR Advisor responded quickly to questions and were a pleasure to work with.
                        Their team helped us redesign our HR processes and train our managers. We saw
                        an immediate improvement in employee engagement.”
                    </p>
                    <p class="mb-0" style="font-size:13px;">
                        <strong>Janice K. Williams</strong><br>
                        Manager, Work Lab
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('asset/frontend/img/avatar2.png') }}" alt="Client Meeting" class="img-fluid">
            </div>
        </div>
    </div>
</section>

{{-- ONLINE COURSES --}}
<section class="section section-light">
    <div class="container">
        <div class="section-title-sub">Online Courses</div>
        <h3 class="section-title-main mb-4">Grow Your HR &amp; Leadership Skills</h3>

        <div class="row g-4">

            {{-- Loop Corporate Trainings --}}
            @forelse($corporateTrainings as $training)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm course-card h-100">
                        
                        {{-- Image --}}
                        @if($training->image)
                            <img src="{{ asset('storage/' . $training->image) }}" 
                                 class="card-img-top" alt="{{ $training->title }}">
                        @else
                            <img src="{{ asset('asset/frontend/img/default-course.jpg') }}" 
                                 class="card-img-top" alt="Course">
                        @endif

                        <div class="card-body d-flex flex-column">
                            
                            {{-- Title --}}
                            <h5>{{ $training->title }}</h5>

                            {{-- Duration --}}
                            <div class="course-meta mb-2">
                                {{ $training->duration ?? 'Training Program' }}
                            </div>

                            {{-- Description --}}
                            @if($training->short_description)
                                <p class="section-text mb-3">
                                    {{ $training->short_description }}
                                </p>
                            @endif

                            <div class="mt-auto d-flex justify-content-between align-items-center">

                                {{-- Fee --}}
                                <span class="course-price">
                                    @if(!is_null($training->fee))
                                        ${{ number_format($training->fee, 2) }}
                                    @else
                                        Free!
                                    @endif
                                </span>

                                {{-- More info button --}}
                                <a href="{{ route('training.details', $training->id) }}" 
                                   class="btn btn-small-outline">
                                    More Info
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="section-text">No corporate trainings available at the moment.</p>
            @endforelse


            {{-- Loop Public Trainings --}}
            @forelse($publicTrainings as $training)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm course-card h-100">

                        {{-- Image --}}
                        @if($training->image)
                            <img src="{{ asset('storage/' . $training->image) }}" 
                                 class="card-img-top" alt="{{ $training->title }}">
                        @else
                            <img src="{{ asset('asset/frontend/img/default-course.jpg') }}" 
                                 class="card-img-top" alt="Course">
                        @endif

                        <div class="card-body d-flex flex-column">

                            {{-- Title --}}
                            <h5>{{ $training->title }}</h5>

                            {{-- Duration --}}
                            <div class="course-meta mb-2">
                                {{ $training->duration ?? 'Training Program' }}
                            </div>

                            {{-- Description --}}
                            @if($training->short_description)
                                <p class="section-text mb-3">
                                    {{ $training->short_description }}
                                </p>
                            @endif

                            <div class="mt-auto d-flex justify-content-between align-items-center">

                                {{-- Fee --}}
                                <span class="course-price">
                                    @if(!is_null($training->fee))
                                        ${{ number_format($training->fee, 2) }}
                                    @else
                                        Free!
                                    @endif
                                </span>

                                {{-- More info button --}}
                                <a href="{{ route('training.details', $training->id) }}" 
                                   class="btn btn-small-outline">
                                    More Info
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            @empty
                <p class="section-text">No public trainings available at the moment.</p>
            @endforelse

        </div>

        {{-- Bottom button --}}
        <div class="text-center mt-5">
            <a href="{{ route('trainings.all') }}" class="btn btn-primary hero-btn">More Info</a>
        </div>
    </div>
</section>

@endsection
