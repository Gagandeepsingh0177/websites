<style>
    @import url('https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;700&display=swap');

    .main-navbar {
        transition: all 0.4s ease;
        font-family: 'Urbanist', sans-serif;
        background-color: var(--third-color);
    }

    .main-navbar .navbar-brand img {
        max-width: 180px;
    }

    .main-navbar .nav-link {
        color: #fff;
    }

    /* .vesure-light {
        display: none;
    } */

    .navbar-scrolled .vesure-dark {
        display: none;
    }

    .navbar-scrolled .vesure-light {
        display: block;
    }

    /* Sticky State (Scrolled) */
    .navbar-scrolled {
        background: #ffffff !important;
        /* padding: 12px 0; */
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .navbar-scrolled .nav-link {
        color: #000 !important;
    }

    .fa-chevron-down {
        transition: transform 0.3s ease;
        font-size: 0.75rem;
    }

    .dropdown:hover .fa-chevron-down {
        transform: rotate(180deg);
    }

    .navbar .megamenu {
        background-color: #e4ebf7;
    }

    /* Mega Menu Core Logic */
    @media all and (min-width: 992px) {
        .navbar .has-megamenu {
            position: static;
        }

        .navbar .megamenu {
            left: 5%;
            right: 5%;
            width: 90%;
            margin-top: 0;
            top: 100%;
            opacity: 0;
            visibility: hidden;
            display: block;
            transition: all 0.3s ease;
            transform: translateY(10px);
        }

        .navbar .megamenu.resource-menu {
            left: unset;
            right: unset;
        }

        .navbar .has-megamenu:hover .megamenu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }


    }

    /* Mega Menu Item Design */
    .mega-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 12px;
        border-radius: 12px;
        text-decoration: none;
        color: #1e293b;
        transition: all 0.2s;
    }

    .mega-item:hover {
        background: #f1f5f9;
        color: var(--fourth-color);
    }

    .mega-item>div:nth-child(2) {
        color: var(--third-color);
    }

    .mega-icon {
        width: 44px;
        height: 44px;
        background: rgba(29, 139, 193, 0.1);
        color: var(--new-light-color);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 1rem;
        padding: 7px 15px;
    }

    .ls-1 {
        letter-spacing: 1px;
    }

    .dropdown-toggle::after {
        display: none;
    }

    .menu-level {
        position: absolute;
        top: 0;
        width: 100%;
        height: 100%;
        background: white;
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .main-level {
        left: 0;
    }

    .submenu-level {
        left: 100%;
    }

    .main-level.slide-out {
        transform: translateX(-30%);
    }

    .submenu-level.active {
        transform: translateX(-100%);
    }

    /* Fix for Layout Shift & Overflow */
    .offcanvas-body {
        position: relative;
        overflow-x: hidden !important;
        height: 100%;
    }

    .menu-level {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #fff;
        transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 5;
        visibility: hidden;
        /* Hide non-active levels to prevent layout taps */
    }

    .menu-level.active {
        visibility: visible;
        transform: translateX(0);
    }

    .main-level {
        visibility: visible;
    }

    .main-level.slide-out {
        transform: translateX(-100%);
        /* Full slide out to prevent overlapping taps */
    }

    .submenu-level {
        transform: translateX(100%);
    }

    .submenu-level.active {
        transform: translateX(0);
    }

    /* Fix for Double Logo */
    .logo-blue {
        display: none;
    }

    .navbar.scrolled .logo-white {
        display: none !important;
    }

    .navbar.scrolled .logo-blue {
        display: block !important;
    }

    /* Ensure the logo in offcanvas is always visible regardless of navbar scroll state */
    #mobileMenu .offcanvas-header img {
        display: block !important;
    }

    .fs-small {
        font-size: 12px;
    }

    .cursor-pointer {
        cursor: pointer;
    }

    #mobileMenu .logo-white,
    #mobileMenu .vesure-dark {
        display: none !important;
    }

    /* 2. Force the blue logo to be visible inside the offcanvas drawer */
    #mobileMenu .logo-blue,
    #mobileMenu .vesure-light {
        display: block !important;
        max-width: 140px;
        /* Adjust size for mobile */
    }

    #mobileMenu {
        z-index: 9999 !important;
    }

    #saasMobileMenu,
    #resourceMobileMenu,
    #serviceMobileMenu,
    #industryMobileMenu {
        overflow-y: scroll;
    }

    #saasMobileMenu ul,
    #resourceMobileMenu ul,
    #serviceMobileMenu ul,
    #industryMobileMenu ul {
        background-color: #e3e3e380;
        padding-block: 0px !important;
    }

    #saasMobileMenu ul li.nav-item .nav-link,
    #resourceMobileMenu ul li.nav-item .nav-link,
    #serviceMobileMenu ul li.nav-item .nav-link,
    #industryMobileMenu ul li.nav-item .nav-link {
        padding: 10px !important;
        font-size: 14px;

    }

    .customBottom {
        margin-bottom: 60px;
    }

    /* 3. Ensure the offcanvas header has a consistent alignment */
    .offcanvas-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
