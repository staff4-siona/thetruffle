<?php

namespace Tests\Feature;

use App\Models\FranchiseInquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FranchiseInquiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_franchise_inquiry_is_stored_when_google_recaptcha_passes(): void
    {
        config()->set('services.recaptcha.site_key', 'test-site-key');
        config()->set('services.recaptcha.secret_key', 'test-secret-key');

        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true], 200),
        ]);

        $this->get('/')->assertOk()->assertSee('g-recaptcha');

        $response = $this->post('/franchise-inquiry', [
            'name' => 'Asha Rao',
            'email' => 'asha@example.com',
            'message' => 'Interested in a Mangalore outlet.',
            'g-recaptcha-response' => 'valid-token',
        ]);

        $response->assertRedirect(route('home') . '#dealer');
        $response->assertSessionHas('franchise_success');

        $this->assertDatabaseHas('franchise_inquiries', [
            'name' => 'Asha Rao',
            'email' => 'asha@example.com',
            'message' => 'Interested in a Mangalore outlet.',
        ]);

        $inquiriesResponse = $this->get('/franchise-inquiries');
        $inquiriesResponse->assertOk();
        $inquiriesResponse->assertSee('Asha Rao');
        $inquiriesResponse->assertSee('asha@example.com');
    }

    public function test_franchise_inquiry_rejects_failed_google_recaptcha(): void
    {
        config()->set('services.recaptcha.secret_key', 'test-secret-key');

        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => false], 200),
        ]);

        $response = $this->from('/#dealer')->post('/franchise-inquiry', [
            'name' => 'Asha Rao',
            'email' => 'asha@example.com',
            'message' => 'Interested in a Mangalore outlet.',
            'g-recaptcha-response' => 'invalid-token',
        ]);

        $response->assertRedirect(route('home') . '#dealer');
        $response->assertSessionHasErrors('g-recaptcha-response');
        $this->assertSame(0, FranchiseInquiry::count());
    }

    public function test_franchise_inquiry_requires_google_recaptcha_response(): void
    {
        $response = $this->from('/#dealer')->post('/franchise-inquiry', [
            'name' => 'Asha Rao',
            'email' => 'asha@example.com',
            'message' => 'Hello',
        ]);

        $response->assertRedirect('/#dealer');
        $response->assertSessionHasErrors('g-recaptcha-response');
        $this->assertSame(0, FranchiseInquiry::count());
    }

    public function test_franchise_inquiry_requires_valid_email(): void
    {
        $response = $this->from('/#dealer')->post('/franchise-inquiry', [
            'name' => 'Asha Rao',
            'email' => 'not-an-email',
            'message' => 'Hello',
            'g-recaptcha-response' => 'valid-token',
        ]);

        $response->assertRedirect('/#dealer');
        $response->assertSessionHasErrors('email');
        $this->assertSame(0, FranchiseInquiry::count());
    }
}
