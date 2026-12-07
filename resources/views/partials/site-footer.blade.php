<footer class="site-footer">
    <div class="container footer-main">
        <a class="brand footer-brand" href="{{ route('home') }}" aria-label="Masomo Smart home"><img class="brand-image" src="{{ asset('images/masomo-logo.png') }}" alt="Masomo Smart Online School"></a>
        <nav class="footer-nav" aria-label="Footer navigation"><a href="{{ route('home') }}">Home</a><a href="{{ route('academic-support') }}">Academic Support</a><a href="{{ route('skills') }}">Skills</a><a href="{{ route('swahili') }}">Swahili</a><a href="{{ route('about') }}">About</a></nav>
        <div class="social-links" aria-label="Social links"><a href="#" aria-label="Facebook">f</a><a href="#" aria-label="Instagram">◎</a><a href="#" aria-label="LinkedIn">in</a><a href="#" aria-label="YouTube">▶</a></div>
    </div>
    <div class="container footer-bottom"><span>© 2025 Masomo Smart Online School. All rights reserved.</span><div><a href="{{ Route::has('login') ? route('login') : '#' }}">Login</a><a href="{{ route('home') }}#learning-options">Grow</a><span>Built for Future</span></div></div>
</footer>
