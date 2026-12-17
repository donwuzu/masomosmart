@unless (request()->routeIs('home'))
    <section class="youtube-feature" aria-labelledby="youtube-feature-title">
        <div class="container youtube-feature-inner">
            <div class="youtube-feature-copy">
                <span class="eyebrow">Masomo Smart on YouTube</span>
                <h2 id="youtube-feature-title">Learn with us, wherever you are.</h2>
                <p>Watch practical lessons and learning videos from Masomo Smart Online School.</p>
                <a class="text-link youtube-channel-link" href="https://www.youtube.com/@MasomoSmartOnlineSchool" target="_blank" rel="noopener noreferrer">Visit our YouTube channel <span aria-hidden="true">↗</span></a>
            </div>
            <div class="youtube-feature-video">
                <iframe src="https://www.youtube-nocookie.com/embed/da9IxZXXlEo?rel=0" title="Swahili Etiquette Words — Masomo Smart Online School" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            </div>
        </div>
    </section>
@endunless

<footer class="site-footer">
    <div class="container footer-main">
        <a class="brand footer-brand" href="{{ route('home') }}" aria-label="Masomo Smart home">
            <img class="brand-image" src="{{ asset('images/masomo-logo.png') }}" alt="Masomo Smart Online School">
        </a>

        <nav class="footer-nav" aria-label="Footer navigation">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('academic-support') }}">Academic Support</a>
            <a href="{{ route('skills') }}">Skills</a>
            <a href="{{ route('swahili') }}">Swahili</a>
            <a href="{{ route('german') }}">German</a>
            <a href="{{ route('french') }}">French</a>
            <a href="{{ route('about') }}">About</a>
        </nav>

        <div class="social-links" aria-label="Social links">
            <a href="#" aria-label="Facebook">f</a>
            <a href="#" aria-label="Instagram">◎</a>
            <a href="#" aria-label="LinkedIn">in</a>
            <a href="#" aria-label="YouTube">▶</a>
        </div>
    </div>

    <div class="container footer-contact" aria-label="Contact Masomo Smart">
        <strong>Questions about a free trial or enrolment?</strong>
        <a href="{{ config('contact.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">WhatsApp: {{ config('contact.phone') }}</a>
        <a href="tel:+254700232184">Call: {{ config('contact.phone') }}</a>
        <a href="{{ config('contact.email_url') }}">Email: {{ config('contact.email') }}</a>
    </div>

    @unless (request()->routeIs('contact'))
        @include('partials.contact-panel')
    @endunless

    <div class="container footer-bottom">
        <span>© {{ now()->year }} Automation Eye Limited. All rights reserved.</span>
        <div>
            <a href="{{ Route::has('login') ? route('login') : '#' }}">Login</a>
            <a href="{{ route('home') }}#learning-options">Explore programmes</a>
            <span>Learn. Grow. Build your future.</span>
        </div>
    </div>
</footer>
