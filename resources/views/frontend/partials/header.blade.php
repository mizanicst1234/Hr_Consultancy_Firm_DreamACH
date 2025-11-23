<header class="top-gradient">
    <nav class="navbar navbar-expand-lg navbar-dark container py-2">
        {{-- Brand --}}
        <a class="navbar-brand d-flex align-items-center ms-1 ms-sm-0" href="{{ url('/') }}">
            <span class="logo-square"></span>
            DreamACH HR Consultancy
        </a>

        {{-- Mobile toggler --}}
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">

            {{-- Main menu --}}
            <ul class="navbar-nav me-3 align-items-lg-center">

                {{-- Home --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}"
                    href="{{ url('/') }}">
                        Home
                    </a>
                </li>

                {{-- PAGES dropdown --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle
                            {{ request()->is('about') || request()->is('training-services') || request()->is('resources') || request()->is('testimonials') || request()->is('events') ? 'active' : '' }}"
                    href="#" id="pagesDropdown" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                        Pages
                    </a>

                    <ul class="dropdown-menu mt-2 border-0 shadow-sm"
                        aria-labelledby="pagesDropdown">
                        <li>
                            <a class="dropdown-item" href="{{ url('/about') }}">
                                About Us
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ url('/training-services') }}">
                                Training
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ url('/resources') }}">
                                Resources
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ url('/testimonials') }}">
                                Testimonials
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ url('/events') }}">
                                Events
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Student Panel --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('student-panel') ? 'active' : '' }}"
                    href="{{ url('/student-panel') }}">
                        Student Panel
                    </a>
                </li>

                {{-- Services --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('services') ? 'active' : '' }}"
                    href="{{ url('/services') }}">
                        Services
                    </a>
                </li>

                {{-- About Us (standalone top link) --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('about') ? 'active' : '' }}"
                    href="{{ url('/about') }}">
                        About Us
                    </a>
                </li>

                {{-- Contact --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}"
                    href="{{ url('/contact') }}">
                        Contact
                    </a>
                </li>
            </ul>


            {{-- Right contact area (desktop) --}}
            <div class="d-none d-lg-flex align-items-center header-contact-block ps-3 ms-2 border-start border-light">
                
                <div class="d-flex align-items-center me-3">
                    <i class="bi bi-phone-vibrate me-2"></i>
                    <span class="top-contact fw-semibold mb-0">+880-1318-200636</span>
                </div>

                <div class="d-flex align-items-center me-3">
                    <i class="bi bi-envelope me-2"></i>
                    <span class="top-contact mb-0">info@example.com</span>
                </div>

                <div class="social-icons d-flex align-items-center">
                    {{-- <a href="#" class="ms-2" aria-label="Twitter"><i class="bi bi-twitter"></i></a> --}}
                    <a href="#" class="ms-2" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    {{-- <a href="#" class="ms-2" aria-label="Google Plus"><i class="bi bi-google"></i></a> --}}

                    {{-- Removed search icon, added profile icon --}}
                    <a href="{{ url('/login') }}" class="ms-2" aria-label="Profile"><i class="bi bi-person-circle"></i></a>
                </div>

            </div>

            {{-- Mobile contact block problem in here fix it design issue  --}}
            <div class="d-lg-none w-100 mt-3 pt-3 border-top border-light ms-4">
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-phone-vibrate me-2"></i>
                    <span class="top-contact fw-semibold mb-0">+880-1318-200636</span>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-envelope me-2"></i>
                    <span class="top-contact mb-0">info@example.com</span>
                </div>
                <div class="social-icons">
                    {{-- <a href="#" aria-label="Twitter"><i class="bi bi-twitter"></i></a> --}}
                    <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    {{-- <a href="#" aria-label="Google Plus"><i class="bi bi-google"></i></a> --}}

                    {{-- Removed search icon, added profile icon --}}
                    <a href="{{ url('/login') }}" aria-label="Profile"><i class="bi bi-person-circle"></i></a>
                </div>
            </div>

        </div>
    </nav>
</header>