</style>

<nav class="navbar navbar-expand-lg fixed-top navbar-dark main-navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ URL('/') }}">
            <img src="{{ URL('assets/img/white-logo.png') }}" class="vesure-dark img-fluid" alt="VeSure White">
            <img src="{{ URL('assets/img/vesure-blue.png') }}" class="vesure-light img-fluid" alt="VeSure Blue">
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#mobileMenu">
            <span class="fa-solid fa-bars-staggered"></span>
        </button>

        <div class="collapse navbar-collapse" id="vesureNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link px-lg-3 fw-bold" href="{{ URL('about-us') }}">About Us</a>
                </li>

                <li class="nav-item dropdown has-megamenu">
                    <a class="nav-link dropdown-toggle px-lg-3 fw-bold" href="#">
                        SaaS Products <i class="fa-solid fa-chevron-down ms-1 small"></i>
                    </a>
                    <div class="dropdown-menu megamenu shadow-lg border-0 rounded-4">
                        <div class="container-fluid">
                            <div class="row g-4 py-3">
                                <div class="col-12">
                                    <div class="px-3">
                                        <h5 class="fw-bold mb-1 third-color">Our SaaS Products</h5>
                                        <p class="text-black small">
                                            Explore powerful <span class="fw-bold">VeSure SaaS products</span> designed
                                            to
                                            simplify business operations,
                                            improve productivity, and accelerate business growth for modern enterprises.

                                        </p>
                                    </div>
                                </div>
                                <div class="col-lg-4 mt-lg-0">

                                    <a class="mega-item" href="#">
                                        <div class="mega-icon"><i class="fa-solid fa-cash-register"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">POS (Point of Sale) System</span>
                                            <small class="text-muted">Smart billing and inventory management for
                                                businesses.</small>
                                        </div>
                                    </a>
                                    <a class="mega-item" href="#">
                                        <div class="mega-icon"><i class="fa-solid fa-users-gear"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">HRMS Software</span>
                                            <small class="text-muted">Simplify payroll, attendance, and employee
                                                management system.</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-lg-4 mt-lg-0">

                                    <a class="mega-item" href="#">
                                        <div class="mega-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">LMS (Learning Management System)
                                                Software</span>
                                            <small class="text-muted">Modern platform for online learning and
                                                training.</small>
                                        </div>
                                    </a>
                                    <a class="mega-item" href="#">
                                        <div class="mega-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">DiGiMall E-Commerce Platform</span>
                                            <small class="text-muted">Launch scalable online stores with integrated
                                                business management features.</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-lg-4 mt-lg-0">

                                    <a class="mega-item" href="#">
                                        <div class="mega-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">AMS (Appointment Management System)</span>
                                            <small class="text-muted">Manage bookings and appointments with complete
                                                ease.</small>
                                        </div>
                                    </a>
                                    <a class="mega-item" href="#">
                                        <div class="mega-icon"><i class="fa-solid fa-hospital-user"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Healthcare Information System (HIS)</span>
                                            <small class="text-muted">Simplify healthcare operations with smart patient
                                                management.</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-lg-4 mt-lg-0">

                                    <a class="mega-item" href="#">
                                        <div class="mega-icon"><i class="fa-brands fa-whatsapp"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">VeSync WhatsApp Marketing</span>
                                            <small class="text-muted">Automate customer communication, notifications,
                                                and support with smart WhatsApp solutions.</small>
                                        </div>
                                    </a>
                                    {{-- <a class="mega-item default-behave" href="javascript:void(0);">
                                        <div class="mega-icon"><i class="fa-solid fa-address-card"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Lead Management Software</span>
                                            <small class="text-muted">Manage leads, customer data, and sales processes
                                                from a centralized platform.</small>
                                        </div>
                                    </a> --}}
                                </div>
                                {{-- <div class="col-lg-4 mt-lg-0">

                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-calendar-check"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Online Booking & Reservation System</span>
                                            <small class="text-muted">Simplify appointment scheduling, reservations, and
                                                booking management operations.</small>
                                        </div>
                                    </a>
                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-list-check"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Project Management Software</span>
                                            <small class="text-muted">Track tasks, manage teams, and monitor project
                                                workflows efficiently.</small>
                                        </div>
                                    </a>
                                </div> --}}
                                {{-- <div class="col-lg-4 mt-lg-0">

                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Inventory & Stock Management Software</span>
                                            <small class="text-muted">Monitor stock levels, inventory movement, and
                                                warehouse operations with accuracy.</small>
                                        </div>
                                    </a>
                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-truck-fast"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Logistics & Fleet Management Software</span>
                                            <small class="text-muted">Manage fleet operations, vehicle tracking, and
                                                transportation workflows efficiently.</small>
                                        </div>
                                    </a>
                                </div> --}}
                                {{-- <div class="col-lg-4 mt-lg-0">

                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-truck-ramp-box"></i></div>
                                        <div>
                                            <span class="d-block fw-bold"> Delivery Management Software</span>
                                            <small class="text-muted">Streamline delivery assignments, order tracking,
                                                and dispatch management operations.</small>
                                        </div>
                                    </a>

                                </div> --}}
                                {{-- <div class="d-none d-lg-block col-lg-4"></div>
                                <div class="col-lg-4 mt-lg-0">

                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-car-side"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Two & Four Wheeler Rental Management
                                                Software</span>
                                            <small class="text-muted">Manage vehicle rentals, booking schedules, and
                                                customer records efficiently.</small>
                                        </div>
                                    </a>

                                </div> --}}
                            </div>
                        </div>
                    </div>
                </li>
                <li class="nav-item dropdown has-megamenu">
                    <a class="nav-link dropdown-toggle px-lg-3 fw-bold" href="#" data-bs-toggle="dropdown">
                        Services <i class="fa-solid fa-chevron-down ms-1 small"></i>
                    </a>
                    <div class="dropdown-menu megamenu shadow-lg border-0 rounded-4">
                        <div class="container-fluid">
                            <div class="row g-4 py-3">
                                <div class="col-12">
                                    <div class="px-3">
                                        <h5 class="fw-bold mb-1 third-color">Services</h5>
                                        <p class="text-black small">
                                            VeSure Technologies Private Limited helps businesses streamline operations
                                            with scalable software, automation, and enterprise business solutions.
                                        </p>
                                    </div>
                                </div>
                                <div class="col-lg-4 mt-lg-0">

                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-brands fa-whatsapp"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">WhatsApp Business API Integration</span>
                                            <small class="text-muted">Integrate WhatsApp into your business workflows
                                                for automated communication and customer support.</small>
                                        </div>
                                    </a>
                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-cash-register"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Custom POS Software</span>
                                            <small class="text-muted">Custom-built software solutions for unique
                                                business requirements.</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-lg-4 mt-lg-0">

                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-cloud"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">SaaS Solutions</span>
                                            <small class="text-muted">Flexible cloud software designed for modern
                                                business operations.</small>
                                        </div>
                                    </a>
                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-plug"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">API Integration Services</span>
                                            <small class="text-muted">Secure integrations that connect business
                                                applications seamlessly.</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-lg-4 mt-lg-0">

                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-city"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Enterprise Software Solutions</span>
                                            <small class="text-muted">Scalable software solutions designed for
                                                enterprise business operations and management.</small>
                                        </div>
                                    </a>
                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Business Automation Solutions</span>
                                            <small class="text-muted">Automate workflows, streamline operations, and
                                                improve business process efficiency.</small>
                                        </div>
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                </li>
                <li class="nav-item dropdown has-megamenu">
                    <a class="nav-link dropdown-toggle px-lg-3 fw-bold" href="#" data-bs-toggle="dropdown">
                        Industries <i class="fa-solid fa-chevron-down ms-1 small"></i>
                    </a>
                    <div class="dropdown-menu megamenu shadow-lg border-0 rounded-4">
                        <div class="container-fluid">
                            <div class="row g-4 py-3">
                                <div class="col-12">
                                    <div class="px-3">
                                        <h5 class="fw-bold mb-1 third-color">Industries</h5>
                                        <p class="text-black small">
                                            Vesure Technologies Private Limited empowers businesses across multiple
                                            industries with smart SaaS solutions designed to improve efficiency,
                                            customer experience, and business growth.
                                        </p>
                                    </div>
                                </div>
                                <div class="col-lg-4 mt-lg-0">

                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-tag"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Retail & Consumer Brands</span>
                                            <small class="text-muted">Smart software solutions for modern retail
                                                business management.</small>
                                        </div>
                                    </a>
                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-heart-pulse"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Healthcare / Medical</span>
                                            <small class="text-muted">Digitize healthcare operations with secure
                                                management systems.</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-lg-4 mt-lg-0">

                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">EdTech & E-Learning</span>
                                            <small class="text-muted">Interactive platforms for online education and
                                                training.</small>
                                        </div>
                                    </a>
                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-plug"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Restaurants & Cafes</span>
                                            <small class="text-muted">Manage billing, orders, and customer experiences
                                                seamlessly.</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-lg-4 mt-lg-0">

                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">E-Commerce</span>
                                            <small class="text-muted">Scalable E-Commerce solutions for efficient
                                                online business operations.</small>
                                        </div>
                                    </a>
                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-spa"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Personal Beauty Care</span>
                                            <small class="text-muted">Simplify appointments, billing, and customer
                                                management.</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-lg-4 mt-lg-0">

                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-industry"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Manufacturing</span>
                                            <small class="text-muted">Optimize operations with smart business
                                                automation solutions.</small>
                                        </div>
                                    </a>
                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-building-columns"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Enterprise</span>
                                            <small class="text-muted">Scalable software solutions for large business
                                                operations.</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-lg-4 mt-lg-0">

                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-hotel"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Travel & Hospitality</span>
                                            <small class="text-muted">Smart software solutions for travel operations,
                                                bookings, and hospitality management.</small>
                                        </div>
                                    </a>

                                </div>
                                <div class="col-lg-4 mt-lg-0">


                                    <a class="mega-item default-behave">
                                        <div class="mega-icon"><i class="fa-solid fa-truck-fast"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Transportation & Logistics</span>
                                            <small class="text-muted">Streamline transportation, fleet tracking, and
                                                logistics management operations efficiently.</small>
                                        </div>
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                </li>

                <li class="nav-item dropdown has-megamenu">
                    <a class="nav-link dropdown-toggle px-lg-3 fw-bold" href="#" data-bs-toggle="dropdown">
                        Resources <i class="fa-solid fa-chevron-down ms-1 small"></i>
                    </a>
                    <div class="dropdown-menu megamenu resource-menu shadow-lg border-0 rounded-4 mw-35">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12">
                                    <a class="mega-item" href="{{ route('contact') }}">
                                        <div class="mega-icon"><i class="fa-solid fa-headset"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Contact Us</span>
                                            <small class="text-muted">Connect with our team for software solutions,
                                                product inquiries, and business support.</small>
                                        </div>
                                    </a>
                                    <a class="mega-item" href="#">
                                        <div class="mega-icon"><i class="fa-solid fa-newspaper"></i></div>
                                        <div>
                                            <span class="d-block fw-bold">Blogs</span>
                                            <small class="text-muted">Product updates, business insights, software
                                                guides, and industry knowledge.</small>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>

            <div class="header-actions">
                <a href="tel:+919319791129" class="btn btn-call" id="requestCallBtn">
                   <i class="fa-solid fa-phone me-1"></i> Request a Call
                </a>
                <a href="javascript:void(0)" class="btn btn-call" id="requestDemoBtn">
                  <i class="fa-solid fa-laptop-code me-1"></i>  Book a Demo
                </a>
                {{-- <a href="https://wa.me/+919319791129" target="_blank" class="whatsapp-btn">
                    <i class="fa-brands fa-whatsapp"></i>
                </a> --}}
            </div>
        </div>
    </div>
