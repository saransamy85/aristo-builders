@extends('layouts.frontend')

@section('title', 'Aristo Builders | Architecture, Construction & Luxury Developments')
@section('description', 'Aristo Builders creates landmark architectural residences, commercial properties, and bespoke interiors with engineering precision and timeless design.')

@section('content')

{{-- ================= HERO SECTION WITH MOTION GRAPHICS ================= --}}
<section class="hero-section" id="hero">
    <!-- Interactive Blueprint Background Canvas -->
    <canvas id="heroBlueprintCanvas" class="hero-blueprint-canvas"></canvas>

    <!-- Ambient Blueprint Overlay Grid & Accent Graphics -->
    <div class="hero-grid-overlay"></div>
    <div class="hero-ambient-glow"></div>

    <!-- Technical Architectural Watermark & Coordinates -->
    <div class="hero-tech-badge d-none d-md-flex">
        <span class="coord-item"><i class="fas fa-crosshairs me-1 text-gold"></i> LAT 13.0827° N / LON 80.2707° E</span>
        <span class="coord-divider"></span>
        <span class="coord-item">ARISTO ARCHITECTURAL LABS</span>
        <span class="coord-divider"></span>
        <span class="coord-item">EST. 2009</span>
    </div>

    <!-- Animated Blueprint Compass Rose Watermark -->
    <div class="hero-compass-mark d-none d-lg-block">
        <svg viewBox="0 0 160 160" class="compass-svg">
            <circle cx="80" cy="80" r="76" stroke="rgba(217,173,72,0.18)" stroke-width="1" stroke-dasharray="4 4" fill="none" />
            <circle cx="80" cy="80" r="62" stroke="rgba(255,255,255,0.08)" stroke-width="1" fill="none" />
            <line x1="80" y1="4" x2="80" y2="156" stroke="rgba(217,173,72,0.22)" stroke-width="1" />
            <line x1="4" y1="80" x2="156" y2="80" stroke="rgba(217,173,72,0.22)" stroke-width="1" />
            <polygon points="80,18 84,76 80,80 76,76" fill="rgba(217,173,72,0.6)" />
            <polygon points="80,142 84,84 80,80 76,84" fill="rgba(255,255,255,0.3)" />
            <polygon points="142,80 84,84 80,80 84,76" fill="rgba(255,255,255,0.3)" />
            <polygon points="18,80 76,84 80,80 76,76" fill="rgba(255,255,255,0.3)" />
            <text x="80" y="14" fill="#d9ad48" font-size="8" text-anchor="middle" font-family="'Space Grotesk', sans-serif">N</text>
            <text x="150" y="83" fill="rgba(255,255,255,0.4)" font-size="7" text-anchor="middle" font-family="'Space Grotesk', sans-serif">E</text>
            <text x="80" y="154" fill="rgba(255,255,255,0.4)" font-size="7" text-anchor="middle" font-family="'Space Grotesk', sans-serif">S</text>
            <text x="10" y="83" fill="rgba(255,255,255,0.4)" font-size="7" text-anchor="middle" font-family="'Space Grotesk', sans-serif">W</text>
        </svg>
    </div>

    <div class="swiper heroSwiper">
        <div class="swiper-wrapper">

            <!-- SLIDE 1 -->
            <div class="swiper-slide hero-slide">
                <div class="hero-bg-zoom" style="background-image: url('https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=2200&q=90');"></div>
                <div class="hero-overlay"></div>
                <div class="container hero-content">
                    <div class="hero-badge-wrap">
                        <span class="hero-badge-pulse"></span>
                        <span class="hero-subtitle">WELCOME TO ARISTO BUILDERS</span>
                    </div>
                    <h1 class="hero-title">
                        <span class="title-line"><span class="title-inner">Building Your Vision.</span></span>
                        <span class="title-line"><span class="title-inner gold-gradient-text">Creating Excellence.</span></span>
                    </h1>
                    <p class="hero-desc">
                        We transform ambitious blueprints into iconic architectural landmarks through
                        sustainable engineering, uncompromising quality, and visionary design.
                    </p>
                    <div class="hero-buttons">
                        <a href="#projects" class="btn btn-gold btn-luxury">
                            <span class="btn-text">Explore Portfolio</span>
                            <span class="btn-icon"><i class="fas fa-arrow-right"></i></span>
                            <span class="btn-shine"></span>
                        </a>
                        <a href="#contact" class="btn btn-glass">
                            <span class="btn-text">Consult Our Architects</span>
                            <span class="btn-icon"><i class="fas fa-compass"></i></span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- SLIDE 2 -->
            <div class="swiper-slide hero-slide">
                <div class="hero-bg-zoom" style="background-image: url('https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=2200&q=90');"></div>
                <div class="hero-overlay"></div>
                <div class="container hero-content">
                    <div class="hero-badge-wrap">
                        <span class="hero-badge-pulse"></span>
                        <span class="hero-subtitle">DESIGN • BUILD • INSPIRE</span>
                    </div>
                    <h1 class="hero-title">
                        <span class="title-line"><span class="title-inner">Spaces That Reflect</span></span>
                        <span class="title-line"><span class="title-inner gold-gradient-text">Your Lifestyle.</span></span>
                    </h1>
                    <p class="hero-desc">
                        From ultra-modern luxury villas to high-performance corporate towers,
                        every structure is shaped with millimeter precision and enduring beauty.
                    </p>
                    <div class="hero-buttons">
                        <a href="#services" class="btn btn-gold btn-luxury">
                            <span class="btn-text">Discover Services</span>
                            <span class="btn-icon"><i class="fas fa-layer-group"></i></span>
                            <span class="btn-shine"></span>
                        </a>
                        <a href="#contact" class="btn btn-glass">
                            <span class="btn-text">Request Blueprint</span>
                            <span class="btn-icon"><i class="fas fa-pen-ruler"></i></span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- SLIDE 3 -->
            <div class="swiper-slide hero-slide">
                <div class="hero-bg-zoom" style="background-image: url('https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=2200&q=90');"></div>
                <div class="hero-overlay"></div>
                <div class="container hero-content">
                    <div class="hero-badge-wrap">
                        <span class="hero-badge-pulse"></span>
                        <span class="hero-subtitle">QUALITY YOU CAN TRUST</span>
                    </div>
                    <h1 class="hero-title">
                        <span class="title-line"><span class="title-inner">Designed With Purpose.</span></span>
                        <span class="title-line"><span class="title-inner gold-gradient-text">Built To Last Generations.</span></span>
                    </h1>
                    <p class="hero-desc">
                        Experience comprehensive project management, 3D structural simulation,
                        and timeless craftsmanship that exceed the highest global benchmarks.
                    </p>
                    <div class="hero-buttons">
                        <a href="#about" class="btn btn-gold btn-luxury">
                            <span class="btn-text">Our Philosophy</span>
                            <span class="btn-icon"><i class="fas fa-shield-halved"></i></span>
                            <span class="btn-shine"></span>
                        </a>
                        <a href="#contact" class="btn btn-glass">
                            <span class="btn-text">Schedule Site Visit</span>
                            <span class="btn-icon"><i class="fas fa-calendar-check"></i></span>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Custom Pagination & Slide Number -->
        <div class="hero-controls-bar">
            <div class="swiper-pagination"></div>

            <div class="hero-navigation">
                <button class="hero-nav-btn hero-prev" aria-label="Previous Slide">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="hero-progress-ring-wrap" title="Slide timer">
                    <svg class="hero-pie" width="42" height="42">
                        <circle class="hero-pie-bg" cx="21" cy="21" r="17"></circle>
                        <circle class="hero-pie-bar" id="heroPieBar" cx="21" cy="21" r="17"></circle>
                    </svg>
                    <span class="slide-indicator" id="heroSlideNum">01</span>
                </div>
                <button class="hero-nav-btn hero-next" aria-label="Next Slide">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Hero Bottom Architectural Highlights Ticker -->
    <div class="hero-highlights-strip d-none d-lg-block">
        <div class="container">
            <div class="row g-0 align-items-center">
                <div class="col-3 highlight-box">
                    <span class="hl-num">15+</span>
                    <span class="hl-text">Years of Engineering Mastery</span>
                </div>
                <div class="col-3 highlight-box">
                    <span class="hl-num">100%</span>
                    <span class="hl-text">Structural Safety & Compliance</span>
                </div>
                <div class="col-3 highlight-box">
                    <span class="hl-num">100+</span>
                    <span class="hl-text">High-Value Landmarks Completed</span>
                </div>
                <div class="col-3 highlight-box">
                    <span class="hl-num">ISO</span>
                    <span class="hl-text">9001:2015 Quality Certified</span>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ================= TICKER MARQUEE ================= --}}
