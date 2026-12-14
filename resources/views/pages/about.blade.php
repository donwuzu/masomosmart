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
                <a class="button button-gold" href="{{ config('contact.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">Book a Free Trial <span aria-hidden="true">→</span></a>
            </div>
            <div class="public-hero-image public-hero-image--about" role="img" aria-label="Learners taking part in an online lesson"></div>
        </section>

        <section class="public-intro container" aria-labelledby="public-intro-title">
            <span class="public-intro-icon" aria-hidden="true">✦</span>
            <div>
                <span class="eyebrow">How we think about learning</span>
                <h2 id="public-intro-title">Make space for curiosity, steady practice and progress.</h2>
                <p>Every learner brings different goals, questions and ways of learning. We begin there.</p>
            </div>
            <a class="text-link" href="{{ route('home') }}#learning-options">Explore learning options <span aria-hidden="true">→</span></a>
        </section>

        <section class="public-details container" aria-labelledby="public-details-title">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">How we think about learning</span>
                    <h2 id="public-details-title">Good support starts by listening</h2>
                    <p>Every learner brings different goals, questions and ways of learning. We begin there.</p>
                </div>
            </div>
            <div class="public-feature-grid">
                <article class="public-feature-card">
                    <span class="public-feature-mark" aria-hidden="true">✓</span>
                    <h3>Start with the learner</h3>
                    <p>Understand what the learner wants to achieve and where support can help.</p>
                </article>
                <article class="public-feature-card">
                    <span class="public-feature-mark" aria-hidden="true">✓</span>
                    <h3>Make learning personal</h3>
                    <p>Choose subjects, pace and lesson formats that fit the learner’s needs.</p>
                </article>
                <article class="public-feature-card">
                    <span class="public-feature-mark" aria-hidden="true">✓</span>
                    <h3>Build confidence through practice</h3>
                    <p>Create room to ask questions, try new ideas and learn from mistakes.</p>
                </article>
                <article class="public-feature-card">
                    <span class="public-feature-mark" aria-hidden="true">✓</span>
                    <h3>Keep the next step clear</h3>
                    <p>Use practical goals to make progress easier to recognise and discuss.</p>
                </article>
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

        <section class="public-next container" aria-labelledby="public-next-title">
            <div>
                <span class="eyebrow">A personal start</span>
                <h2 id="public-next-title">Find a learning path that fits.</h2>
                <p>Explore our programmes and choose the support that suits your goals.</p>
            </div>
            <a class="button button-navy" href="{{ config('contact.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">Get started <span aria-hidden="true">→</span></a>
        </section>
    </main>

    @include('partials.site-footer')
</body>
</html>
