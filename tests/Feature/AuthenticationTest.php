<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;
    public function test_guest_cannot_access_customer_dashboard(): void
    {
        $response = $this->get('/customer/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_customer_cannot_access_admin_dashboard(): void
    {
        // Create a test customer
        $user = User::factory()->create();

        // Assign the customer's role
        $user->role = 'customer';
        $user->status = 'active';
        $user->save();

        // Log in as this customer
        $this->actingAs($user);

        // Try to access the Admin Dashboard
        $response = $this->get('/admin/dashboard');

        // Expect access to be denied
        $response->assertForbidden();
    }
}