<div class="motion-marquee-wrap">
    <div class="motion-marquee-track">
        <div class="motion-marquee-group">
            <span>RESIDENTIAL LUXURY VILLAS</span>
            <span class="star-sep">✦</span>
            <span>HIGH-RISE COMMERCIAL TOWERS</span>
            <span class="star-sep">✦</span>
            <span>PARAMETRIC ARCHITECTURE</span>
            <span class="star-sep">✦</span>
            <span>BESPOKE INTERIOR ATELIERS</span>
            <span class="star-sep">✦</span>
            <span>SUSTAINABLE GREEN BUILDING</span>
            <span class="star-sep">✦</span>
            <span>TURNKEY PROJECT MANAGEMENT</span>
            <span class="star-sep">✦</span>
        </div>
        <div class="motion-marquee-group" aria-hidden="true">
            <span>RESIDENTIAL LUXURY VILLAS</span>
            <span class="star-sep">✦</span>
            <span>HIGH-RISE COMMERCIAL TOWERS</span>
            <span class="star-sep">✦</span>
            <span>PARAMETRIC ARCHITECTURE</span>
            <span class="star-sep">✦</span>
            <span>BESPOKE INTERIOR ATELIERS</span>
            <span class="star-sep">✦</span>
            <span>SUSTAINABLE GREEN BUILDING</span>
            <span class="star-sep">✦</span>
            <span>TURNKEY PROJECT MANAGEMENT</span>
            <span class="star-sep">✦</span>
        </div>
    </div>
