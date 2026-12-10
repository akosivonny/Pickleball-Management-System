<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Booking;
use App\Models\Court;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_register_and_the_account_is_saved_in_the_database(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'New Player',
            'email' => 'new-player@example.com',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
        ]);

        $response->assertCreated()
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email', 'is_admin']])
            ->assertJsonPath('user.name', 'New Player')
            ->assertJsonPath('user.email', 'new-player@example.com')
            ->assertJsonPath('user.is_admin', false);

        $this->assertDatabaseHas('users', [
            'id' => $response->json('user.id'),
            'name' => 'New Player',
            'email' => 'new-player@example.com',
            'is_admin' => false,
        ]);

        $this->withToken($response->json('token'))
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('user.id', $response->json('user.id'));
    }

    public function test_a_user_can_sign_in_and_use_the_api_token(): void
    {
        $user = User::factory()->create([
            'email' => 'player@example.com',
            'password' => 'password',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'player@example.com',
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email', 'is_admin']]);

        $token = $response->json('token');

        $this->withToken($token)
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('user.id', $user->id);

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk();

        $this->assertDatabaseMissing('personal_access_tokens', [
            'id' => explode('|', $token, 2)[0],
        ]);
    }

    public function test_customer_tokens_cannot_access_administrator_api_routes(): void
    {
        $customer = User::factory()->create();
        $token = $customer->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/admin/dashboard')
            ->assertForbidden();
    }

    public function test_an_administrator_can_approve_a_pending_booking(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $customer = User::factory()->create();
        $court = Court::create([
            'name' => 'Court 1',
            'surface' => 'Acrylic',
            'hourly_rate' => 300,
            'status' => 'active',
            'opening_time' => '09:00',
            'closing_time' => '22:00',
        ]);
        $booking = Booking::create([
            'user_id' => $customer->id,
            'court_id' => $court->id,
            'booking_date' => now()->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'status' => 'pending',
            'total_amount' => 300,
            'payment_status' => 'unpaid',
        ]);
        $token = $admin->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->patchJson("/api/admin/bookings/{$booking->id}/approve")
            ->assertOk();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'approved',
        ]);
    }
}