</nav>

<div class="offcanvas offcanvas-start border-0 shadow" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header border-bottom py-3">
        <div class="mobile-logo-wrap">
            <img src="{{ URL('assets/img/vesure-blue.png') }}" class="img-fluid" alt="logo">
        </div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body p-0 position-relative overflow-hidden">
        <div class="menu-level main-level active" id="mainMenu">
            <ul class="nav flex-column py-2">
                <li class="nav-item">
                    <a class="nav-link py-3 px-4 text-dark fw-bold border-bottom" href="{{ URL('about-us') }}">About
                        Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-3 px-4 text-dark fw-bold border-bottom d-flex justify-content-between align-items-center"
                        href="#">
                        SaaS Products <i class="fa-solid fa-chevron-right fs-small fourth-color"
                            onclick="event.preventDefault(); event.stopPropagation();toggleSubmenu('saasMobileMenu')"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-3 px-4 text-dark fw-bold border-bottom d-flex justify-content-between align-items-center"
                        href="#" onclick="toggleSubmenu('serviceMobileMenu')">
                        Services <i class="fa-solid fa-chevron-right fs-small fourth-color"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-3 px-4 text-dark fw-bold border-bottom d-flex justify-content-between align-items-center"
                        href="#" onclick="toggleSubmenu('industryMobileMenu')">
                        Industries <i class="fa-solid fa-chevron-right fs-small fourth-color"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-3 px-4 text-dark fw-bold border-bottom d-flex justify-content-between align-items-center "
                        href="javascript:void(0);" onclick="toggleSubmenu('resourceMobileMenu')">
                        Resources <i class="fa-solid fa-chevron-right fs-small fourth-color"></i>
                    </a>
                </li>
            </ul>
        </div>

        <div class="menu-level submenu-level" id="saasMobileMenu">
            <div class="back-link p-3 bg-light border-bottom d-flex align-items-center cursor-pointer"
                onclick="goBack()">
                <i class="fa-solid fa-chevron-left me-3 fourth-color"></i> <span class="fw-bold">SaaS Products</span>
            </div>
            <ul class="nav flex-column py-2">
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom"
                        href="#"><i
                            class="fa-solid fa-cash-register me-2 fourth-color"></i> POS (Point of Sale) System</a>
                </li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom"
                        href="#"><i class="fa-solid fa-users-gear me-2 fourth-color"></i>HRMS
                        Software</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom"
                        href="#"><i class="fa-solid fa-chalkboard-user me-2 fourth-color"></i>LMS
                        (Learning Management System) Software</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom"
                        href="{{ URL('digimall-ecommerce') }}"><i
                            class="fa-solid fa-cart-shopping me-2 fourth-color"></i>DiGiMall E-Commerce Platform</a>
                </li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom"
                        href="#"><i
                            class="fa-solid fa-clock-rotate-left me-2 fourth-color"></i>AMS (Appointment Management
                        System)</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom"
                        href="#"><i
                            class="fa-solid fa-hospital-user me-2 fourth-color"></i>Healthcare Information System (HIS)
                    </a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom"
                        href="#"><i class="fa-brands fa-whatsapp me-2 fourth-color"></i>VeSync
                        WhatsApp Marketing</a></li>
                {{-- <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-address-card me-2 fourth-color"></i>Lead
                        Management Software</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-calendar-check me-2 fourth-color"></i>Online
                        Booking & Reservation System</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-list-check me-2 fourth-color"></i>Project
                        Management Software</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-boxes-stacked me-2 fourth-color"></i>Inventory &
                        Stock Management Software</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-truck-fast me-2 fourth-color"></i>Logistics &
                        Fleet Management Software</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-truck-ramp-box me-2 fourth-color"></i>
                        Delivery Management Software</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 customBottom text-dark border-bottom default-behave"><i
                            class="fa-solid fa-car-side me-2 fourth-color"></i>Two &
                        Four
                        Wheeler Rental Management Software</a></li> --}}
            </ul>
        </div>
        <div class="menu-level submenu-level" id="serviceMobileMenu">
            <div class="back-link p-3 bg-light border-bottom d-flex align-items-center cursor-pointer"
                onclick="goBack()">
                <i class="fa-solid fa-chevron-left me-3 fourth-color"></i> <span class="fw-bold">Services</span>
            </div>
            <ul class="nav flex-column py-2">

                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-brands fa-whatsapp me-2 fourth-color"></i>WhatsApp
                        Business API Integration</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-cash-register me-2 fourth-color"></i>Custom POS
                        Software</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-cloud me-2 fourth-color"></i>SaaS
                        Solutions</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-plug me-2 fourth-color"></i>API
                        Integration Services</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-city me-2 fourth-color"></i>Enterprise
                        Software Solutions</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4  text-dark border-bottom default-behave"><i
                            class="fa-solid fa-wand-magic-sparkles me-2 fourth-color"></i>Business
                        Automation Solutions</a></li>
            </ul>
        </div>
        <div class="menu-level submenu-level" id="industryMobileMenu">
            <div class="back-link p-3 bg-light border-bottom d-flex align-items-center cursor-pointer"
                onclick="goBack()">
                <i class="fa-solid fa-chevron-left me-3 fourth-color"></i> <span class="fw-bold">Industries</span>
            </div>
            <ul class="nav flex-column py-2">

                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-tag me-2 fourth-color"></i>Retail &
                        Consumer Brands</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-heart-pulse me-2 fourth-color"></i>Healthcare /
                        Medical</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-chalkboard-user me-2 fourth-color"></i>EdTech &
                        E-Learning</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-plug me-2 fourth-color"></i>Restaurants
                        & Cafes</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-cart-shopping me-2 fourth-color"></i>E-Commerce</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-spa me-2 fourth-color"></i>Personal
                        Beauty Care</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-industry me-2 fourth-color"></i>Manufacturing</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-building-columns me-2 fourth-color"></i>Enterprise</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-hotel me-2 fourth-color"></i>Travel &
                        Hospitality</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom default-behave"><i
                            class="fa-solid fa-truck-fast me-2 fourth-color"></i>Transportation &
                        Logistics</a></li>
            </ul>
        </div>

        <div class="menu-level submenu-level" id="resourceMobileMenu">
            <div class="back-link p-3 bg-light border-bottom d-flex align-items-center cursor-pointer"
                onclick="goBack()">
                <i class="fa-solid fa-chevron-left me-3 fourth-color"></i> <span class="fw-bold">Resources</span>
            </div>
            <ul class="nav flex-column py-2">
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom"
                        href="{{ route('contact') }}"><i class="fa-solid fa-headset me-2 fourth-color"></i>Contact
                        Us</a></li>
                <li class="nav-item"><a class="nav-link py-3 px-4 text-dark border-bottom"
                        href="{{ URL('blog') }}"><i class="fa-solid fa-newspaper me-2 fourth-color"></i>Blogs</a>
                </li>
            </ul>
        </div>
    </div>