</div>


{{-- ================= ABOUT SECTION WITH 3D TILT & MOTION GRAPHICS ================= --}}
<section class="about-section section-padding position-relative" id="about">
    <div class="architectural-blueprint-bg"></div>

    <div class="container position-relative">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <div class="about-visual-container" data-tilt>
                    <!-- Decorative blueprint technical frame lines -->
                    <div class="blueprint-frame-line top-left"></div>
                    <div class="blueprint-frame-line bottom-right"></div>
                    <div class="blueprint-dimension-label">WIDTH: 38.4m // ELEV: +12.5m</div>

                    <div class="about-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1200&q=85" alt="Modern luxury architecture" class="img-fluid about-image" loading="lazy">
                        <div class="about-image-scanline"></div>
                    </div>

                    <!-- Floating 3D Experience Badge -->
                    <div class="about-floating-experience" data-speed="1.15">
                        <div class="badge-ring-pulse"></div>
                        <div class="badge-inner">
                            <span class="exp-number"><span class="counter" data-target="15">15</span><sup>+</sup></span>
                            <span class="exp-text">Years of Architectural Excellence</span>
                        </div>
                    </div>

                    <!-- Floating Quality Certified Badge -->
                    <div class="blueprint-badge-mini" data-speed="0.9">
                        <div class="badge-icon-box">
                            <i class="fas fa-drafting-compass"></i>
                        </div>
                        <div class="badge-meta">
                            <strong>Precision Engineering</strong>
                            <small>Grade-A Structural Standards</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="about-content-box">
                    <div class="section-label-wrap reveal">
                        <span class="blueprint-tag">DISCOVER OUR ESSENCE</span>
                        <div class="blueprint-line-anim"></div>
                    </div>

                    <h2 class="section-title reveal">
                        We Build More Than Structures.
                        <span class="gold-gradient-text">We Build Dreams.</span>
                    </h2>

                    <p class="lead-text reveal">
                        At Aristo Builders, we believe every space tells a story of prestige, durability, and human ambition.
                        Our commitment to technical mastery and bespoke design transforms visions into enduring architectural landmarks.
                    </p>

                    <p class="body-text reveal">
                        From comprehensive urban master-planning and high-end residential estates to complex commercial high-rises,
                        our multidisciplinary team merges creative architectural artistry with rigorous structural engineering.
                    </p>

                    <!-- Interactive Animated Feature Pills -->
                    <div class="about-features-grid mt-4">
                        <div class="feature-item-motion reveal">
                            <div class="feature-icon-wrap">
                                <i class="fas fa-shield-halved"></i>
                            </div>
                            <div class="feature-info">
                                <h5>Quality Construction</h5>
                                <p>Uncompromising materials and structural grade compliance.</p>
                            </div>
                        </div>

                        <div class="feature-item-motion reveal">
                            <div class="feature-icon-wrap">
                                <i class="fas fa-pen-nib"></i>
                            </div>
                            <div class="feature-info">
                                <h5>Innovative Architecture</h5>
                                <p>Parametric concepts harmonizing light, airflow, and space.</p>
                            </div>
                        </div>

                        <div class="feature-item-motion reveal">
                            <div class="feature-icon-wrap">
                                <i class="fas fa-chart-gantt"></i>
                            </div>
                            <div class="feature-info">
                                <h5>Turnkey Management</h5>
                                <p>Strict milestone tracking, on-time handover, and budget clarity.</p>
                            </div>
                        </div>

                        <div class="feature-item-motion reveal">
                            <div class="feature-icon-wrap">
                                <i class="fas fa-gem"></i>
                            </div>
                            <div class="feature-info">
                                <h5>Bespoke Finishes</h5>
                                <p>Handpicked stones, artisan woodwork, and smart building tech.</p>
                            </div>
                        </div>
                    </div>

                    <div class="about-action-row reveal mt-5">
                        <a href="/about" class="btn btn-gold btn-luxury">
                            <span class="btn-text">Explore Our Journey</span>
                            <span class="btn-icon"><i class="fas fa-arrow-right"></i></span>
                            <span class="btn-shine"></span>
                        </a>

                        <div class="signature-stamp">
                            <span class="stamp-verified"><i class="fas fa-award"></i> Verified General Contractor</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ================= SERVICES SECTION WITH 3D INTERACTIVE CARDS ================= --}}
