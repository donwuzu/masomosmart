<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'Learning beyond physical school spaces'])
    <meta name="description" content="We exist to offer learning experiences beyond physical school spaces by providing learners with quality, accessible, flexible, and engaging learning opportunities that empower them to become lifelong learners.">
</head>
<body class="site-shell">
    @include('partials.site-header')

    <main>
        <section class="hero container" aria-labelledby="hero-title">
            <div class="hero-copy">
                <span class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> Our purpose</span>
                <h1 class="hero-title" id="hero-title">Learn Better from Anywhere</h1>
                <p class="hero-purpose">We exist to offer learning experiences beyond physical school spaces by providing learners with quality, accessible, flexible, and engaging learning opportunities that empower them to become lifelong learners.</p>
                <div class="hero-actions">
                    <a class="button button-gold" href="{{ route('contact', ['type' => 'trial']) }}" data-contact-trigger="trial" aria-controls="contact-panel" aria-haspopup="dialog">Book a Free Trial <span aria-hidden="true">→</span></a>
                    <a class="button button-outline" href="#learning-options">Find Your Learning Option <span aria-hidden="true">↓</span></a>
                </div>
                <div class="hero-proof">
                    <div class="proof-avatars" aria-hidden="true">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=80&q=80" alt="">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=80&q=80" alt="">
                        <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=80&q=80" alt="">
                    </div>
                    <span><strong>Learners around the world</strong><br>learning with confidence</span>
                </div>
            </div>
            <div class="hero-image hero-carousel" data-hero-carousel role="region" aria-roledescription="carousel" aria-label="Masomo Smart learning experiences. Swipe to change slides, or touch and hold to pause." aria-live="off">
                <img class="hero-carousel-slide is-active" data-hero-slide src="{{ asset('images/online-learning-hero.jpg') }}" alt="A learner taking an online lesson with a tutor on a video call" fetchpriority="high">
                <img class="hero-carousel-slide" data-hero-slide src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1300&q=85" alt="A learner studying independently at home" aria-hidden="true" loading="lazy">
                <img class="hero-carousel-slide" data-hero-slide src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1300&q=85" alt="A learner using a computer for digital study" aria-hidden="true" loading="lazy">
                <img class="hero-carousel-slide" data-hero-slide src="https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=1300&q=85" alt="Learners collaborating and sharing ideas" aria-hidden="true" loading="lazy">
                <div class="hero-image-shade"></div>
                <div class="hero-note"><span class="hero-note-icon" aria-hidden="true">✦</span><span><strong>Your goals, your pace</strong><small>Learning made personal</small></span></div>
                <span class="hero-swipe-hint" aria-hidden="true">Swipe to change <span>·</span> hold to pause</span>
            </div>
            <span class="hero-decoration" aria-hidden="true">✳</span>
        </section>

        <section class="stats container" aria-label="Masomo at a glance">
            <div class="stat-item"><strong>500<span>+</span></strong><span>Learners</span></div>
            <div class="stat-item"><strong>50<span>+</span></strong><span>Tutors</span></div>
            <div class="stat-world">
                <span class="globe-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg></span>
                <span><strong>Learners Worldwide</strong><small>One connected learning community</small></span>
            </div>
        </section>

        <section class="home-benefits-section" aria-labelledby="home-benefits-title">
            <div class="container">
                <div class="section-heading">
                    <div><span class="eyebrow">Learning that works for you</span><h2 id="home-benefits-title">Summarized Features &amp; Benefits</h2></div>
                </div>
                <ul class="home-benefit-grid">
                    <li class="home-benefit-card"><span aria-hidden="true">✓</span><h3>Flexible &amp; Convenient Schedule</h3></li>
                    <li class="home-benefit-card"><span aria-hidden="true">✓</span><h3>Teacher-led Individualized Instruction</h3></li>
                    <li class="home-benefit-card"><span aria-hidden="true">✓</span><h3>College Preparatory Curriculum</h3></li>
                    <li class="home-benefit-card"><span aria-hidden="true">✓</span><h3>Affordable Monthly Payment Plan</h3></li>
                    <li class="home-benefit-card"><span aria-hidden="true">✓</span><h3>Enroll Anytime Throughout the Year</h3></li>
                    <li class="home-benefit-card"><span aria-hidden="true">✓</span><h3>Support via Email, Phone, and/or Video</h3></li>
                    <li class="home-benefit-card"><span aria-hidden="true">✓</span><h3>Summer School/Credit Recovery Courses</h3></li>
                    <li class="home-benefit-card"><span aria-hidden="true">✓</span><h3>College and Career Counseling</h3></li>
                </ul>
            </div>
        </section>

        <section class="section container" id="learning-options" aria-labelledby="options-title">
            <div class="section-heading">
                <div><span class="eyebrow">Find your path</span><h2 id="options-title">What are you looking for?</h2><p>Choose a learning goal and we’ll help you find the right programme.</p></div>
                <a class="text-link heading-link" href="{{ route('academic-support') }}">Explore all programmes <span aria-hidden="true">→</span></a>
            </div>
            <div class="program-grid">
                <a class="program-card card-blue" href="{{ route('academic-support') }}">
                    <img class="program-photo program-photo-image" src="{{ asset('images/skills/leadership.jpeg') }}" alt="Learners learning Swahili online">
                    <div class="program-content"><span class="program-icon" aria-hidden="true">01</span><h3>Academic Support</h3><p>Tutoring, exam preparation and help with schoolwork.</p><span class="text-link">Explore <span aria-hidden="true">→</span></span></div>
                </a>
                <a class="program-card card-mint" href="{{ route('homeschooling') }}">
                    <div class="program-photo photo-home" role="img" aria-label="A learner studying at home"></div>
                    <div class="program-content"><span class="program-icon" aria-hidden="true">02</span><h3>Homeschooling</h3><p>Flexible online learning shaped around your family.</p><span class="text-link">Explore <span aria-hidden="true">→</span></span></div>
                </a>
                <a class="program-card card-lilac" href="{{ route('skills') }}">
                    <div class="program-photo photo-skills" role="img" aria-label="A learner developing practical skills online"></div>
                    <div class="program-content"><span class="program-icon" aria-hidden="true">03</span><h3>Skills Development</h3><p>Build practical skills for life, school and work.</p><span class="text-link">Explore <span aria-hidden="true">→</span></span></div>
                </a>
                <a class="program-card card-peach" href="{{ route('swahili') }}">
                    <img class="program-photo program-photo-image" src="{{ asset('images/courses/swahili.jpeg') }}" alt="Learners learning Swahili online">
                    <div class="program-content"><span class="program-icon" aria-hidden="true">04</span><h3>Learn Swahili</h3><p>Practise everyday conversation and connect with East Africa.</p><span class="text-link">Explore <span aria-hidden="true">→</span></span></div>
                </a>
                <a class="program-card card-blue" href="{{ route('german') }}">
                    <img class="program-photo program-photo-image" src="{{ asset('images/skills/digital.jpeg') }}" alt="Learners learning German online">
                    <div class="program-content"><span class="program-icon" aria-hidden="true">05</span><h3>Learn German</h3><p>Build useful German for travel, work, study and daily life.</p><span class="text-link">Explore <span aria-hidden="true">→</span></span></div>
                </a>
                <a class="program-card card-mint" href="{{ route('french') }}">
                    <div class="program-photo photo-french" role="img" aria-label="A learner practising French online"></div>
                    <div class="program-content"><span class="program-icon" aria-hidden="true">06</span><h3>Learn French</h3><p>Grow your French through guided conversation and practice.</p><span class="text-link">Explore <span aria-hidden="true">→</span></span></div>
                </a>
            </div>
        </section>

        <!-- <section class="section testimonials-section" aria-labelledby="stories-title">
            <div class="container">
                <div class="section-heading">
                    <div><span class="eyebrow">Kind words, real outcomes</span><h2 id="stories-title">Real people. Real progress.</h2><p>What learners and parents say about their experience.</p></div>
                    <div class="review-score"><span class="stars" aria-label="5 out of 5 stars">★★★★★</span><strong>5.0</strong><small>from our learning community</small></div>
                </div>
                <div class="testimonial-grid">
                    <article class="testimonial-card"><span class="quote-mark" aria-hidden="true">“</span><blockquote>Masomo helped my daughter improve her grades and confidence. Her tutor makes each lesson feel encouraging.</blockquote><div class="person"><img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=96&q=80" alt=""><span><strong>Grace Mwangi</strong><small>Parent, Kenya</small></span><span class="verified" aria-label="Verified learner">✓</span></div></article>
                    <article class="testimonial-card"><span class="quote-mark" aria-hidden="true">“</span><blockquote>The flexible schedule means I can keep learning while managing my other commitments.</blockquote><div class="person"><img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=96&q=80" alt=""><span><strong>James O’Diano</strong><small>University student, UK</small></span><span class="verified" aria-label="Verified learner">✓</span></div></article>
                    <article class="testimonial-card"><span class="quote-mark" aria-hidden="true">“</span><blockquote>My Swahili tutor is patient and encouraging. I’m more comfortable speaking with my family.</blockquote><div class="person"><img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=96&q=80" alt=""><span><strong>Sarah Collins</strong><small>Language learner, USA</small></span><span class="verified" aria-label="Verified learner">✓</span></div></article>
                </div>
            </div>
        </section> -->

        <section class="section how-section" aria-labelledby="how-title">
            <div class="container">
                <div class="section-heading"><div><span class="eyebrow">Simple from the start</span><h2 id="how-title">How it works</h2></div></div>
                <ol class="steps-grid">
                    <li class="step"><span class="step-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H7l-4 2 1.5-4A7.5 7.5 0 1 1 20 11.5Z"/><path d="M8 11h.01M12 11h.01M16 11h.01"/></svg></span><div><h3>Tell us what you need</h3><p>Share your learning goals and the subjects or skills you’d like help with.</p></div></li>
                    <li class="step"><span class="step-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h3m-3 3h6"/><circle cx="18" cy="17" r="3"/><path d="M18 15.5V17l1 1"/></svg></span><div><h3>Create your schedule</h3><p>Together, we’ll create a flexible timetable around your availability and arrange a free trial session.</p></div></li>
                    <li class="step"><span class="step-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="13" height="14" rx="2"/><path d="m16 10 5-3v10l-5-3"/><path d="M7 9h5m-5 4h3"/></svg></span><div><h3>Start learning</h3><p>Join a live online one-to-one class or a group session—choose the format that suits you best.</p></div></li>
                </ol>
            </div>
        </section>

        <section class="container final-cta" id="trial">
            <div class="cta-photo" role="img" aria-label="A learner ready for an online lesson"></div>
            <div class="cta-copy"><span class="eyebrow eyebrow-light">Your next chapter starts here</span><h2>Ready to start your learning journey?</h2><p>Choose a programme and make a plan for your first lesson.</p><a class="button button-gold" href="{{ route('contact', ['type' => 'trial']) }}" data-contact-trigger="trial" aria-controls="contact-panel" aria-haspopup="dialog">Book a Free Trial <span aria-hidden="true">→</span></a></div>
            <span class="cta-spark" aria-hidden="true">✳</span>
        </section>

        <section class="section testimonials-section swahili-home-testimonials" aria-labelledby="swahili-stories-title">
            <div class="container">
                <div class="section-heading">
                    <div><span class="eyebrow">Learner feedback</span><h2 id="swahili-stories-title">Real stories. Real progress.</h2><p>What our learners say.</p></div>
                </div>
                <div class="testimonial-grid">
                    @foreach ($testimonials as $story)
                        <article class="testimonial-card">
                            <span class="quote-mark" aria-hidden="true">“</span>
                            <blockquote>{{ $story['quote'] }}</blockquote>
                            <div class="person">
                                <img src="{{ $story['image'] }}" alt="" loading="lazy">
                                <span><strong>{{ $story['name'] }}</strong><small>@include('partials.country-flag', ['countryCode' => $story['country_code']]){{ $story['location'] }}</small></span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    @include('partials.site-footer')
</body>
</html>
