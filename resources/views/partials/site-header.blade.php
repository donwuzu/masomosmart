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
            <a class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Home</a>
            <a class="nav-link {{ request()->routeIs('academic-support') ? 'is-active' : '' }}" href="{{ route('academic-support') }}" @if (request()->routeIs('academic-support')) aria-current="page" @endif>Academic Support</a>
            <a class="nav-link {{ request()->routeIs('skills') ? 'is-active' : '' }}" href="{{ route('skills') }}" @if (request()->routeIs('skills')) aria-current="page" @endif>Skills</a>
            <a class="nav-link {{ request()->routeIs('swahili') ? 'is-active' : '' }}" href="{{ route('swahili') }}" @if (request()->routeIs('swahili')) aria-current="page" @endif>Swahili</a>
            <a class="nav-link {{ request()->routeIs('german') ? 'is-active' : '' }}" href="{{ route('german') }}" @if (request()->routeIs('german')) aria-current="page" @endif>German</a>
            <a class="nav-link {{ request()->routeIs('french') ? 'is-active' : '' }}" href="{{ route('french') }}" @if (request()->routeIs('french')) aria-current="page" @endif>French</a>
            <a class="nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}" href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif>About</a>
            <a class="button button-small button-gold nav-cta" href="{{ config('contact.email_url') }}" data-contact-trigger="contact" aria-controls="contact-panel" aria-haspopup="dialog" aria-expanded="false">Contact Us <span aria-hidden="true">↗</span></a>
        </nav>
    </div>
</header>