<section class="services-section section-padding position-relative" id="services">
    <!-- Ambient glowing architectural curves -->
    <div class="services-ambient-bg"></div>

    <div class="container position-relative">

        <div class="section-heading text-center">
            <div class="section-label-wrap justify-content-center reveal">
                <span class="blueprint-tag">WHAT WE EXCEL AT</span>
                <div class="blueprint-line-anim"></div>
            </div>
            <h2 class="section-title reveal">
                Our Comprehensive <span>Services</span>
            </h2>
            <p class="section-subtext reveal">
                End-to-end building, architecture, and interior solutions engineered with surgical precision.
            </p>
        </div>

        <div class="row g-4 mt-2">

            @php
            $serviceItems = [
                [
                    'code' => '01 // CONST',
                    'icon' => 'fa-building',
                    'title' => 'Civil & Structural Construction',
                    'description' => 'Reliable, earthquake-resistant construction methodologies delivering high-strength concrete, steel structures, and flawless masonry.'
                ],
                [
                    'code' => '02 // ARCH',
                    'icon' => 'fa-drafting-compass',
                    'title' => 'Architectural Design & Planning',
                    'description' => 'Harmonious spatial blueprints, solar-oriented layouts, and modern aesthetics tailored precisely to your property parameters.'
                ],
                [
                    'code' => '03 // DEV',
                    'icon' => 'fa-city',
                    'title' => 'Real Estate Development',
                    'description' => 'Strategically positioned commercial and residential luxury communities crafted for high capital appreciation and modern lifestyles.'
                ],
                [
                    'code' => '04 // RENO',
                    'icon' => 'fa-hammer',
                    'title' => 'Luxury Renovation & Remodeling',
                    'description' => 'Reimagining existing residential and commercial properties into cutting-edge contemporary spaces with modern infrastructure.'
                ],
                [
                    'code' => '05 // INT',
                    'icon' => 'fa-couch',
                    'title' => 'Bespoke Interior Ateliers',
                    'description' => 'Custom spatial interiors, acoustic treatments, luxury modular kitchens, and curated Italian stone and woodwork.'
                ],
                [
                    'code' => '06 // PM',
                    'icon' => 'fa-clipboard-check',
                    'title' => 'Project Management & Consultancy',
                    'description' => 'Transparent digital budgeting, quality audit inspections, contractor orchestration, and seamless turnkey handovers.'
                ],
            ];
            @endphp

            @foreach($serviceItems as $index => $service)
            <div class="col-lg-4 col-md-6">
                <div class="service-card-motion reveal" data-tilt data-card-index="{{ $index }}">
                    <!-- Blueprint technical corner brackets -->
                    <div class="card-bracket top-l"></div>
                    <div class="card-bracket top-r"></div>
                    <div class="card-bracket btm-l"></div>
                    <div class="card-bracket btm-r"></div>

                    <div class="service-card-header">
                        <div class="service-icon-aura">
                            <i class="fas {{ $service['icon'] }}"></i>
                        </div>
                        <span class="service-tech-code">{{ $service['code'] }}</span>
                    </div>

                    <h4 class="service-title">{{ $service['title'] }}</h4>
                    <p class="service-text">{{ $service['description'] }}</p>

                    <div class="service-card-footer">
                        <a href="/services" class="service-link-motion">
                            <span>Discover Specifications</span>
                            <i class="fas fa-arrow-right-long link-arrow"></i>
                        </a>
                        <span class="service-badge-glow"></span>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</section>


