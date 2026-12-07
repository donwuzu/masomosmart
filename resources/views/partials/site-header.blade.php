<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="{{ route('home') }}" aria-label="Masomo Smart home">
            <img class="brand-image" src="{{ asset('images/masomo-logo.png') }}" alt="Masomo Smart Online School">
        </a>
        <button class="mobile-menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Open navigation menu">
            <svg class="menu-open-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            <svg class="menu-close-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
        </button>
        <nav class="primary-navigation" id="primary-navigation" aria-label="Main navigation">
            <a class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}">Home</a>
            <a class="nav-link {{ request()->routeIs('academic-support') ? 'is-active' : '' }}" href="{{ route('academic-support') }}">Academic Support</a>
            <a class="nav-link {{ request()->routeIs('skills') ? 'is-active' : '' }}" href="{{ route('skills') }}">Skills</a>
            <a class="nav-link {{ request()->routeIs('swahili') ? 'is-active' : '' }}" href="{{ route('swahili') }}">Swahili</a>
            <a class="nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}" href="{{ route('about') }}">About</a>
            <a class="button button-small button-gold nav-cta" href="{{ route('register') }}">Book Free Trial <span aria-hidden="true">↗</span></a>
        </nav>
    </div>
</header>
