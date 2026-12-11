<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => 'Better learning. Anywhere.'])
    <meta name="description" content="Personalised online education that helps learners understand more, build confidence and develop skills for the future.">
</head>
<body class="site-shell">
    @include('partials.site-header')

    <main>
        <section class="hero container" aria-labelledby="hero-title">
            <div class="hero-copy">
                <span class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> Learning that fits your life</span>
                <h1 id="hero-title">Better learning.<br><span>Anywhere.</span></h1>
                <p>Personalised online education that helps learners understand more, build confidence and develop skills for the future.</p>
                <div class="hero-actions">
                    <a class="button button-gold" href="{{ config('contact.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">Book a Free Trial <span aria-hidden="true">→</span></a>
                    <a class="button button-outline" href="#learning-options">Find Your Learning Option <span aria-hidden="true">↓</span></a>
                </div>
                <div class="hero-proof"><div class="proof-avatars" aria-hidden="true"><img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=80&q=80" alt=""><img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=80&q=80" alt=""><img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=80&q=80" alt=""></div><span><strong>Learners around the world</strong><br>learning with confidence</span></div>
            </div>
            <div class="hero-image" role="img" aria-label="A student enjoying an online lesson at home">
                <div class="hero-image-shade"></div>
                <div class="hero-note"><span class="hero-note-icon">✦</span><span><strong>Your goals, your pace</strong><small>Learning made personal</small></span></div>
            </div>
            <div class="hero-decoration" aria-hidden="true">✳</div>
        </section>

        <section class="stats container" aria-label="Masomo at a glance">
            <div class="stat-item"><strong>500<span>+</span></strong><span>Learners</span></div>
            <div class="stat-item"><strong>50<span>+</span></strong><span>Tutors</span></div>
            <div class="stat-world"><span class="globe-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg></span><span><strong>Learners Worldwide</strong><small>One connected learning community</small></span></div>
        </section>

        <section class="section container" id="learning-options" aria-labelledby="options-title">
            <div class="section-heading">
                <div><span class="eyebrow">Find your path</span><h2 id="options-title">What are you looking for?</h2><p>Choose your learning goal and we’ll help you find the right programme.</p></div>
                <a class="text-link heading-link" href="{{ route('academic-support') }}">Explore all programmes <span aria-hidden="true">→</span></a>
            </div>
            <div class="program-grid">
                <a class="program-card card-blue" href="{{ route('academic-support') }}">
                    <div class="program-photo photo-support" role="img" aria-label="A tutor helping a learner with schoolwork"></div>
                    <div class="program-content"><span class="program-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21V5.5Z"/><path d="M4 17a2.5 2.5 0 0 1 2.5-2.5H20M8 7h8M8 10h6"/></svg></span><h3>Academic Support</h3><p>Tutoring, exam prep, homework help and more.</p><span class="text-link">Explore <span aria-hidden="true">↗</span></span></div>
                </a>
                <a class="program-card card-mint" href="{{ route('homeschooling') }}">
                    <div class="program-photo photo-home" role="img" aria-label="A learner studying at home"></div>
                    <div class="program-content"><span class="program-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V10Z"/><path d="M9 21v-7h6v7M8 10h.01M16 10h.01"/></svg></span><h3>Homeschooling</h3><p>Flexible online learning for your family.</p><span class="text-link">Explore <span aria-hidden="true">↗</span></span></div>
                </a>
                <a class="program-card card-lilac" href="{{ route('skills') }}">
                    <div class="program-photo photo-skills" role="img" aria-label="A student learning new skills online"></div>
                    <div class="program-content"><span class="program-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 3 3.5 7.5 12 12l8.5-4.5L12 3Z"/><path d="M5 10v5.5c4.5 3.5 9.5 3.5 14 0V10M20.5 8v7"/></svg></span><h3>Skills Development</h3><p>Build future-ready skills for life and work.</p><span class="text-link">Explore <span aria-hidden="true">↗</span></span></div>
                </a>
                <a class="program-card card-peach" href="{{ route('swahili') }}">
                    <div class="program-photo photo-swahili" role="img" aria-label="A learner practising a new language"></div>
                    <div class="program-content"><span class="program-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 5h11M9.5 3v2m-3 0c.5 4-1 7-4 9m2-6c1 2 2.5 4 5 5M13 20l4-11 4 11M14.5 16h5"/></svg></span><h3>Learn Swahili</h3><p>Speak the language. Connect with the world.</p><span class="text-link">Explore <span aria-hidden="true">↗</span></span></div>
                </a>
            </div>
        </section>

        <section class="section testimonials-section" aria-labelledby="stories-title">
            <div class="container">
                <div class="section-heading">
                    <div><span class="eyebrow">Kind words, real outcomes</span><h2 id="stories-title">Real people. Real progress.</h2><p>What our learners and parents say.</p></div>
                    <div class="review-score"><span class="stars" aria-label="5 out of 5 stars">★★★★★</span><strong>5.0</strong><small>from our learning community</small></div>
                </div>
                <div class="testimonial-grid">
                    <article class="testimonial-card"><div class="quote-mark" aria-hidden="true">“</div><blockquote>Masomo helped my daughter improve her grades and confidence in just a few weeks. The tutors are amazing!</blockquote><div class="person"><img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=96&q=80" alt=""><span><strong>Grace Mwangi</strong><small>Parent, Kenya</small></span><span class="verified" aria-label="Verified learner">✓</span></div></article>
                    <article class="testimonial-card"><div class="quote-mark" aria-hidden="true">“</div><blockquote>The flexibility and quality of teaching is outstanding. I can study from anywhere in the world.</blockquote><div class="person"><img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=96&q=80" alt=""><span><strong>James O’Diano</strong><small>University Student, UK</small></span><span class="verified" aria-label="Verified learner">✓</span></div></article>
                    <article class="testimonial-card"><div class="quote-mark" aria-hidden="true">“</div><blockquote>Learning Swahili with Masomo has been such a great experience. My tutor is patient and encouraging.</blockquote><div class="person"><img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=96&q=80" alt=""><span><strong>Sarah Collins</strong><small>Student, USA</small></span><span class="verified" aria-label="Verified learner">✓</span></div></article>
                </div>
            </div>
        </section>

        <section class="section container" id="tutors" aria-labelledby="tutors-title">
            <div class="section-heading">
                <div><span class="eyebrow">Meet your learning partners</span><h2 id="tutors-title">Meet some of our tutors</h2><p>Friendly experts, ready to help you move forward.</p></div>
                <a class="text-link heading-link" href="{{ route('tutors') }}">View all tutors <span aria-hidden="true">→</span></a>
            </div>
            <div class="tutor-grid">
                <article class="tutor-card"><img class="tutor-photo" src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=480&q=85" alt="Sarah Mwangi, Mathematics tutor"><div class="tutor-details"><h3>Sarah Mwangi</h3><p>Mathematics</p><span class="rating"><span aria-hidden="true">★</span> 5.0 <small>(120+ lessons)</small></span><small class="tutor-location">Kenya / UK</small></div></article>
                <article class="tutor-card"><img class="tutor-photo" src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=480&q=85" alt="Daniel Okello, Physics and Chemistry tutor"><div class="tutor-details"><h3>Daniel Okello</h3><p>Physics &amp; Chemistry</p><span class="rating"><span aria-hidden="true">★</span> 5.0 <small>(90+ lessons)</small></span><small class="tutor-location">South Africa</small></div></article>
                <article class="tutor-card"><img class="tutor-photo" src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=crop&w=480&q=85" alt="Aisha Njoki, English and ESL tutor"><div class="tutor-details"><h3>Aisha Njoki</h3><p>English &amp; ESL</p><span class="rating"><span aria-hidden="true">★</span> 5.0 <small>(80+ lessons)</small></span><small class="tutor-location">Kenya</small></div></article>
                <article class="tutor-card"><img class="tutor-photo" src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=480&q=85" alt="David Kimani, Computer Science tutor"><div class="tutor-details"><h3>David Kimani</h3><p>Computer Science</p><span class="rating"><span aria-hidden="true">★</span> 5.0 <small>(90+ lessons)</small></span><small class="tutor-location">Kenya</small></div></article>
            </div>
        </section>

        <section class="section how-section" aria-labelledby="how-title">
            <div class="container">
                <div class="section-heading"><div><span class="eyebrow">Simple from the start</span><h2 id="how-title">How it works</h2></div></div>
                <ol class="steps-grid">
                    <li class="step"><span class="step-number">01</span><div><h3>Tell us your needs</h3><p>Share your learning goals and what you’d like help with.</p></div></li>
                    <li class="step"><span class="step-number">02</span><div><h3>Get matched</h3><p>We’ll connect you with the right tutor and programme.</p></div></li>
                    <li class="step"><span class="step-number">03</span><div><h3>Book a trial</h3><p>Meet your tutor and see how learning together feels.</p></div></li>
                    <li class="step"><span class="step-number">04</span><div><h3>Start learning</h3><p>Build skills and confidence, one lesson at a time.</p></div></li>
                </ol>
            </div>
        </section>

        <section class="container final-cta" id="trial">
            <div class="cta-photo" role="img" aria-label="A learner ready for an online lesson"></div>
            <div class="cta-copy"><span class="eyebrow eyebrow-light">Your next chapter starts here</span><h2>Ready to start your learning journey?</h2><p>Join 500+ learners worldwide discovering what’s possible.</p><a class="button button-gold" href="{{ config('contact.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">Book a Free Trial <span aria-hidden="true">→</span></a></div>
            <span class="cta-spark" aria-hidden="true">✳</span>
        </section>
    </main>

    @include('partials.site-footer')
</body>
</html>