{{-- ================= ARCHITECTURAL EXECUTION PROCESS (MOTION TIMELINE) ================= --}}
<section class="process-section section-padding position-relative" id="process">
    <div class="container position-relative">

        <div class="section-heading text-center">
            <div class="section-label-wrap justify-content-center reveal">
                <span class="blueprint-tag">HOW WE BUILD EXCELLENCE</span>
                <div class="blueprint-line-anim"></div>
            </div>
            <h2 class="section-title reveal">
                Our 4-Stage <span>Mastery Process</span>
            </h2>
            <p class="section-subtext reveal">
                From napkin sketches to handover, we orchestrate every milestone with transparent digital rigor.
            </p>
        </div>

        <div class="process-timeline-wrap mt-5">
            <!-- Animated connecting laser line -->
            <div class="timeline-laser-line" id="timelineLaserLine">
                <div class="laser-head"></div>
            </div>

            <div class="row g-4 position-relative">

                <!-- STEP 1 -->
                <div class="col-lg-3 col-md-6">
                    <div class="process-step-card reveal" data-step="1">
                        <div class="step-num-bubble">01</div>
                        <div class="step-icon-wrap">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4>Vision & Concept</h4>
                        <p>Site topology analysis, structural feasibility audits, and bespoke architectural concept moodboards.</p>
                        <div class="step-meta-tag">STAGE: DISCOVERY</div>
                    </div>
                </div>

                <!-- STEP 2 -->
                <div class="col-lg-3 col-md-6">
                    <div class="process-step-card reveal" data-step="2">
                        <div class="step-num-bubble">02</div>
                        <div class="step-icon-wrap">
                            <i class="fas fa-cube"></i>
                        </div>
                        <h4>3D BIM & Blueprints</h4>
                        <p>High-fidelity 3D modeling, MEP engineering integrations, structural calculations, and permit approvals.</p>
                        <div class="step-meta-tag">STAGE: ENGINEERING</div>
                    </div>
                </div>

                <!-- STEP 3 -->
                <div class="col-lg-3 col-md-6">
                    <div class="process-step-card reveal" data-step="3">
                        <div class="step-num-bubble">03</div>
                        <div class="step-icon-wrap">
                            <i class="fas fa-trowel-bricks"></i>
                        </div>
                        <h4>Precision Construction</h4>
                        <p>On-site execution with tested high-grade concrete, laser level surveying, and continuous QC milestones.</p>
                        <div class="step-meta-tag">STAGE: EXECUTION</div>
                    </div>
                </div>

                <!-- STEP 4 -->
                <div class="col-lg-3 col-md-6">
                    <div class="process-step-card reveal" data-step="4">
                        <div class="step-num-bubble">04</div>
                        <div class="step-icon-wrap">
                            <i class="fas fa-key"></i>
                        </div>
                        <h4>Handover & Legacy</h4>
                        <p>Full walkthrough audit, as-built documentation, structural warranty, and lifetime property care support.</p>
                        <div class="step-meta-tag">STAGE: COMPLETION</div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>


