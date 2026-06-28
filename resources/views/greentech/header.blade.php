<style>
    :root {
    --green: #8cc63f;
    --deep: #0f172a;
    --soft-white: #f8fafc;
    --glass: rgba(255, 255, 255, 0.9);
    --deepskyblue: deepskyblue;
}
    /* --- 1. THE ARCHITECTURAL HEADER --- */
.header-wrapper {
    position: fixed;
    top: 25px;
    left: 50%;
    transform: translateX(-50%);
    width: 95%;
    z-index: 10000;
}

.glass-capsule {
    background: var(--glass);
    backdrop-filter: blur(15px);
    border-radius: 100px;
    padding: 10px 30px;
    border: 1px solid rgba(118, 186, 27, 0.2);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
}

.header-wrapper .main-logo img {
    max-width: 260px;
}

/* --- Layered Logo Placement --- */
.brand-container {
    padding-left: 15px;
}

/* --- Stylish Menu --- */
.nav-menu {
    gap: 22px;
    list-style: none;
    margin: 0;
    padding: 0;
}

.menu-link {
    color: var(--deep);
    font-size: 0.8rem;
    letter-spacing: 0.5px;
    padding-bottom: 5px;
    transition: 0.3s;
}

.menu-link:hover {
    color: var(--green);
}

.menu-link::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: 0;
    left: 0;
    background: var(--green);
    transition: width 0.3s ease;
}

.menu-link:hover::after,
.menu-link.active::after {
    width: 100%;
}

/* --- Dropdown Aesthetics --- */
.dropdown-box {
    position: absolute;
    top: 150%;
    left: 50%;
    transform: translateX(-50%) translateY(10px);
    min-width: 240px;
    border-radius: 20px;
    padding: 15px 10px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
    opacity: 0;
    visibility: hidden;
    transition: 0.4s;
}

.nav-dropdown:hover .dropdown-box {
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) translateY(0);
}

.drop-item {
    display: block;
    padding: 10px 15px;
    color: var(--dark);
    font-weight: 600;
    font-size: 0.85rem;
    border-radius: 10px;
    transition: 0.2s;
}

.drop-item:hover {
    background: rgba(118, 186, 27, 0.1);
    color: var(--green);
}

.mega-menu-box {
    position: absolute;
    top: 35px;
    left: 0;
    z-index: 1000;
    visibility: hidden;
    opacity: 0;
    transform: translateY(15px);
    transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    border-top: 4px solid var(--green);
    /* Your green color */
}

/* Show on Hover */
.nav-dropdown:hover .mega-menu-box {
    visibility: visible;
    opacity: 1;
    transform: translateY(0);
}

/* Individual Item Styling */
.mega-item {
    display: flex;
    align-items: center;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    color: #333;
    font-size: 0.9rem;
    font-weight: 500;
    transition: 0.2s;
}

.mega-item i {
    width: 25px;
    font-size: 1.1rem;
    margin-right: 12px;
}

.mega-item:hover {
    background-color: rgba(118, 186, 27, 0.08);
    /* Light green tint */
    color: var(--deep);
    /* Your navy color */
    padding-left: 20px;
    /* Subtle slide effect */
}

.mobile-toggle {
    border: none;
    background-color: transparent;
    font-size: 22px;
    color: var(--deep);
}
/* --- 3. THE CINEMATIC BANNER --- */
.stqc-trust-anchor {
    bottom: 30px;
    left: 30px;
    z-index: 10001;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
    /* border: 1px solid #e2e8f0; */
    width: 85px;
    height: 85px;
    overflow: hidden;
    animation: floatVertical 4s ease-in-out infinite;
    transition: border-color 0.5s;
    border: 2px solid transparent;
}

.stqc-trust-anchor img {
    object-fit: contain;
    z-index: 2;
}

/* --- The "Shine" Animation --- */
.shine-effect {
    position: absolute;
    top: 0;
    left: -150%;
    width: 50%;
    height: 100%;
    background: linear-gradient(to right,
            rgba(255, 255, 255, 0) 0%,
            rgba(255, 255, 255, 0.8) 50%,
            rgba(255, 255, 255, 0) 100%);
    transform: skewX(-25deg);
    z-index: 3;
    animation: shineSweep 3s infinite;
}

