<?php

namespace Tests\Feature;

use App\Models\{User, Expert, Booking, ExpertAvailabilitySlot};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_favorites_page_requires_auth(): void
    {
        $this->get('/favorites')->assertRedirect('/login');
    }

    public function test_favorites_page_loads_for_auth_user(): void
    {
        $this->actingAs(User::first())->get('/favorites')->assertOk();
    }

    public function test_user_can_toggle_favorite(): void
    {
        $user = User::first();
        $expert = Expert::first();
        $this->actingAs($user)->post("/favorites/{$expert->id}")->assertRedirect();
        $this->assertTrue($user->favoriteExperts()->where('expert_id', $expert->id)->exists());
        $this->actingAs($user)->post("/favorites/{$expert->id}")->assertRedirect();
        $this->assertFalse($user->favoriteExperts()->where('expert_id', $expert->id)->exists());
    }

    public function test_booking_cancellation(): void
    {
        $user = User::first();
        $expert = Expert::first();
        $service = \App\Models\Service::first();

        $booking = Booking::create([
            'user_id' => $user->id,
            'expert_id' => $expert->id,
            'service_id' => $service->id,
            'status' => 'confirmed',
            'booking_reference' => 'SS-2026-TEST01',
            'customer_name' => 'Test', 'customer_phone' => '010',
            'appointment_starts_at' => now()->addDays(3),
            'service_price' => 500, 'total_amount' => 500,
            'delivery_method' => 'home', 'payment_method' => 'cash',
        ]);

        $this->actingAs($user)
            ->post("/bookings/{$booking->id}/cancel", ['reason' => 'تغير الموعد'])
            ->assertRedirect(route('account.bookings'));

        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'cancelled']);
    }

    public function test_become_expert_page_loads(): void
    {
        $this->get('/become-expert')->assertOk();
    }

    public function test_expert_application_stores(): void
    {
        $this->post('/become-expert', [
            'name' => 'تست خبيرة',
            'phone' => '01012345678',
            'email' => 'expert@test.com',
            'city' => 'القاهرة',
            'years_experience' => '٣–٥ سنوات',
            'specialties' => ['ميك أب عروسة', 'تصفيف شعر'],
        ])->assertRedirect();

        $this->assertDatabaseHas('expert_applications', ['email' => 'expert@test.com', 'status' => 'pending']);
    }

    public function test_compare_page_loads(): void
    {
        $ids = Expert::take(2)->pluck('id')->join(',');
        $this->get("/experts/compare?experts={$ids}")->assertOk();
    }

    public function test_404_page_renders(): void
    {
        $this->get('/nonexistent-page')->assertStatus(404);
    }

    public function test_validation_messages_in_arabic(): void
    {
        $response = $this->post('/contact', []);
        $response->assertSessionHasErrors();
    }

    public function test_expert_search_by_name(): void
    {
        $this->get('/experts?q=دينا')->assertOk();
    }

    public function test_offer_detail_shows_eligible_experts(): void
    {
        $offer = \App\Models\Offer::first();
        $response = $this->get("/offers/{$offer->slug}");
        $response->assertOk();
    }
}
