<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'About Masomo'])
    <meta name="description" content="Masomo Smart Online School helps learners find clear guidance, supportive tutors and learning that fits their goals.">
</head>
<body class="site-shell about-page">
    @include('partials.site-header')

    <main>
        <section class="public-hero container public-hero--about" aria-labelledby="public-page-title">
            <div class="public-hero-copy">
                <span class="eyebrow">About Masomo</span>
                <h1 id="public-page-title">Better learning, built around people.</h1>
                <p class="public-lead">Masomo Smart Online School helps learners find clear guidance, supportive tutors and learning that fits their goals.</p>
                <a class="button button-gold" href="{{ route('contact', ['type' => 'trial']) }}" data-contact-trigger="trial" aria-controls="contact-panel" aria-haspopup="dialog">Book a Free Trial <span aria-hidden="true">→</span></a>
            </div>
            <div class="public-hero-image public-hero-image--about" role="img" aria-label="Learners taking part in an online lesson"></div>
        </section>

        <section class="about-foundation container" aria-label="Our motto and mission">
            <article class="about-foundation-card about-motto-card">
                <span class="about-foundation-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 2.2 5 5.3.5-4 3.5 1.2 5.2-4.7-2.8-4.7 2.8 1.2-5.2-4-3.5 5.3-.5L12 3Z"/><path d="m19 17 1 2 2 .5-2 1.5-.3 2-1.7-1-1.7 1-.3-2-2-1.5 2-.5 1-2Z"/></svg></span>
                <div><span class="eyebrow">Our Motto</span><p class="about-motto">We teach, you learn, the world benefits!</p></div>
            </article>
            <article class="about-foundation-card about-mission-card">
                <span class="about-foundation-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/><path d="m16 8 5-5m-4 0h4v4"/></svg></span>
                <div><span class="eyebrow">Our Mission</span><p>Masomo Smart Online School exists to offer learning experiences beyond physical school spaces. We provide learners with quality, accessible, flexible and active learning experiences that empower them to become lifelong learners.</p></div>
            </article>
        </section>

        <section class="about-story-section container" aria-labelledby="about-us-title">
            <div class="about-story-copy">
                <span class="eyebrow">Learning without limits</span>
                <h2 id="about-us-title">About Us</h2>
                <p>Masomo Smart Online School is an online learning platform that provides quality tutoring, homeschooling support, language training and practical skills development. We offer personalized learning programmes, after-school and holiday tuition, and flexible schedules designed to meet the unique needs of every learner.</p>
                <p>We bring the classroom experience online through interactive live lessons, experienced and caring tutors, and engaging learning programmes. Learners can choose personalized one-on-one sessions or live group classes, with flexible support packages to suit their goals, schedules and budgets.</p>
            </div>
        </section>

        <section class="about-offerings-section" aria-labelledby="about-offerings-title">
            <div class="container">
                <div class="section-heading">
                    <div><span class="eyebrow">Support for every learner</span><h2 id="about-offerings-title">We offer</h2><p>Flexible, thoughtful support for learning, wellbeing and the next step.</p></div>
                </div>
                <div class="about-offerings-grid">
                    <article class="about-offering-card">
                        <span class="about-offering-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2m-3 6v-2m0-12V4"/></svg></span>
                        <h3>Flexibility</h3>
                        <p>We bring the classroom to you, wherever you are and whatever your time zone, provided you have a reliable internet connection. Lessons can also be completed offline.</p>
                    </article>
                    <article class="about-offering-card">
                        <span class="about-offering-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18m3 4H9m-3 0h.01M6 18h.01"/></svg></span>
                        <h3>Year-round Enrollment</h3>
                        <p>Students can enroll at any time during the year. Our counselors help align coursework with what learners have already completed at another school.</p>
                    </article>
                    <article class="about-offering-card">
                        <span class="about-offering-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 14.5 9.5 21 12l-6.5 2.5L12 21l-2.5-6.5L3 12l6.5-2.5L12 3Z"/><path d="m19 2 .7 2.3L22 5l-2.3.7L19 8l-.7-2.3L16 5l2.3-.7L19 2Z"/></svg></span>
                        <h3>Holistic Learning</h3>
                        <p>Our curriculum goes beyond academics, equipping students with life skills. We help learners grow their skills and talents, and professional counselors can support them through life’s challenges.</p>
                    </article>
                    <article class="about-offering-card">
                        <span class="about-offering-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1m1-13a3 3 0 0 1 0 6m2 2a5 5 0 0 1 3 4.6V20"/><path d="m16 9 1.5 1.5L21 7"/></svg></span>
                        <h3>Special Education</h3>
                        <p>We have teachers specially trained to support learners with special needs.</p>
                    </article>
                    <article class="about-offering-card">
                        <span class="about-offering-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V4h8v3M3 12h18m-11 0v2h4v-2m-4 7 2-2 2 2m-2-2v4"/></svg></span>
                        <h3>Career Counselling</h3>
                        <p>We help learners preparing for college explore career choices. For those completing college, we offer support to prepare for the transition into the job market.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="public-steps-section" aria-labelledby="public-steps-title">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <span class="eyebrow">A clear path forward</span>
                        <h2 id="public-steps-title">How to get started</h2>
                    </div>
                </div>
                <ol class="steps-grid">
                    <li class="step">
                        <span class="step-number">01</span>
                        <div><h3>Listen</h3><p>We start with your goals, schedule and questions.</p></div>
                    </li>
                    <li class="step">
                        <span class="step-number">02</span>
                        <div><h3>Plan</h3><p>We help you choose a suitable subject, tutor and lesson format.</p></div>
                    </li>
                    <li class="step">
                        <span class="step-number">03</span>
                        <div><h3>Learn</h3><p>You build knowledge through guided, regular practice.</p></div>
                    </li>
                </ol>
            </div>
        </section>

          <section class="academic-section container" aria-labelledby="academic-tutors-title">
            <div class="section-heading">
                <div><span class="eyebrow">Here to help you thrive</span><h2 id="academic-tutors-title">Meet Our Academic Tutors</h2><p>Experienced, Qualified, Passionate about your success.</p></div>
                <!-- <a class="text-link heading-link" href="{{ route('tutors') }}">View all tutors <span aria-hidden="true">→</span></a> -->
            </div>
            <div class="academic-tutor-grid">
                <article class="academic-tutor-card"><img src="{{ asset('images/tutors/ann.jpeg') }}" alt="Ann"><div><h3>Ann</h3><p>Swahili, English, Mathematics &amp; Social Studies</p><details class="academic-tutor-bio"><summary>Read Ann’s bio</summary><p>With a Bachelor's degree in Education Arts specializing in special needs, my passion for inclusivity knows no bounds. A native Swahili speaker, I weave cultural richness into my lessons. I teach Swahili, English, Mathematics, and Social Studies, with specialized training to provide tailored support for learners with special needs.</p></details></div></article>
                <article class="academic-tutor-card"><img src="{{ asset('images/tutors/jean.jpeg') }}" alt="Jean"><div><h3>Jean</h3><p>Special Needs Education, English &amp; Mathematics</p><details class="academic-tutor-bio"><summary>Read Jean’s bio</summary><p>I am a trained educator with a Bachelor of Education Arts in Special Needs Education, specialising in Emotional and Behavioural Disorders (EBD). I am professionally trained in Geography and Kiswahili and have a passion for creating engaging, inclusive and learner-centred educational experiences. I currently teach English and Mathematics to early-years learners, using interactive and age-appropriate approaches to support their learning and development. I believe in nurturing curiosity, building confidence and recognising the unique abilities of every learner. I am committed to continuous professional growth and creating a positive learning environment where every child feels supported and encouraged to thrive.</p></details></div></article>
                <article class="academic-tutor-card"><img src="{{ asset('images/tutors/carol.jpeg') }}" alt="Carol"><div><h3>Carol</h3><p>Mathematics, Physics &amp; Engineering</p><details class="academic-tutor-bio"><summary>Read Carol’s bio</summary><p>I am a dedicated Mathematics, Physics, and Engineering tutor with a strong academic and professional background in Automotive Engineering and technical education. I specialize in helping high school students develop a solid understanding of mathematical and scientific concepts through clear explanations, practical examples, and structured problem-solving approaches. My teaching approach focuses on building confidence, nurturing analytical thinking, and equipping students with the knowledge and skills needed to excel academically in Mathematics and Physics.</p></details></div></article>
                <article class="academic-tutor-card"><img src="{{ asset('images/tutors/olga.jpeg') }}" alt="Olga"><div><h3>Olga</h3><p>French, English &amp; ICT</p><details class="academic-tutor-bio"><summary>Read Olga’s bio</summary><div class="academic-tutor-bio-copy"><p>An enthusiastic and versatile language teacher with 6 years of French teaching experience and 5 years of English teaching experience across primary and junior secondary levels. TEFL-certified, with an additional 3 years of experience in ICT teaching and laboratory management.</p><p>Passionate about making French fun, interactive and easy to learn, I create engaging lessons that help learners speak with confidence, improve pronunciation, build vocabulary and communicate naturally in real-life situations. Whether teaching complete beginners or supporting learners to advance their French skills, I use creative, practical and learner-centred approaches that make every lesson enjoyable and meaningful. My love for languages, Francophone cultures and cultural exchange inspires me to help learners go beyond memorising words and develop the confidence to actually speak and use French.</p><p>I bring creativity, patience, adaptability and strong communication skills to every learning experience, with a commitment to making language learning accessible, exciting and rewarding.</p></div></details></div></article>
            </div>
        </section>

        <section class="about-video-section container" aria-labelledby="about-video-title">
            <div class="about-video-copy">
                <span class="eyebrow">Meet the school</span>
                <h2 id="about-video-title">Our story, in motion</h2>
                <p>See how Masomo Smart Online School creates flexible learning experiences and supports learners beyond the classroom.</p>
            </div>
            <div class="about-video-player">
                <video controls preload="metadata" playsinline aria-label="About Masomo Smart Online School video">
                    <source src="{{ asset('videos/about.mp4') }}" type="video/mp4">
                    Your browser does not support the video element.
                </video>
            </div>
        </section>
    </main>

    @include('partials.site-footer')
</body>
</html>