/* Smooth up and down levitation */
@keyframes floatVertical {

    0%,
    100% {
        transform: translateY(0);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
    }

    50% {
        transform: translateY(-12px);
        box-shadow: 0 20px 40px rgba(118, 186, 27, 0.2);
        /* Glow matches brand green */
    }
}

@keyframes shineSweep {
    0% {
        left: -150%;
    }

    100% {
        left: 150%;
    }
}

/* Triggered by the same float cycle */
@keyframes borderPulse {

    0%,
    100% {
        border-color: #e2e8f0;
    }

    50% {
        border-color: var(--green);
    }
}

/* --- 2. THE CINEMATIC BANNER --- */
.hero-viewport {
    height: 90vh;
    overflow: hidden;
    z-index: 1;
    border-radius: 0 0 60px 60px;
}

.hero-video-bg {
    object-fit: cover;
    background-image: url("../../../assets/img/banner1.png");
    background-size: cover;
    background-position: 0% 50%;
}

.play-blob {
    position: absolute;
    top: 55%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 140px;
    height: 140px;
    background: rgba(118, 186, 27, 0.2);
    border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: 0.5s;
    border: 1px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(8px);
    animation: blobAnimate 8s linear infinite;
}

@keyframes blobAnimate {

    0%,
    100% {
        border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
    }

    33% {
        border-radius: 70% 30% 50% 50% / 30% 30% 70% 70%;
    }

    66% {
        border-radius: 30% 70% 70% 30% / 50% 40% 30% 60%;
    }
}

.play-blob:hover {
    transform: translate(-50%, -50%) scale(1.15);
    background: var(--green);
}

.custom-video-dialog {
    max-width: 50% !important;
    margin-top: 80px !important;
}

.video-bottom-shield {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 50px;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
    z-index: 5;
    pointer-events: none;
    border-radius: 0 0 24px 24px;
}

.custom-top-modal {
    margin-top: 140px !important;
}

.modal.fade .custom-top-modal {
    transform: translateY(-50px);
    opacity: 0;
}

.modal.show .custom-top-modal {
    transform: translateY(0);
    opacity: 1;
}

.video-modal-content {
    background: transparent !important;
    border: none !important;
    position: relative;
}

.video-wrapper {
    position: relative;
    border-radius: 30px;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.8);
    border: 1px solid rgba(255, 255, 255, 0.1);
    background: #000 url('https://images.unsplash.com/photo-1545147418-4034430e0487?q=80&w=1920') center/cover no-repeat;
}

#mainVideo {
    width: 100%;
    display: block;
    outline: none;
    border-radius: 30px;
}

