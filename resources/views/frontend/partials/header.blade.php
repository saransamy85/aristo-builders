<header class="main-header">
    <nav class="navbar navbar-expand-lg container">

        <a class="navbar-brand brand-logo" href="/">
            <span class="logo-symbol">A</span>
            <span>
                ARISTO
                <small>BUILDERS</small>
            </span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="/about">About</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('service*') ? 'active' : '' }}" href="/service">Services</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('project*') ? 'active' : '' }}" href="/project">Projects</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('real-estate*') ? 'active' : '' }}" href="/project">Real Estate</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('contact*') ? 'active' : '' }}" href="/contact">Contact</a></li>

                <li class="nav-item ms-lg-3">
                    <a href="/contact" class="btn btn-gold btn-luxury header-cta">
                        <span class="btn-text">Get a Quote</span>
                        <span class="btn-icon"><i class="fas fa-arrow-up-right-from-square"></i></span>
                        <span class="btn-shine"></span>
                    </a>
                </li>

            </ul>
        </div>
    </nav>
</header>
