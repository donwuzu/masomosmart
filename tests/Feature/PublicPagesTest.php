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
            ->assertSee('Good support starts by listening')
            ->assertSee('How to get started')
            ->assertSee('Meet some of our tutors')
            ->assertSee('id="tutors"', false);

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
            ->assertSee('Who is it for?')
            ->assertSee('Young Learners')
            ->assertSee('6–10')
            ->assertSee('Start your learning')
            ->assertSee('Practise & apply')
            ->assertSee('Why Skills Matter')
            ->assertSee('Financial independence')
            ->assertSee('Invest in their future.')
            ->assertSee('Explore All Skill Programmes')
            ->assertSee('skills-programme-icon', false);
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
            ->assertSee('Real support. Lasting results.');

        $this->get(route('skills'))
            ->assertOk()
            ->assertSee('From struggling to confident.')
            ->assertSee('Real support. Lasting results.')
            ->assertSee('photo-1509062522246-3755977927d7');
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
            ->assertSee('Real stories. Real progress.')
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

    public function test_public_trial_and_enquiry_ctas_use_whatsapp_and_contact_details_are_available(): void
    {
        $pages = ['home', 'academic-support', 'homeschooling', 'skills', 'swahili', 'german', 'french', 'about', 'tutors'];

        foreach ($pages as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee('https://wa.me/254700232184')
                ->assertSee('info@masomosmartonlineschool.com')
                ->assertSee('+254 700 232 184')
                ->assertDontSee('href="'.route('register').'"');
        }
    }
}
