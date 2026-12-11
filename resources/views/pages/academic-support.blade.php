<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => 'Academic Support'])
    <meta name="description" content="Personalised tutoring and academic support to help learners understand, improve and achieve their goals — at their own pace.">
</head>
<body class="site-shell academic-page">
    @include('partials.site-header')

    <main>
        <section class="academic-hero container" aria-labelledby="academic-title">
            <div class="academic-hero-copy">
                <span class="eyebrow eyebrow-light">Academic Support</span>
                <h1 id="academic-title">Academic Support That<br class="desktop-break"> Meets Learners Where They Are</h1>
                <p>Personalised tutoring and academic support to help learners understand, improve and achieve their goals — at their own pace.</p>
            </div>
            <div class="academic-hero-photo" role="img" aria-label="A learner studying at home with an online tutor"></div>
        </section>

        <section class="academic-section container" aria-labelledby="subjects-title">
            <div class="academic-section-heading"><div><span class="eyebrow">Support for every step</span><h2 id="subjects-title">Subjects we support</h2></div></div>
            <div class="subject-grid">
                <article class="subject-card"><span class="subject-icon icon-blue" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4h6v6M20 4l-9 9"/><path d="M18 13v5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h5"/></svg></span><h3>Mathematics</h3><p>Build problem-solving confidence</p></article>
                <article class="subject-card"><span class="subject-icon icon-green" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 1.8 3h10.4a2 2 0 0 0 1.8-3l-5-9V3"/><path d="M8 14h8M9 17h6"/></svg></span><h3>Science</h3><p>Explore. Understand. Excel.</p></article>
                <article class="subject-card"><span class="subject-icon icon-purple" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H20v18H7.5A2.5 2.5 0 0 0 5 22V4.5Z"/><path d="M5 18a2.5 2.5 0 0 1 2.5-2.5H20M9 7h7M9 10h6"/></svg></span><h3>English</h3><p>Improve reading, writing and communication</p></article>
                <article class="subject-card"><span class="subject-icon icon-lavender" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l2.5 1.5M9 2h6M12 2v3M19 6l1.5-1.5"/></svg></span><h3>Exam Preparation</h3><p>Prepare with confidence for your next big test</p></article>
                <article class="subject-card"><span class="subject-icon icon-lavender" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h9l4 4v14H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path d="M14 3v5h5M8 12h8M8 16h6"/><path d="m10 8 1-1 1 1"/></svg></span><h3>IGCSE</h3><p>Specialised support for IGCSE learners</p></article>
                <article class="subject-card"><span class="subject-icon icon-blue" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9V5l8-3 8 3v4M4 9h16M6 9v10m4-10v10m4-10v10m4-10v10M3 21h18M2 19h20"/><path d="M12 2v3"/></svg></span><h3>British Curriculum</h3><p>Aligned with UK standards and exam boards.</p></article>
                <article class="subject-card"><span class="subject-icon icon-blue" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V6l9-4 9 4v15M3 8h18M8 8v13m8-13v13M2 21h20"/><path d="M10 12h4M10 16h4"/></svg></span><h3>American Curriculum</h3><p>Support for US curriculum and SAT/ACT</p></article>
                <article class="subject-card"><span class="subject-icon icon-coral" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 4h8v7a4 4 0 0 1-8 0V4ZM6 5H4v3a4 4 0 0 0 4 4m10-7h2v3a4 4 0 0 1-4 4M12 15v5m-4 0h8"/></svg></span><h3>CBC</h3><p>Support for Kenya’s CBC curriculum</p></article>
            </div>
        </section>

        <section class="learning-modes-section" aria-labelledby="learning-modes-title">
            <div class="container">
                <div class="academic-section-heading"><div><span class="eyebrow">Flexible ways to learn</span><h2 id="learning-modes-title">Choose how you want to learn</h2></div></div>
                <div class="learning-mode-grid">
                    <article class="learning-mode-card">
                        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=640&q=85" alt="A tutor working one to one with a learner">
                        <div class="learning-mode-copy"><h3>1:1 Tutoring</h3><ul><li>Personalised attention</li><li>Flexible schedule</li><li>Faster progress</li></ul><a class="text-link" href="{{ config('contact.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">Learn more <span aria-hidden="true">→</span></a></div>
                    </article>
                    <article class="learning-mode-card">
                        <img src="https://images.unsplash.com/photo-1529390079861-591de354faf5?auto=format&fit=crop&w=640&q=85" alt="Learners studying together in a small group">
                        <div class="learning-mode-copy"><h3>Small Group Classes</h3><ul><li>Learn with peers</li><li>Interactive sessions</li><li>More affordable</li></ul><a class="text-link" href="{{ config('contact.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">Learn more <span aria-hidden="true">→</span></a></div>
                    </article>
                </div>
            </div>
        </section>

        <section class="academic-section container" aria-labelledby="academic-tutors-title">
            <div class="section-heading">
                <div><span class="eyebrow">Here to help you thrive</span><h2 id="academic-tutors-title">Meet Our Academic Tutors</h2><p>Experienced, Qualified, Passionate about your success.</p></div>
                <a class="text-link heading-link" href="{{ route('tutors') }}">View all tutors <span aria-hidden="true">→</span></a>
            </div>
            <div class="academic-tutor-grid">
                <article class="academic-tutor-card"><img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=crop&w=480&q=85" alt="Sarah Mwangi"><div><h3>Sarah Mwangi</h3><p>Mathematics</p><span>★★★★★ <small>Kenya / UK</small></span></div></article>
                <article class="academic-tutor-card"><img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=480&q=85" alt="Daniel Okello"><div><h3>Daniel Okello</h3><p>Science</p><span>★★★★★ <small>South Africa</small></span></div></article>
                <article class="academic-tutor-card"><img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=480&q=85" alt="Aisha Njoki"><div><h3>Aisha Njoki</h3><p>English</p><span>★★★★★ <small>Kenya</small></span></div></article>
                <article class="academic-tutor-card"><img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=480&q=85" alt="David Kimani"><div><h3>David Kimani</h3><p>Exam Preparation</p><span>★★★★★ <small>Kenya</small></span></div></article>
            </div>
        </section>

        <section class="academic-cta container">
            <div><span class="eyebrow eyebrow-light">Find the right support</span><h2>Let’s make learning feel possible.</h2><p>Tell us about your goals and we’ll help you find the right tutor.</p></div>
            <a class="button button-gold" href="{{ config('contact.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">Book a Free Trial <span aria-hidden="true">→</span></a>
        </section>
    </main>

    @include('partials.site-footer')
</body>
</html>