.video-close-btn {
    position: absolute;
    top: -25px;
    right: -25px;
    width: 55px;
    height: 55px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
    z-index: 100;
    transition: 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.video-close-btn:hover {
    background: var(--green);
    transform: rotate(90deg);
}

.modal.fade .video-modal-content {
    transform: scale(0.9);
    transition: transform 0.3s ease-out;
}

.modal.show .video-modal-content {
    transform: scale(1);
}
.offcanvas-end {
    width: 320px;
    border-radius: 30px 0 0 30px;
    z-index: 10002;
}

.offcanvas-body {
    padding: 0.5rem !important;
}

.offcanvas-body .nav-link {
    padding: 5px 10px !important;
    color: var(--deep);
    transition: all 0.3s ease;
    font-size: 0.8rem;
    font-weight: 500;
}

.nav-link:hover,
.nav-link:focus {
    color: var(--green) !important;
}

.dropdown-toggle-custom i {
    transition: transform 0.35s ease;
    font-size: 0.8rem;
}

.dropdown-toggle-custom:not(.collapsed) i {
    transform: rotate(180deg);
}

.collapse {
    transition: height 0.35s ease;
}

.nav-item:has(.show) {
    background-color: #f8f9fa;
    border-radius: 8px;
    /* padding-left: 5px;
    padding-right: 5px; */
}
</style>

<div class="header-wrapper">
    <nav class="glass-capsule d-flex align-items-center justify-content-between">
        <div class="brand-container position-relative d-flex align-items-center ">
            <a href="/" class="main-logo">
                <img class="img-fluid" src="{{ asset('assets/img/header-logo.png') }}" alt="GreenTech ITS">
            </a>
        </div>
        <div class="d-none d-xl-block">
            <ul class="nav-menu d-flex">
                <li><a href="/"
                        class="menu-link text-decoration-none fw-bold position-relative text-uppercase {{ Request::is('/') ? 'active' : '' }}">Home</a>
                </li>
                <li><a href="{{ URL('about-us') }}"
                        class="menu-link text-decoration-none fw-bold position-relative text-uppercase {{ Request::is('about-us') ? 'active' : '' }}">About
                        Us</a>
                </li>
                <li class="nav-dropdown position-relative">
                    <a href="#"
                        class="menu-link text-decoration-none fw-bold position-relative text-uppercase {{ Request::is(
                            'sustainable-civil-infrastructure',
                            'highway-maintenanace',
                            'annual-maintenanace',
                            'supervision-and-installation',
                            'traffic-data-collection',
                        )
                            ? 'active'
                            : '' }}">Services
                        <i class="fa fa-chevron-down ms-1"></i></a>
                    <div class="dropdown-box bg-white">
                        <a href="{{ URL('sustainable-civil-infrastructure') }}" class="drop-item "><i
                                class="fa fa-building-ngo me-2"></i> Sustainable Civil
                            Infrastructure</a>
                        <a href="{{ URL('highway-maintenanace') }}" class="drop-item "><i
                                class="fa fa-road me-2"></i> Operations &
                            Highway Maintenance</a>
                        <a href="{{ URL('annual-maintenanace') }}" class="drop-item "><i
                                class="fa fa-tools me-2"></i> Annual
                            Maintenance</a>
                        <a href="{{ URL('supervision-and-installation') }}" class="drop-item "><i
                                class="fa fa-compass-drafting me-2"></i> Supervision &
                            Installation</a>
                        <a href="{{ URL('traffic-data-collection') }}" class="drop-item "><i
                                class="fa fa-microchip me-2"></i> Traffic Data
                            Collection</a>
                    </div>
                </li>
                <li class="nav-dropdown position-relative">
                    <a href="#" class="menu-link text-decoration-none fw-bold text-uppercase">
                        Products <i class="fa fa-chevron-down ms-1"></i>
                    </a>

                    <div class="mega-menu-box bg-white shadow-lg rounded-4 p-4">
                        <div class="row g-4" style="width: 630px;">
                            <div class="col-md-6">
                                <div class="d-flex flex-column gap-1">
                                    <a href="{{ URL('ai-powered-multi-lane-free-flow') }}" class="mega-item"><i
                                            class="fa fa-car me-2"></i> AI-Powered Multi-Lane
                                        Free Flow System (MLFF)
                                    </a>
                                    <a href="{{ URL('smart-electronic-toll-management') }}" class="mega-item"><i
                                            class="fa fa-shield-halved me-2"></i>Smart Electronic
                                        Toll Management System (TMS)
                                    </a>
                                    <a href="{{ URL('advanced-traffic-management-system') }}" class="mega-item"><i
                                            class="fa fa-microchip me-2"></i> Advanced Traffic
                                        Management System (GSM / Wireless-RF / OFC Based)
                                    </a>
                                    <a href="{{ URL('smart-parking-management-system') }}" class="mega-item"><i
                                            class="fa fa-car me-2"></i> Smart Parking
                                        Management System
                                    </a>
                                    <a href="{{ URL('intelligent-traffic-management-system') }}"
                                        class="mega-item"><i class="fa fa-shield-halved me-2"></i> Intelligent
                                        Traffic Management System (ITMS)
                                    </a>
                                    <a href="{{ URL('smart-weigh-in-motion-system') }}" class="mega-item"><i
                                            class="fa fa-microchip me-2"></i> Smart Weigh in
                                        Motion System
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex flex-column gap-1">
                                    <a href="{{ URL('automatic-vehicle-classification-counting-avcc') }}"
                                        class="mega-item"><i class="fa fa-list me-2"></i> Automatic
                                        Vehicle Classification & Counting (AVCC)
                                    </a>
                                    <a href="{{ URL('automatic-number-plate-recognition-anpr') }}"
                                        class="mega-item"><i class="fa fa-id-card-alt me-2"></i> Automatic Number
                                        Plate Recognition (ANPR)
                                    </a>
                                    <a href="{{ URL('seatbelt-wrong-way-detection-system') }}" class="mega-item"><i
                                            class="fa fa-magnifying-glass me-2"></i> Seatbelt & Wrong-Way Detection
                                        System
                                    </a>
                                    <a href="{{ URL('integrated-command-control-surveillance-system') }}"
                                        class="mega-item"><i class="fa fa-eye me-2"></i> Integrated Command &
                                        Control Surveillance System
                                    </a>
                                    <a href="{{ URL('video-based-vehicle-profiling-system') }}"
                                        class="mega-item"><i class="fa fa-camera me-2"></i> Video Based
                                        Vehicle Profiling System
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </li>
                <li><a href="{{ URL('what-set-us-apart') }}"
                        class="menu-link text-decoration-none fw-bold position-relative text-uppercase {{ Request::is('what-set-us-apart') ? 'active' : '' }}">What
                        Set Us
                        Apart ?</a></li>
                <li><a href="{{ URL('projects') }}"
                        class="menu-link text-decoration-none fw-bold position-relative text-uppercase {{ Request::is('projects') ? 'active' : '' }}">Projects</a>
                </li>
                <li><a href="{{ URL('career') }}"
                        class="menu-link text-decoration-none fw-bold position-relative text-uppercase {{ Request::is('career') ? 'active' : '' }}">Career</a>
                </li>
                <li><a href="{{ URL('blog') }}"
                        class="menu-link text-decoration-none fw-bold position-relative text-uppercase {{ Request::is('blog') ? 'active' : '' }}">Blog</a>
                </li>

                <li><a href="{{ URL('contact-us') }}"
                        class="menu-link text-decoration-none fw-bold position-relative text-uppercase {{ Request::is('contact-us') ? 'active' : '' }}">Contact
                        Us</a>
                </li>
            </ul>
        </div>
        <button class="mobile-toggle d-xl-none" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
            <i class="fa fa-bars-staggered"></i>
        </button>
    </nav>
