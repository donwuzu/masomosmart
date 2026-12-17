<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    public function test_valid_free_trial_request_is_emailed_to_the_school_inbox(): void
    {
        Mail::fake();

        $response = $this->from(route('home'))->post(route('contact.submit'), [
            '_contact_form' => '1',
            'request_type' => 'free_trial',
            'name' => 'Taylor Parent',
            'email' => 'taylor@example.com',
            'programme' => 'Academic Support',
            'message' => 'Please arrange a free trial for my learner.',
        ]);

        $response->assertRedirect(route('home'))
            ->assertSessionHas('contact_success', 'Thank you. We will be in touch soon to arrange your free trial.')
            ->assertSessionHas('contact_last_request_type', 'free_trial');

        Mail::assertSent(ContactInquiryMail::class, function (ContactInquiryMail $mail): bool {
            return $mail->hasTo(config('contact.email'))
                && $mail->contact['email'] === 'taylor@example.com'
                && $mail->contact['name'] === 'Taylor Parent'
                && $mail->contact['request_type'] === 'free_trial';
        });
    }

    public function test_contact_form_validation_returns_errors_without_sending_email(): void
    {
        Mail::fake();

        $response = $this->from(route('home'))->post(route('contact.submit'), [
            '_contact_form' => '1',
            'request_type' => 'general_enquiry',
            'name' => 'Taylor Parent',
            'email' => 'not-an-email',
            'programme' => 'Academic Support',
            'message' => 'I need more information.',
        ]);

        $response->assertRedirect(route('home'))
            ->assertSessionHasErrors('email')
            ->assertSessionHas('_old_input._contact_form', '1');

        Mail::assertNothingOutgoing();
    }

    public function test_contact_page_provides_a_working_fallback_for_the_contact_drawer(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('contact').'" data-contact-trigger="contact"', false)
            ->assertSee('href="'.route('contact', ['type' => 'trial']).'" data-contact-trigger="trial"', false);

        $this->get(route('contact', ['type' => 'trial']))
            ->assertOk()
            ->assertSee('Request a Free Trial')
            ->assertSee('name="email"', false)
            ->assertSee('name="_contact_form"', false)
            ->assertSee('value="free_trial"', false)
            ->assertDontSee('id="contact-panel"', false);
    }

    public function test_contact_panel_is_available_and_country_flags_are_shown_on_the_homepage(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="contact-panel"', false)
            ->assertSee('name="email"', false)
            ->assertSee('country-flag', false)
            ->assertSee('viewBox="0 0 30 20"', false)
            ->assertSee('data-country-code="US"', false)
            ->assertSee('data-country-code="GB"', false)
            ->assertSee('data-country-code="AU"', false)
            ->assertSee('data-country-code="QA"', false);
    }
}
