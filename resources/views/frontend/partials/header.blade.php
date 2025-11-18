<header class="top-gradient">
    <nav class="navbar navbar-expand-lg navbar-dark container py-2">
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            <span class="logo-square"></span>
            HR ADVISOR
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
            <ul class="navbar-nav me-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('services') ? 'active' : '' }}" href="{{ url('/services') }}">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('team') ? 'active' : '' }}" href="{{ url('/team') }}">Our Team</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#blog') }}">Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#contacts') }}">Contacts</a>
                </li>
            </ul>

            <div class="d-none d-lg-flex align-items-center">
                <span class="top-contact me-3">+1 893 212 12</span>
                <div class="social-icons">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                    <a href="#"><i class="bi bi-search"></i></a>
                </div>
            </div>
        </div>
    </nav>
</header>
