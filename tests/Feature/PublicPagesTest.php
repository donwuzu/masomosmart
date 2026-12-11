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