</div>
<script>
    // $(window).scroll(function() {
    //     if ($(this).scrollTop() > 50) {
    //         $('.main-navbar').addClass('scrolled');
    //         $('.main-navbar').removeClass('navbar-dark').addClass('navbar-light');
    //     } else {
    //         $('.main-navbar').removeClass('scrolled');
    //         $('.main-navbar').removeClass('navbar-light').addClass('navbar-dark');
    //     }
    // });

    function toggleSubmenu(id) {
        // Slide main menu out to the left
        document.getElementById('mainMenu').classList.add('slide-out');
        // Slide the target submenu in from the right
        document.getElementById(id).classList.add('active');
    }

    function goBack() {
        // Remove active class from all submenus
        const submenus = document.querySelectorAll('.submenu-level');
        submenus.forEach(menu => {
            menu.classList.remove('active');
        });

        // Bring main menu back from the left
        document.getElementById('mainMenu').classList.remove('slide-out');
    }

    // Ensure menu resets if user clicks outside or closes offcanvas
    const mobileMenuEl = document.getElementById('mobileMenu');
    if (mobileMenuEl) {
        mobileMenuEl.addEventListener('hidden.bs.offcanvas', function() {
            goBack();
        });
    }

    document.getElementById('requestDemoBtn').addEventListener('click', function() {

        const demoForm = document.getElementById('demoForm');

        if (demoForm) {
            // If form exists on current page
            demoForm.scrollIntoView({
                behavior: 'smooth'
            });
        } else {
            // If form not exists, go to homepage form
            window.location.href = "{{ url('/#productBannerForm') }}";
        }

    });
</script>
