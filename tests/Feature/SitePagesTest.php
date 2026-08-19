<?php

namespace Tests\Feature;

use Tests\TestCase;

class SitePagesTest extends TestCase
{
    public function test_home_page_is_available(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Sasco Jay Ltd')
            ->assertSee('Technology consultancy and software engineering');
    }

    public function test_about_page_is_available(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200)
            ->assertSee('About Sasco Jay Ltd');
    }

    public function test_contact_form_shows_validation_errors(): void
    {
        $response = $this->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'message' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'message']);
    }

    public function test_contact_form_redirects_with_success_message(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'phone' => '+2348000000000',
            'company' => 'Example Labs',
            'message' => 'We would love to discuss a new platform.',
        ]);

        $response->assertRedirect()
            ->assertSessionHas('status', 'Thanks for reaching out. We will contact you shortly.');
    }
}