{{-- ================= FEATURED PROJECTS WITH MOTION REVEAL ================= --}}
<section class="projects-section section-padding position-relative" id="projects">
    <div class="container position-relative">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
            <div class="section-heading text-start mb-0">
                <div class="section-label-wrap reveal">
                    <span class="blueprint-tag">ARCHITECTURAL PORTFOLIO</span>
                    <div class="blueprint-line-anim"></div>
                </div>
                <h2 class="section-title reveal">
                    Featured <span>Masterpieces</span>
                </h2>
                <p class="section-subtext reveal">
                    Explore a curated selection of residential landmarks, commercial towers, and serene resort environments.
                </p>
            </div>

            <div class="project-filters-wrap reveal mt-3 mt-md-0">
                <button class="filter-btn active" data-filter="all">All Projects</button>
                <button class="filter-btn" data-filter="Residential">Residential</button>
                <button class="filter-btn" data-filter="Commercial">Commercial</button>
                <button class="filter-btn" data-filter="Interior Design">Interior</button>
            </div>
        </div>

        <div class="row g-4 mt-2" id="projectsGrid">

            @forelse($projects as $project)
            <div class="col-lg-4 col-md-6 project-item-col" data-category="{{ $project['category'] }}">
                <div class="project-card-motion reveal">
                    <div class="project-image-box">
                        <img src="{{ asset($project['image']) }}" alt="{{ $project['title'] }}" loading="lazy">
                        <!-- Holographic scanline sweep on hover -->
                        <div class="project-scanline"></div>
                        <div class="project-gradient-overlay"></div>
                    </div>

                    <div class="project-content-overlay">
                        <span class="project-category-badge">{{ $project['category'] }}</span>
                        <h4 class="project-title">{{ $project['title'] }}</h4>
                        <div class="project-link-row">
                            <span class="project-view-btn">
                                <span>Inspect Project</span>
                                <i class="fas fa-arrow-up-right-from-square ms-1"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Projects will be displayed here soon.</p>
            </div>
            @endforelse

        </div>

        <div class="text-center mt-5 reveal">
            <a href="/projects" class="btn btn-gold btn-luxury">
                <span class="btn-text">View All Case Studies</span>
                <span class="btn-icon"><i class="fas fa-arrow-right"></i></span>
                <span class="btn-shine"></span>
            </a>
        </div>

    </div>
</section>


