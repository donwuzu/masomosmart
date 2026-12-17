<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => $title])
    <meta name="description" content="{{ $description }}">
</head>
<body class="site-shell skills-page">
    @include('partials.site-header')

    <main>
        <section class="skills-hero container" aria-labelledby="skills-title">
            <div class="skills-hero-copy">
                <span class="eyebrow">{{ $eyebrow }}</span>
                <h1 id="skills-title">{{ $title }}</h1>
                <p>{{ $description }}</p>
                <a class="button button-gold" href="#skills-programmes">Explore Programmes <span aria-hidden="true">→</span></a>
            </div>
            <div class="skills-hero-image" role="img" aria-label="A mentor guiding a group through a strategic planning session"></div>
        </section>

        <section class="skills-programmes container" id="skills-programmes" aria-labelledby="programmes-title">
            <div class="section-heading">
                <div><h2 id="programmes-title">Our Skills Programmes</h2></div>
            </div>
            <div class="skills-programme-grid">
                @foreach ($features as $programme)
                    <article class="skills-programme-card">
                        <div class="skills-programme-art skills-programme-art--{{ $programme['icon'] }}">
                            <span class="skills-programme-icon" aria-hidden="true">
                                @switch($programme['icon'])
                                    @case('finance')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M15 8.5c-.6-.7-1.5-1-2.7-1-1.5 0-2.5.8-2.5 1.9 0 2.9 5.1 1.3 5.1 4.2 0 1.2-1.1 2-2.8 2-1.1 0-2.2-.4-3-1.2M12 5.5v13"/></svg>
                                        @break
                                    @case('communication')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 11.5a7.5 7.5 0 0 1-8 7.5 8.8 8.8 0 0 1-3.4-.7L4 20l1.3-3.4A7.2 7.2 0 0 1 4 12c0-4.2 3.6-7.5 8-7.5s8 2.8 8 7Z"/><path d="M8 11h.01M12 11h.01M16 11h.01"/></svg>
                                        @break
                                    @case('entrepreneurship')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6m-5 3h4m-6-6.2a7 7 0 1 1 8 0c-.8.6-1 1.2-1 2.2h-6c0-1-.2-1.6-1-2.2Z"/><path d="M12 2v2m8 2-1.4 1.4M4 6l1.4 1.4"/></svg>
                                        @break
                                    @case('leadership')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"/><path d="m8.5 12-1 9 4.5-2.5 4.5 2.5-1-9M10 8h.01M14 8h.01"/></svg>
                                        @break
                                    @case('digital')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4m-5-9 3-3 2 2 3-4"/></svg>
                                        @break
                                    @case('speaking')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 11a7 7 0 0 0 14 0m-7 7v4m-4 0h8"/></svg>
                                        @break
                                @endswitch
                            </span>
                            <img src="{{ $programme['image'] }}" alt="" loading="lazy">
                        </div>
                        <h3>{{ $programme['title'] }}</h3>
                        <p>{{ $programme['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="skills-audience container" aria-labelledby="audience-title">
            <div class="skills-audience-copy">
                <h2 id="audience-title">Who is it for?</h2>
                <div class="skills-audience-grid">
                    @foreach ($audiences as $audience)
                        <article class="skills-audience-card">
                            <span class="skills-audience-icon" aria-hidden="true">
                                @switch($audience['icon'])
                                    @case('book')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 7v14M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21V5.5Z"/><path d="M4 17a2.5 2.5 0 0 1 2.5-2.5H20"/></svg>
                                        @break
                                    @case('spark')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 2.2 6.8L21 12l-6.8 2.2L12 21l-2.2-6.8L3 12l6.8-2.2L12 3Z"/><path d="m19 2 .7 2.3L22 5l-2.3.7L19 8l-.7-2.3L16 5l2.3-.7L19 2Z"/></svg>
                                        @break
                                    @case('graduate')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m2 9 10-5 10 5-10 5L2 9Z"/><path d="M6 11v5c3.5 3 8.5 3 12 0v-5M22 9v6"/></svg>
                                        @break
                                    @default
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V4h8v3M3 12h18m-11 0v2h4v-2"/></svg>
                                @endswitch
                            </span>
                            <h3>{{ $audience['title'] }}</h3>
                            <p>{{ $audience['detail'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
            <img class="skills-audience-image" src="{{ asset('images/online-learning-hero.jpg') }}" alt="A learner taking an online lesson with a tutor on a video call" loading="lazy">
        </section>

        @include('partials.learner-progress')

        <section class="skills-how-section" aria-labelledby="skills-how-title">
            <div class="container">
                <div class="section-heading"><div><h2 id="skills-how-title">How it works</h2></div></div>
                <ol class="skills-steps-grid">
                    @foreach ($steps as $index => $step)
                        <li class="skills-step-card">
                            <span class="skills-step-icon" aria-hidden="true">
                                @switch($index)
                                    @case(0)
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h10l4 4v14H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path d="M14 3v5h5M8 13h8m-8 4h5"/></svg>
                                        @break
                                    @case(1)
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1M16 5a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 4.6V20"/><path d="m15 9 1.5 1.5L20 7"/></svg>
                                        @break
                                    @case(2)
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 14.5 9.5 21 12l-6.5 2.5L12 21l-2.5-6.5L3 12l6.5-2.5L12 3Z"/><path d="m18 3 .7 1.8 1.8.7-1.8.7L18 8l-.7-1.8-1.8-.7 1.8-.7L18 3Z"/></svg>
                                        @break
                                    @default
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18m-7-7 7 7 7-7"/><path d="M5 5h14"/></svg>
                                @endswitch
                            </span>
                            <h3>{{ $index + 1 }}. {{ $step['title'] }}</h3>
                            <p>{{ $step['body'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        <section class="skills-benefits container" aria-labelledby="skills-benefits-title">
            <div class="section-heading"><div><h2 id="skills-benefits-title">Why Skills Matter</h2></div></div>
            <div class="skills-benefits-grid">
                @foreach ($benefits as $benefit)
                    <article class="skills-benefit">
                        <span class="skills-benefit-icon" aria-hidden="true">
                            @switch($benefit['icon'])
                                @case('confidence')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 2.2 5 5.3.5-4 3.5 1.2 5.2-4.7-2.8-4.7 2.8 1.2-5.2-4-3.5 5.3-.5L12 3Z"/><path d="m19 17 1 2 2 .5-2 1.5-.3 2-1.7-1-1.7 1-.3-2-2-1.5 2-.5 1-2Z"/></svg>
                                    @break
                                @case('career')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V4h8v3M3 12h18m-11 0v2h4v-2"/></svg>
                                    @break
                                @case('mindset')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v3m7-1-2 2m5 5h-3m-14 0H2m3-5L3 5"/><path d="M8 16a6 6 0 1 1 8 0c-.8.7-1 1.1-1 2h-6c0-.9-.2-1.3-1-2Zm2 5h4"/></svg>
                                    @break
                                @default
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 4 6v5c0 5 3.4 8.3 8 10 4.6-1.7 8-5 8-10V6l-8-3Z"/><path d="m8.5 12 2.2 2.2 4.8-5"/></svg>
                            @endswitch
                        </span>
                        <h3>{{ $benefit['title'] }}</h3>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="professional-support-section" aria-labelledby="professional-support-title">
            <div class="container">
                <div class="professional-support-heading">
                    <span class="eyebrow">Support for your next career move</span>
                    <h2 id="professional-support-title">Career and Professional Support</h2>
                    <p>Practical guidance for people choosing a direction, applying for opportunities or planning their next stage of growth.</p>
                </div>
                <div class="professional-support-grid">
                    <article class="professional-support-card">
                        <span class="professional-support-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5M10.5 7v7m-3.5-3.5h7"/></svg></span>
                        <h3>Career Pathways</h3>
                        <ul><li>Career assessment tests</li><li>Industry research guidance</li><li>Future job market trends</li><li>Mentorship programs</li></ul>
                    </article>
                    <article class="professional-support-card">
                        <span class="professional-support-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h9l4 4v14H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path d="M14 3v5h5M8 12h7M8 16h5m2 4 4.5-4.5 2 2L17 22h-2v-2Z"/></svg></span>
                        <h3>Application Support</h3>
                        <ul><li>College application assistance</li><li>Resume and CV writing</li><li>Interview preparation</li><li>Portfolio development</li></ul>
                    </article>
                    <article class="professional-support-card">
                        <span class="professional-support-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V4h8v3M3 12h18m-11 0v2h4v-2M8 18h8m-3-3 3 3-3 3"/></svg></span>
                        <h3>Job Transition</h3>
                        <ul><li>Job search strategies</li><li>Networking techniques</li><li>Professional branding</li><li>Internship opportunities</li></ul>
                    </article>
                    <article class="professional-support-card">
                        <span class="professional-support-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/><path d="m16 8 5-5m-4 0h4v4"/></svg></span>
                        <h3>Success Planning</h3>
                        <ul><li>Goal setting workshops</li><li>Long-term career planning</li><li>Skill gap analysis</li><li>Continuous learning strategies</li></ul>
                    </article>
                </div>
                <a class="button button-navy professional-support-cta" href="{{ config('contact.email_url') }}">Discuss professional support <span aria-hidden="true">→</span></a>
            </div>
        </section>

        <section class="skills-cta container" aria-labelledby="skills-cta-title">
            <div class="skills-cta-image" role="img" aria-label="A learner developing practical skills"></div>
            <div class="skills-cta-copy">
                <h2 id="skills-cta-title">{{ $ctaTitle }}</h2>
                <p>{{ $ctaDescription }}</p>
                <div class="skills-cta-actions">
                    <a class="button button-gold" href="#skills-programmes">Explore All Skill Programmes <span aria-hidden="true">→</span></a>
                    <a class="button button-outline" href="{{ route('contact', ['type' => 'trial']) }}" data-contact-trigger="trial" aria-controls="contact-panel" aria-haspopup="dialog" aria-expanded="false">Book a Free Trial <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>
    </main>

    @include('partials.site-footer')
</body>
</html>
