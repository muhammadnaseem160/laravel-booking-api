<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_browse_services(): void
    {
        Service::factory()->create(['name' => 'Consultation']);

        $this->getJson('/api/services')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Consultation']);
    }

    public function test_user_can_register_and_get_token(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertCreated()->assertJsonStructure(['token', 'user']);
    }

    public function test_customer_can_create_booking(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/bookings', [
            'service_id' => $service->id,
            'booking_date' => now()->addDay()->toDateString(),
            'booking_time' => '10:00',
        ])->assertCreated()->assertJsonFragment(['status' => 'pending']);
    }

    public function test_double_booking_same_slot_is_rejected(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create();
        $date = now()->addDay()->toDateString();

        Booking::create([
            'user_id' => $user->id,
            'service_id' => $service->id,
            'booking_date' => $date,
            'booking_time' => '10:00',
            'status' => 'confirmed',
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/bookings', [
            'service_id' => $service->id,
            'booking_date' => $date,
            'booking_time' => '10:00',
        ])->assertStatus(422);
    }

    public function test_only_admin_can_create_service(): void
    {
        Sanctum::actingAs(User::factory()->create(['is_admin' => false]));

        $this->postJson('/api/services', [
            'name' => 'New Service',
            'price' => 50,
            'duration_minutes' => 30,
        ])->assertForbidden();
    }
}
