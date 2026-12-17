<?php

namespace Tests\Feature;

use App\Models\FranchiseInquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FranchiseInquiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_franchise_inquiry_is_stored_in_database_and_visible_to_owner(): void
    {
        $response = $this->post('/franchise-inquiry', [
            'name' => 'Asha Rao',
            'email' => 'asha@example.com',
            'message' => 'Interested in a Mangalore outlet.',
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
        $inquiriesResponse->assertSee('Interested in a Mangalore outlet.');
    }

    public function test_franchise_inquiry_requires_valid_email(): void
    {
        $response = $this->from('/#dealer')->post('/franchise-inquiry', [
            'name' => 'Asha Rao',
            'email' => 'not-an-email',
            'message' => 'Hello',
        ]);

        $response->assertRedirect('/#dealer');
        $response->assertSessionHasErrors('email');
        $this->assertSame(0, FranchiseInquiry::count());
    }
}
