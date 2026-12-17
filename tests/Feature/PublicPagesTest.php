<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_home_page_links_to_all_three_language_courses(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Learn Swahili')
            ->assertSee('Learn German')
            ->assertSee('Learn French')
            ->assertSee(route('german'))
            ->assertSee(route('french'));
    }

    public function test_homepage_uses_the_swahili_course_image_and_three_step_learning_flow(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(asset('images/online-learning-hero.jpg'))
            ->assertSee('alt="A learner taking an online lesson with a tutor on a video call"', false)
            ->assertDontSee('photo-1509062522246-3755977927d7')
            ->assertSee(asset('images/courses/swahili.jpeg'))
            ->assertSee('alt="Learners learning Swahili online"', false)
            ->assertSee('Swipe to change')
            ->assertSee('Create your schedule')
            ->assertSee('flexible timetable around your availability')
            ->assertSee('arrange a free trial session')
            ->assertSee('Join a live online one-to-one class')
            ->assertSee('or a group session')
            ->assertDontSee('Find a good match')
            ->assertDontSee('Book a trial')
            ->assertDontSee('hero-carousel-controls', false)
            ->assertDontSee('data-carousel-previous', false)
            ->assertDontSee('data-carousel-next', false)
            ->assertDontSee('data-carousel-pause', false);
    }

    public function test_swahili_testimonials_are_on_the_homepage_above_the_footer_only(): void
    {
        $homeResponse = $this->get(route('home'));

        $homeResponse->assertOk()
            ->assertSee('Real stories. Real progress.')
            ->assertSee('What our learners say.')
            ->assertSee('white934')
            ->assertSee('United States')
            ->assertSee('My lesson with Masomo was incredible.')
            ->assertSee('sharonmburu')
            ->assertSee('Great Swahili tutor, starts off with simple concepts')
            ->assertSee('Peris and her team (the Masomo tutors) were great!')
            ->assertSee('Shola')
            ->assertSee('Masomo responded very fast to enquiries')
            ->assertSee('ememdunn')
            ->assertSee('small number of tutorials')
            ->assertSee('doomadgee0')
            ->assertSee('Many thanks 😊')
            ->assertSee('teacher was really great with my high school student')
            ->assertSee('jobvertise')
            ->assertSee('Qatar')
            ->assertSee('French lessons from Masomomo school')
            ->assertSee('Kahin');

        $homeContent = $homeResponse->getContent();
        $storiesPosition = strpos($homeContent, 'Real stories. Real progress.');
        $footerPosition = strpos($homeContent, '<footer');

        $this->assertNotFalse($storiesPosition);
        $this->assertNotFalse($footerPosition);
        $this->assertLessThan($footerPosition, $storiesPosition);

        $this->get(route('swahili'))
            ->assertOk()
            ->assertDontSee('Real stories. Real progress.')
            ->assertDontSee('white934')
            ->assertDontSee('sharonmburu');
    }

    public function test_each_language_has_its_own_course_page(): void
    {
        $pages = [
            'swahili' => 'For Beginners',
            'german' => 'Guten Tag!',
            'french' => 'Bonjour !',
        ];

        foreach ($pages as $routeName => $phrase) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee($phrase);
        }

        foreach (['german', 'french'] as $routeName) {
            $response = $this->get(route($routeName));

            $response->assertOk()
                ->assertSee('Six proficiency levels, from A1 to C2')
                ->assertSee('Basic user')
                ->assertSee('Independent user')
                ->assertSee('Proficient user');

            foreach (['A1', 'A2', 'B1', 'B2', 'C1', 'C2'] as $level) {
                $response->assertSee($level);
            }
        }
    }

    public function test_remaining_programme_pages_render_their_own_content(): void
    {
        $pages = [
            'academic-support' => 'Subjects we support',
            'homeschooling' => 'A learning plan that fits your family',
            'skills' => 'Skills for the Real World',
            'about' => 'Better learning, built around people.',
            'tutors' => 'Find a tutor who supports your goals.',
        ];

        foreach ($pages as $routeName => $heading) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee($heading);
        }
    }

    public function test_about_page_has_the_tutor_team_and_homepage_does_not(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Meet some of our tutors')
            ->assertDontSee('id="tutors"', false)
            ->assertDontSee(asset('images/tutors/ann.jpeg'));

        $aboutResponse = $this->get(route('about'));

        $aboutResponse->assertOk()
            ->assertSee('Our Motto')
            ->assertSee('We teach, you learn, the world benefits!')
            ->assertSee('Our Mission')
            ->assertSee('learning experiences beyond physical school spaces')
            ->assertSee('active learning experiences')
            ->assertSee('About Us')
            ->assertSee('Masomo Smart Online School is an online learning platform that provides quality tutoring, homeschooling support, language training and practical skills development.')
            ->assertSee('We offer personalized learning programmes, after-school and holiday tuition, and flexible schedules designed to meet the unique needs of every learner.')
            ->assertSee('We bring the classroom experience online through interactive live lessons, experienced and caring tutors, and engaging learning programmes.')
            ->assertSee('Learners can choose personalized one-on-one sessions or live group classes, with flexible support packages to suit their goals, schedules and budgets.')
            ->assertSee('We offer')
            ->assertSee('Flexibility')
            ->assertSee('Lessons can also be completed offline')
            ->assertSee('Year-round Enrollment')
            ->assertSee('Holistic Learning')
            ->assertSee('Special Education')
            ->assertSee('Career Counselling')
            ->assertSee('transition into the job market')
            ->assertSee('Our story, in motion')
            ->assertSee('id="about-video-title"', false)
            ->assertSee('<video controls preload="metadata" playsinline aria-label="About Masomo Smart Online School video">', false)
            ->assertSee('<source src="'.asset('videos/about.mp4').'" type="video/mp4">', false)
            ->assertSee(asset('videos/about.mp4'))
            ->assertDontSee('<video autoplay', false)
            ->assertDontSee('A personal start')
            ->assertSee('How to get started')
            ->assertSee('Meet Our Academic Tutors')
            ->assertSee('id="academic-tutors-title"', false);

        foreach (['ann', 'jean', 'carol', 'olga'] as $tutor) {
            $aboutResponse->assertSee(asset("images/tutors/{$tutor}.jpeg"));
        }
    }

    public function test_skills_page_matches_the_reference_sections_and_copy(): void
    {
        $response = $this->get(route('skills'));

        $response->assertOk()
            ->assertSee('Our Skills Programmes')
            ->assertSee('Financial Literacy')
            ->assertSee('Make smart money decisions for your future.')
            ->assertSee('Communication')
            ->assertSee('Entrepreneurship')
            ->assertSee('Digital & AI Skills')
            ->assertSee('Strategic Planning')
            ->assertSee('Set clear goals, evaluate options and turn ideas into practical next steps.')
            ->assertSee('Employability Skills')
            ->assertSee('Strengthen communication, teamwork and problem-solving skills for the workplace.')
            ->assertSee('Emotional Intelligence')
            ->assertSee('Build self-awareness, empathy and positive ways to respond to emotions.')
            ->assertSee('Who is it for?')
            ->assertSee('Young Learners')
            ->assertSee('6–10')
            ->assertSee('Professionals')
            ->assertSee('Career growth and development')
            ->assertSee('Career and Professional Support')
            ->assertSee('Career Pathways')
            ->assertSee('Career assessment tests')
            ->assertSee('Industry research guidance')
            ->assertSee('Future job market trends')
            ->assertSee('Mentorship programs')
            ->assertSee('Application Support')
            ->assertSee('College application assistance')
            ->assertSee('Resume and CV writing')
            ->assertSee('Interview preparation')
            ->assertSee('Portfolio development')
            ->assertSee('Job Transition')
            ->assertSee('Job search strategies')
            ->assertSee('Networking techniques')
            ->assertSee('Professional branding')
            ->assertSee('Internship opportunities')
            ->assertSee('Success Planning')
            ->assertSee('Goal setting workshops')
            ->assertSee('Long-term career planning')
            ->assertSee('Skill gap analysis')
            ->assertSee('Continuous learning strategies')
            ->assertSee('Discuss professional support')
            ->assertSee('Start your learning')
            ->assertSee('Practise & apply')
            ->assertSee('Why Skills Matter')
            ->assertSee('Financial independence')
            ->assertSee('Invest in your next step.')
            ->assertSee('Explore All Skill Programmes')
            ->assertSee('skills-programme-icon', false);

        foreach (['financial', 'communication', 'entrepreneurship', 'leadership', 'digital', 'public_speaking', 'strategic', 'employability'] as $image) {
            $response->assertSee(asset("images/skills/{$image}.jpeg"));
        }
    }

    public function test_academic_and_skills_pages_include_language_links_and_learner_progress_section(): void
    {
        $academicResponse = $this->get(route('academic-support'));

        $academicResponse->assertOk()
            ->assertSee('Languages we teach')
            ->assertSee('Swahili')
            ->assertSee('French')
            ->assertSee('German')
            ->assertSee(route('swahili'))
            ->assertSee(route('french'))
            ->assertSee(route('german'))
            ->assertSee('From struggling to confident.')
            ->assertSee('Real support. Lasting results.')
            ->assertSee(asset('images/online-learning-hero.jpg'))
            ->assertSee('alt="A learner taking an online lesson with a tutor on a video call"', false);

        $skillsResponse = $this->get(route('skills'));

        $skillsResponse->assertOk()
            ->assertSee('From struggling to confident.')
            ->assertSee('Real support. Lasting results.')
            ->assertSee(asset('images/online-learning-hero.jpg'))
            ->assertSee('alt="A learner taking an online lesson with a tutor on a video call"', false);

        $this->assertStringNotContainsString(
            'photo-1509062522246-3755977927d7',
            file_get_contents(resource_path('css/app.css'))
        );
    }

    public function test_olga_portrait_is_used_only_in_tutor_card_sections(): void
    {
        $olgaImage = asset('images/tutors/olga.jpeg');

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee($olgaImage);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee($olgaImage)
            ->assertSee('alt="Olga"', false)
            ->assertSee('French, English &amp; ICT', false);

        $this->get(route('academic-support'))
            ->assertOk()
            ->assertSee($olgaImage)
            ->assertSee('alt="Olga"', false)
            ->assertSee('Read Olga’s bio')
            ->assertSee('6 years of French teaching experience')
            ->assertSee('TEFL-certified')
            ->assertSee('making French fun, interactive and easy to learn')
            ->assertSee('language learning accessible, exciting and rewarding');

        foreach (['homeschooling', 'skills', 'tutors', 'swahili', 'german', 'french'] as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertDontSee($olgaImage);
        }
    }

    public function test_carol_portrait_and_bio_are_used_only_in_tutor_card_sections(): void
    {
        $carolImage = asset('images/tutors/carol.jpeg');

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee($carolImage);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee($carolImage)
            ->assertSee('alt="Carol"', false)
            ->assertSee('Mathematics, Physics &amp; Engineering', false);

        $this->get(route('academic-support'))
            ->assertOk()
            ->assertSee($carolImage)
            ->assertSee('Read Carol’s bio')
            ->assertSee('Automotive Engineering and technical education')
            ->assertSee('structured problem-solving approaches');

        foreach (['homeschooling', 'skills', 'tutors', 'swahili', 'german', 'french'] as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertDontSee($carolImage);
        }
    }

    public function test_jean_portrait_and_bio_are_used_only_in_tutor_card_sections(): void
    {
        $jeanImage = asset('images/tutors/jean.jpeg');

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee($jeanImage);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee($jeanImage)
            ->assertSee('alt="Jean"', false)
            ->assertSee('Special Needs Education, English &amp; Mathematics', false);

        $this->get(route('academic-support'))
            ->assertOk()
            ->assertSee($jeanImage)
            ->assertSee('Read Jean’s bio')
            ->assertSee('Emotional and Behavioural Disorders (EBD)')
            ->assertSee('Geography and Kiswahili')
            ->assertSee('every child feels supported and encouraged to thrive');

        foreach (['homeschooling', 'skills', 'tutors', 'swahili', 'german', 'french'] as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertDontSee($jeanImage);
        }
    }

    public function test_ann_portrait_and_bio_are_used_only_in_tutor_card_sections(): void
    {
        $annImage = asset('images/tutors/ann.jpeg');

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee($annImage);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee($annImage)
            ->assertSee('alt="Ann"', false)
            ->assertSee('Swahili, English, Mathematics &amp; Social Studies', false);

        $this->get(route('academic-support'))
            ->assertOk()
            ->assertSee($annImage)
            ->assertSee('Read Ann’s bio')
            ->assertSee('Bachelor', false)
            ->assertSee('degree in Education Arts')
            ->assertSee('A native Swahili speaker')
            ->assertSee('tailored support for learners with special needs');

        foreach (['homeschooling', 'skills', 'tutors', 'swahili', 'german', 'french'] as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertDontSee($annImage);
        }
    }

    public function test_swahili_page_matches_the_reference_layout_and_copy(): void
    {
        $response = $this->get(route('swahili'));

        $response->assertOk()
            ->assertSee('For Beginners')
            ->assertSee('Beginner-friendly online Swahili lessons for adults, children, travelers and professionals.')
            ->assertSee('What you’ll learn')
            ->assertSee('Kenyan & East African expressions')
            ->assertSee('Real-life vocabulary')
            ->assertSee('Learn with a native tutor')
            ->assertSee('Amina Mwangi')
            ->assertSee('Why choose Masomo?')
            ->assertSee('Native-speaking tutors')
            ->assertDontSee('Real stories. Real progress.')
            ->assertDontSee('white934')
            ->assertDontSee('sharonmburu')
            ->assertSee('Simple, flexible pricing')
            ->assertSee('$20')
            ->assertSee('$70')
            ->assertSee('$120')
            ->assertSee('Swahili for Beginners: Speak, Read & Write With Ease')
            ->assertSee('https://m.media-amazon.com/images/I/71ZnzAH7SWL._SY425_.jpg')
            ->assertSee('https://a.co/d/0frwrHBd')
            ->assertSee('Ready to start speaking Swahili?');
    }

    public function test_youtube_feature_is_shown_above_the_footer_except_on_homepage(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('youtube-feature')
            ->assertDontSee('youtube-nocookie.com/embed/da9IxZXXlEo');

        foreach (['academic-support', 'homeschooling', 'skills', 'swahili', 'german', 'french', 'about', 'tutors'] as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee('youtube-feature')
                ->assertSee('youtube-nocookie.com/embed/da9IxZXXlEo');
        }
    }

    public function test_public_trial_ctas_use_contact_fallback_and_enquiry_ctas_keep_whatsapp(): void
    {
        $pages = ['home', 'academic-support', 'homeschooling', 'skills', 'swahili', 'german', 'french', 'about', 'tutors'];

        foreach ($pages as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee('href="'.route('contact', ['type' => 'trial']).'"', false)
                ->assertSee('data-contact-trigger="trial"', false)
                ->assertSee('https://wa.me/254700232184')
                ->assertSee('info@masomosmartonlineschool.com')
                ->assertSee('+254 700 232 184')
                ->assertDontSee('href="'.route('register').'"');
        }

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Contact Us')
            ->assertSee('href="'.route('contact').'" data-contact-trigger="contact"', false)
            ->assertSee('data-contact-trigger="contact"', false)
            ->assertSee('action="'.route('contact.submit').'"', false);
    }
}