{{-- ================= STATISTICS WITH LIVE GSAP COUNTERS ================= --}}
<section class="stats-section section-padding position-relative" id="stats">
    <!-- Ambient technical grid lines -->
    <div class="stats-ambient-grid"></div>

    <div class="container position-relative">
        <div class="row g-4 text-center justify-content-center">

            <!-- STAT 1 -->
            <div class="col-lg-3 col-md-6 col-6">
                <div class="stat-card-motion reveal">
                    <div class="stat-icon-wrapper">
                        <i class="fas fa-hourglass-half"></i>
                        <span class="stat-glow"></span>
                    </div>
                    <div class="stat-number-wrap">
                        <span class="counter" data-target="{{ $stats['experience'] ?? 15 }}">0</span>
                        <span class="stat-suffix">+</span>
                    </div>
                    <h5 class="stat-label">Years of Excellence</h5>
                    <p class="stat-subtext">Operating since 2009 with pristine compliance.</p>
                </div>
            </div>

            <!-- STAT 2 -->
            <div class="col-lg-3 col-md-6 col-6">
                <div class="stat-card-motion reveal">
                    <div class="stat-icon-wrapper">
                        <i class="fas fa-handshake-angle"></i>
                        <span class="stat-glow"></span>
                    </div>
                    <div class="stat-number-wrap">
                        <span class="counter" data-target="{{ $stats['clients'] ?? 200 }}">0</span>
                        <span class="stat-suffix">+</span>
                    </div>
                    <h5 class="stat-label">Delighted Clients</h5>
                    <p class="stat-subtext">High net-worth homeowners & corporate partners.</p>
                </div>
            </div>

            <!-- STAT 3 -->
            <div class="col-lg-3 col-md-6 col-6">
                <div class="stat-card-motion reveal">
                    <div class="stat-icon-wrapper">
                        <i class="fas fa-city"></i>
                        <span class="stat-glow"></span>
                    </div>
                    <div class="stat-number-wrap">
                        <span class="counter" data-target="{{ $stats['projects'] ?? 100 }}">0</span>
                        <span class="stat-suffix">+</span>
                    </div>
                    <h5 class="stat-label">Landmarks Delivered</h5>
                    <p class="stat-subtext">Spanning residential, retail & commercial zones.</p>
                </div>
            </div>

            <!-- STAT 4 -->
            <div class="col-lg-3 col-md-6 col-6">
                <div class="stat-card-motion reveal">
                    <div class="stat-icon-wrapper">
                        <i class="fas fa-shield-check"></i>
                        <span class="stat-glow"></span>
                    </div>
                    <div class="stat-number-wrap">
                        <span class="counter" data-target="99">0</span>
                        <span class="stat-suffix">.9%</span>
                    </div>
                    <h5 class="stat-label">Safety & Quality Score</h5>
                    <p class="stat-subtext">Zero compromised tolerances across audits.</p>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ================= CALL TO ACTION WITH MOTION GRAPHICS ================= --}}
<section class="cta-section position-relative" id="contact">
    <div class="cta-ambient-mesh"></div>
    <div class="cta-overlay"></div>

    <div class="container position-relative">
        <div class="cta-content-box text-center reveal">

            <div class="section-label-wrap justify-content-center mb-3">
                <span class="blueprint-tag text-gold">LET'S BUILD SOMETHING EXTRAORDINARY</span>
                <div class="blueprint-line-anim"></div>
            </div>

            <h2 class="cta-headline">
                Have a Prestigious Project in Mind?<br>
                <span class="gold-gradient-text">Let's Bring It Into Reality.</span>
            </h2>

            <p class="cta-subtext">
                Partner with our visionary architects, structural consultants, and project engineers
                to turn your spatial vision into an enduring architectural milestone.
            </p>

            <div class="cta-action-buttons mt-4">
                <a href="/contact" class="btn btn-gold btn-luxury btn-lg">
                    <span class="btn-text">Initiate Your Project Consultation</span>
                    <span class="btn-icon"><i class="fas fa-arrow-right"></i></span>
                    <span class="btn-shine"></span>
                </a>

                <a href="tel:+919876543210" class="btn btn-glass btn-lg">
                    <span class="btn-text"><i class="fas fa-phone-volume me-2 text-gold"></i> Speak With Principal Architect</span>
                </a>
            </div>

            <!-- Blueprint technical stamp footer in CTA -->
            <div class="cta-blueprint-stamp mt-5">
                <div class="stamp-chip"><i class="fas fa-lock text-gold me-1"></i> Strictly Confidential Consultation</div>
                <div class="stamp-chip"><i class="fas fa-file-contract text-gold me-1"></i> Transparent Fixed-Scope Bidding</div>
                <div class="stamp-chip"><i class="fas fa-clock text-gold me-1"></i> 24-Hour Proposal Turnaround</div>
            </div>

        </div>
    </div>
</section>

@endsection