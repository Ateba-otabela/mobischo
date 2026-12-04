<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
{
    public function test_public_pages_are_available_without_authentication(): void
    {
        foreach ([
            '/',
            '/how-it-works',
            '/features',
            '/schools',
            '/parents',
            '/about',
            '/faq',
            '/contact',
            '/privacy-policy',
            '/terms-of-service',
            '/help-support',
        ] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_homepage_links_to_existing_login_registration_and_google_play(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false)
            ->assertSee('https://play.google.com/store/apps/details?id=com.application.mobischo', false);
    }

    public function test_contact_form_is_available_for_submission(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee(route('public.contact.submit'), false)
            ->assertSee('name="_token"', false)
            ->assertSee('name="message"', false)
            ->assertSee('type="submit"', false);
    }

    public function test_contact_form_sends_a_message_to_the_official_recipient(): void
    {
        Mail::fake();

        $contact = [
            'name' => 'Awa Nguemo',
            'email' => 'awa@example.com',
            'subject' => 'Demande d’information',
            'message' => 'Bonjour, je souhaite en savoir plus.',
        ];

        $this->post(route('public.contact.submit'), $contact)
            ->assertRedirect(route('public.contact'))
            ->assertSessionHas('contact_success');

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail) use ($contact) {
            return $mail->hasTo('mobischo2022@gmail.com')
                && $mail->visitorName === $contact['name']
                && $mail->visitorEmail === $contact['email']
                && $mail->visitorSubject === $contact['subject']
                && $mail->visitorMessage === $contact['message'];
        });
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $this->from('/contact')
            ->post(route('public.contact.submit'), [])
            ->assertRedirect('/contact')
            ->assertSessionHasErrors(['name', 'email', 'message']);
    }

    public function test_contact_form_reports_mail_failures_without_showing_success(): void
    {
        Mail::shouldReceive('to')
            ->once()
            ->with('mobischo2022@gmail.com')
            ->andThrow(new \RuntimeException('Mail transport unavailable.'));

        $this->from('/contact')
            ->post(route('public.contact.submit'), [
                'name' => 'Awa Nguemo',
                'email' => 'awa@example.com',
                'message' => 'Bonjour.',
            ])
            ->assertRedirect('/contact')
            ->assertSessionHas('contact_error')
            ->assertSessionMissing('contact_success');
    }
}
