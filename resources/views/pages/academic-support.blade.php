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
                <article class="subject-card"><span class="subject-icon icon-blue" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 6h5M9.5 3.5v5M15 5l4 4m0-4-4 4M15 15h5m-2.5-2.5v5M6 16h6m-3-3v6"/></svg></span><h3>Mathematics</h3><p>Build problem-solving confidence</p></article>
                <article class="subject-card"><span class="subject-icon icon-green" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 1.8 3h10.4a2 2 0 0 0 1.8-3l-5-9V3"/><path d="M8 14h8M9 17h6"/></svg></span><h3>Science</h3><p>Explore. Understand. Excel.</p></article>
                <article class="subject-card"><span class="subject-icon icon-purple" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H20v18H7.5A2.5 2.5 0 0 0 5 22V4.5Z"/><path d="M5 18a2.5 2.5 0 0 1 2.5-2.5H20M9 7h7M9 10h6"/></svg></span><h3>English</h3><p>Improve reading, writing and communication</p></article>
                <article class="subject-card"><span class="subject-icon icon-lavender" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l2.5 1.5M9 2h6M12 2v3M19 6l1.5-1.5"/></svg></span><h3>Exam Preparation</h3><p>Prepare with confidence for your next big test</p></article>
                <article class="subject-card"><span class="subject-icon icon-lavender" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h9l4 4v14H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path d="M14 3v5h5M8 12h8M8 16h6"/><path d="m10 8 1-1 1 1"/></svg></span><h3>IGCSE</h3><p>Specialised support for IGCSE learners</p></article>
                <article class="subject-card"><span class="subject-icon icon-blue" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9V5l8-3 8 3v4M4 9h16M6 9v10m4-10v10m4-10v10m4-10v10M3 21h18M2 19h20"/><path d="M12 2v3"/></svg></span><h3>British Curriculum</h3><p>Aligned with UK standards and exam boards.</p></article>
                <article class="subject-card"><span class="subject-icon icon-blue" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V6l9-4 9 4v15M3 8h18M8 8v13m8-13v13M2 21h20"/><path d="M10 12h4M10 16h4"/></svg></span><h3>American Curriculum</h3><p>Support for US curriculum and SAT/ACT</p></article>
                <article class="subject-card"><span class="subject-icon icon-coral" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 4h8v7a4 4 0 0 1-8 0V4ZM6 5H4v3a4 4 0 0 0 4 4m10-7h2v3a4 4 0 0 1-4 4M12 15v5m-4 0h8"/></svg></span><h3>CBC</h3><p>Support for Kenya’s CBC curriculum</p></article>
            </div>
        </section>

        <section class="career-counselling-section container" aria-labelledby="career-counselling-title">
            <article class="career-counselling-card">
                <span class="career-counselling-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/><path d="m14.8 9.2 5.5-5.5M17 3.7h3.3V7"/></svg></span>
                <div class="career-counselling-copy">
                    <span class="eyebrow">Planning for college</span>
                    <h2 id="career-counselling-title">Career Counselling</h2>
                    <p>Guidance for students preparing to join college: explore course options, connect interests with possible career paths, and plan next steps with confidence.</p>
                </div>
                <a class="button button-navy" href="{{ config('contact.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">Ask about counselling <span aria-hidden="true">→</span></a>
            </article>
        </section>

        <section class="academic-section academic-languages container" aria-labelledby="languages-title">
            <div class="academic-section-heading"><div><span class="eyebrow">Language learning</span><h2 id="languages-title">Languages we teach</h2></div></div>
            <div class="subject-grid language-grid">
                <a class="subject-card language-card" href="{{ route('swahili') }}">
                    <span class="subject-icon icon-green" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21V5.5Z"/><path d="M4 17a2.5 2.5 0 0 1 2.5-2.5H20M8 7h7M8 10h5"/></svg></span>
                    <h3>Swahili</h3><p>Build practical conversation skills and connect with East Africa.</p>
                </a>
                <a class="subject-card language-card" href="{{ route('french') }}">
                    <span class="subject-icon icon-purple" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21V5.5Z"/><path d="M4 17a2.5 2.5 0 0 1 2.5-2.5H20M8 7h7M8 10h5"/><path d="m17 5 1 1m-2 2 1 1"/></svg></span>
                    <h3>French</h3><p>Grow your vocabulary, pronunciation and everyday fluency.</p>
                </a>
                <a class="subject-card language-card" href="{{ route('german') }}">
                    <span class="subject-icon icon-blue" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/></svg></span>
                    <h3>German</h3><p>Learn useful German for study, work and daily life.</p>
                </a>
                 <a class="subject-card language-card" >
                    <span class="subject-icon icon-blue" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/></svg></span>
                    <h3>English</h3><p>Build your grammar, vocabulary and communication skills.</p>
                </a>
            </div>
        </section>

        @include('partials.learner-progress')

        <section class="learning-modes-section" aria-labelledby="learning-modes-title">
            <div class="container">
                <div class="academic-section-heading"><div><span class="eyebrow">Flexible ways to learn</span><h2 id="learning-modes-title">Choose how you want to learn</h2></div></div>
                <div class="learning-mode-grid">
                    <article class="learning-mode-card">
                        <img src="{{ asset('images/online-learning-hero.jpg') }}" alt="A learner taking an online lesson with a tutor on a video call">
                        <div class="learning-mode-copy"><h3>1:1 Tutoring</h3><ul><li>Personalised attention</li><li>Flexible schedule</li><li>Faster progress</li></ul><a class="text-link" href="{{ config('contact.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">Learn more <span aria-hidden="true">→</span></a></div>
                    </article>
                    <article class="learning-mode-card">
                        <img src="https://images.unsplash.com/photo-1529390079861-591de354faf5?auto=format&fit=crop&w=640&q=85" alt="Learners studying together in a small group">
                        <div class="learning-mode-copy"><h3>Small Group Classes</h3><ul><li>Learn with peers</li><li>Interactive sessions</li><li>More affordable</li></ul><a class="text-link" href="{{ config('contact.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">Learn more <span aria-hidden="true">→</span></a></div>
                    </article>
                </div>
            </div>
        </section>

        <!-- <section class="academic-section container" aria-labelledby="academic-tutors-title">
            <div class="section-heading">
                <div><span class="eyebrow">Here to help you thrive</span><h2 id="academic-tutors-title">Meet Our Academic Tutors</h2><p>Experienced, Qualified, Passionate about your success.</p></div>
                <a class="text-link heading-link" href="{{ route('tutors') }}">View all tutors <span aria-hidden="true">→</span></a>
            </div>
            <div class="academic-tutor-grid">
                <article class="academic-tutor-card"><img src="{{ asset('images/tutors/ann.jpeg') }}" alt="Ann"><div><h3>Ann</h3><p>Swahili, English, Mathematics &amp; Social Studies</p><details class="academic-tutor-bio"><summary>Read Ann’s bio</summary><p>With a Bachelor's degree in Education Arts specializing in special needs, my passion for inclusivity knows no bounds. A native Swahili speaker, I weave cultural richness into my lessons. I teach Swahili, English, Mathematics, and Social Studies, with specialized training to provide tailored support for learners with special needs.</p></details></div></article>
                <article class="academic-tutor-card"><img src="{{ asset('images/tutors/jean.jpeg') }}" alt="Jean"><div><h3>Jean</h3><p>Special Needs Education, English &amp; Mathematics</p><details class="academic-tutor-bio"><summary>Read Jean’s bio</summary><p>I am a trained educator with a Bachelor of Education Arts in Special Needs Education, specialising in Emotional and Behavioural Disorders (EBD). I am professionally trained in Geography and Kiswahili and have a passion for creating engaging, inclusive and learner-centred educational experiences. I currently teach English and Mathematics to early-years learners, using interactive and age-appropriate approaches to support their learning and development. I believe in nurturing curiosity, building confidence and recognising the unique abilities of every learner. I am committed to continuous professional growth and creating a positive learning environment where every child feels supported and encouraged to thrive.</p></details></div></article>
                <article class="academic-tutor-card"><img src="{{ asset('images/tutors/carol.jpeg') }}" alt="Carol"><div><h3>Carol</h3><p>Mathematics, Physics &amp; Engineering</p><details class="academic-tutor-bio"><summary>Read Carol’s bio</summary><p>I am a dedicated Mathematics, Physics, and Engineering tutor with a strong academic and professional background in Automotive Engineering and technical education. I specialize in helping high school students develop a solid understanding of mathematical and scientific concepts through clear explanations, practical examples, and structured problem-solving approaches. My teaching approach focuses on building confidence, nurturing analytical thinking, and equipping students with the knowledge and skills needed to excel academically in Mathematics and Physics.</p></details></div></article>
                <article class="academic-tutor-card"><img src="{{ asset('images/tutors/olga.jpeg') }}" alt="Olga"><div><h3>Olga</h3><p>French, English &amp; ICT</p><details class="academic-tutor-bio"><summary>Read Olga’s bio</summary><div class="academic-tutor-bio-copy"><p>An enthusiastic and versatile language teacher with 6 years of French teaching experience and 5 years of English teaching experience across primary and junior secondary levels. TEFL-certified, with an additional 3 years of experience in ICT teaching and laboratory management.</p><p>Passionate about making French fun, interactive and easy to learn, I create engaging lessons that help learners speak with confidence, improve pronunciation, build vocabulary and communicate naturally in real-life situations. Whether teaching complete beginners or supporting learners to advance their French skills, I use creative, practical and learner-centred approaches that make every lesson enjoyable and meaningful. My love for languages, Francophone cultures and cultural exchange inspires me to help learners go beyond memorising words and develop the confidence to actually speak and use French.</p><p>I bring creativity, patience, adaptability and strong communication skills to every learning experience, with a commitment to making language learning accessible, exciting and rewarding.</p></div></details></div></article>
            </div>
        </section> -->

        <section class="academic-cta container">
            <div><span class="eyebrow eyebrow-light">Find the right support</span><h2>Let’s make learning feel possible.</h2><p>Tell us about your goals and we’ll help you find the right tutor.</p></div>
            <a class="button button-gold" href="{{ route('contact', ['type' => 'trial']) }}" data-contact-trigger="trial" aria-controls="contact-panel" aria-haspopup="dialog">Book a Free Trial <span aria-hidden="true">→</span></a>
        </section>
    </main>

    @include('partials.site-footer')
</body>
</html>