</div>

<div class="offcanvas offcanvas-end" id="mobileMenu" tabindex="-1">
    <div class="offcanvas-header border-bottom">
        <a href="/" class="main-logo">
            <img class="img-fluid" src="{{ asset('assets/images/header-logo.png') }}" alt="GreenTech ITS">
        </a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <nav class="nav flex-column gap-2">
            <a class="nav-link fs-6 fw-bold border-bottom pb-1" href="/">Home</a>
            <a class="nav-link fs-6 fw-bold border-bottom pb-1" href="{{ URL('about-us') }}">About Us</a>
            {{-- <a class="nav-link fs-6 fw-bold border-bottom pb-1" href="#">Services</a> --}}
            <div class="nav-item border-bottom">
                <div class="d-flex justify-content-between align-items-center pb-1">
                    <a class="nav-link fs-6 fw-bold p-0" href="#">Services</a>
                    <button class="btn btn-sm border-0 shadow-none dropdown-toggle-custom collapsed"
                        data-bs-toggle="collapse" data-bs-target="#servicesSubMenu">
                        <i class="fas fa-chevron-down text-success"></i>
                    </button>
                </div>

                <div class="collapse" id="servicesSubMenu">
                    <ul class="nav flex-column ps-3 pb-2 gap-2">
                        <li><a class="nav-link py-1 text-muted"
                                href="{{ URL('sustainable-civil-infrastructure') }}">Sustainable Civil
                                Infrastructure</a></li>
                        <li><a class="nav-link py-1 text-muted"
                                href="{{ URL('highway-maintenanace') }}">Operations & Highway
                                Maintenance</a></li>
                        <li><a class="nav-link py-1 text-muted" href="{{ URL('annual-maintenanace') }}">Annual
                                Maintenance</a></li>
                        <li><a class="nav-link py-1 text-muted"
                                href="{{ URL('supervision-and-installation') }}">Supervision &
                                Installation</a></li>
                        <li><a class="nav-link py-1 text-muted"
                                href="{{ URL('traffic-data-collection') }}">Traffic Data
                                Collection</a></li>
                    </ul>
                </div>
            </div>
            <div class="nav-item border-bottom">
                <div class="d-flex justify-content-between align-items-center pb-1">
                    <a class="nav-link fs-6 fw-bold p-0" href="#">Products</a>
                    <button class="btn btn-sm border-0 shadow-none dropdown-toggle-custom collapsed"
                        data-bs-toggle="collapse" data-bs-target="#productsSubMenu">
                        <i class="fas fa-chevron-down text-success"></i>
                    </button>
                </div>

                <div class="collapse" id="productsSubMenu">
                    <ul class="nav flex-column ps-3 pb-2 gap-2">
                        <li><a class="nav-link py-1 text-muted"
                                href="{{ URL('ai-powered-multi-lane-free-flow') }}">AI-Powered Multi-Lane Free
                                Flow System (MLFF)</a></li>
                        <li><a class="nav-link py-1 text-muted"
                                href="{{ URL('smart-electronic-toll-management') }}">Smart Electronic Toll
                                Management System (TMS)</a></li>
                        <li><a class="nav-link py-1 text-muted"
                                href="{{ URL('advanced-traffic-management-system') }}">Advanced Traffic
                                Management System (GSM / Wireless-RF / OFC Based)</a></li>
                        <li><a class="nav-link py-1 text-muted"
                                href="{{ URL('smart-parking-management-system') }}">Smart Parking Management
                                System</a></li>
                        <li><a class="nav-link py-1 text-muted"
                                href="{{ URL('intelligent-traffic-management-system') }}">Intelligent
                                Traffic Management System (ITMS)</a></li>
                        <li><a class="nav-link py-1 text-muted"
                                href="{{ URL('smart-weigh-in-motion-system') }}">Smart Weigh in
                                Motion System</a></li>

                        <li><a class="nav-link py-1 text-muted"
                                href="{{ URL('automatic-vehicle-classification-counting-avcc') }}">Automatic
                                Vehicle Classification & Counting (AVCC)</a></li>
                        <li><a class="nav-link py-1 text-muted"
                                href="{{ URL('automatic-number-plate-recognition-anpr') }}">Automatic Number Plate
                                Recognition (ANPR)</a></li>
                        <li><a class="nav-link py-1 text-muted"
                                href="{{ URL('seatbelt-wrong-way-detection-system') }}">Seatbelt & Wrong-Way
                                Detection System</a></li>
                        <li><a class="nav-link py-1 text-muted"
                                href="{{ URL('integrated-command-control-surveillance-system') }}">Integrated
                                Command & Control
                                Surveillance System</a></li>
                        <li><a class="nav-link py-1 text-muted"
                                href="{{ URL('video-based-vehicle-profiling-system') }}">Video Based
                                Vehicle Profiling System</a></li>
                    </ul>
                </div>
            </div>
            <a class="nav-link fs-6 fw-bold border-bottom pb-1" href="{{ URL('what-set-us-apart') }}">What Set Us Apart
                ?</a>
            <a class="nav-link fs-6 fw-bold border-bottom pb-1" href="{{ URL('projects') }}">Projects</a>
            <a class="nav-link fs-6 fw-bold border-bottom pb-1" href="{{ URL('career') }}">Careers</a>
            <a class="nav-link fs-6 fw-bold border-bottom pb-1" href="{{ URL('blog') }}">Blog</a>
            <a class="nav-link fs-6 fw-bold border-bottom pb-1" href="{{ URL('contact-us') }}">Contact Us</a>
        </nav>
    </div>
</div>

{{-- <div class="stqc-trust-anchor d-flex justify-content-center align-items-center flex-column position-fixed "
    title="STQC Certified Integrity">
    <div class="shine-effect"></div>
    <img class="img-fluid w-100 position-relative" src="{{ asset('assets/images/logo-210h.png') }}" alt="STQC Logo">
</div> --}}

<section class="hero-viewport w-100 position-relative">
    <video class="hero-video-bg w-100 h-100" autoplay muted loop playsinline
        poster="https://images.unsplash.com/photo-1545147418-4034430e0487?q=80&w=1920">
        <source src="{{ URL('assets') }}/img/atms-banner-img.jpg" type="video/mp4">
    </video>

    <div class="play-blob" onclick="openCustomVideo()">
        <i class="fa fa-play fs-1 text-white"></i>
    </div>
</section>
