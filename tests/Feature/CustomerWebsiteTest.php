<?php

namespace Tests\Feature;

use App\Models\{User, Expert, Service, BridalPackage, Offer, Booking, ExpertAvailabilitySlot, Location, ContactMessage, ExpertLevel};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_homepage_loads(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('Shine');
    }

    public function test_services_page_loads(): void
    {
        $response = $this->get('/services');
        $response->assertOk();
    }

    public function test_service_detail_loads(): void
    {
        $service = Service::first();
        $response = $this->get("/services/{$service->slug}");
        $response->assertOk();
        $response->assertSee($service->name_ar);
    }

    public function test_experts_page_loads(): void
    {
        $response = $this->get('/experts');
        $response->assertOk();
    }

    public function test_experts_page_filters(): void
    {
        $response = $this->get('/experts?delivery_method=home&sort=rating');
        $response->assertOk();
    }

    public function test_expert_profile_loads(): void
    {
        $expert = Expert::first();
        $response = $this->get("/experts/{$expert->slug}");
        $response->assertOk();
        $response->assertSee($expert->name);
    }

    public function test_bridal_packages_page_loads(): void
    {
        $response = $this->get('/bridal-packages');
        $response->assertOk();
    }

    public function test_bridal_package_detail_loads(): void
    {
        $pkg = BridalPackage::first();
        $response = $this->get("/bridal-packages/{$pkg->slug}");
        $response->assertOk();
    }

    public function test_offers_page_loads(): void
    {
        $response = $this->get('/offers');
        $response->assertOk();
    }

    public function test_offer_detail_loads(): void
    {
        $offer = Offer::first();
        $response = $this->get("/offers/{$offer->slug}");
        $response->assertOk();
    }

    public function test_how_it_works_page_loads(): void
    {
        $response = $this->get('/how-it-works');
        $response->assertOk();
    }

    public function test_help_page_loads(): void
    {
        $response = $this->get('/help');
        $response->assertOk();
    }

    public function test_contact_page_loads(): void
    {
        $response = $this->get('/contact');
        $response->assertOk();
    }

    public function test_contact_form_stores_message(): void
    {
        $response = $this->post('/contact', [
            'name' => 'تست',
            'email' => 'test@example.com',
            'phone' => '01012345678',
            'inquiry_type' => 'booking',
            'message' => 'استفسار عن الحجز.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contact_messages', ['email' => 'test@example.com']);
    }

    public function test_login_page_loads(): void
    {
        $response = $this->get('/login');
        $response->assertOk();
    }

    public function test_register_page_loads(): void
    {
        $response = $this->get('/register');
        $response->assertOk();
    }

    public function test_booking_flow_creates_booking(): void
    {
        Storage::fake('public');

        $expert = Expert::with('services', 'availabilitySlots')->first();
        $service = $expert->services->first();
        $slot = $expert->availabilitySlots()->available()->first();
        $location = Location::first();

        if (!$service || !$slot) {
            $this->markTestSkipped('No service or slot available for booking test.');
        }

        // Step 1: Select service
        $this->get("/booking/service?expert={$expert->id}")->assertOk();
        $this->post('/booking/service', ['service_id' => $service->id])->assertRedirect(route('booking.time'));

        // Step 2: Select time
        $this->get('/booking/time')->assertOk();
        $this->post('/booking/time', ['slot_id' => $slot->id])->assertRedirect(route('booking.location'));

        // Step 3: Select location
        $this->get('/booking/location')->assertOk();
        $this->post('/booking/location', [
            'delivery_method' => 'home',
            'location_id' => $location->id,
            'address_line' => 'شارع الثورة',
        ])->assertRedirect(route('booking.summary'));

        // Step 4: Summary & confirm
        $this->get('/booking/summary')->assertOk();
        $response = $this->post('/booking/confirm', [
            'customer_name' => 'سارة أحمد',
            'customer_phone' => '01012345678',
            'customer_email' => 'sara@example.com',
            'payment_method' => 'instapay',
            'deposit_receipt' => UploadedFile::fake()->image('receipt.jpg'),
            'deposit_transfer_reference' => 'TXN-123',
        ]);

        $booking = Booking::orderByDesc('id')->first();
        $this->assertNotNull($booking);
        $this->assertEquals($expert->id, $booking->expert_id);
        $this->assertEquals('pending', $booking->payment_status);
        $this->assertNotNull($booking->deposit_receipt_path);
        $this->assertStringStartsWith('SS-', $booking->booking_reference);
        $response->assertRedirect(route('booking.success', $booking));
    }

    public function test_homepage_search_redirects_with_query(): void
    {
        $response = $this->get('/experts?service=makeup-events&location=heliopolis');
        $response->assertOk();
    }

    public function test_my_bookings_requires_auth(): void
    {
        $response = $this->get('/my-bookings');
        $response->assertRedirect(route('login'));
    }

    public function test_my_bookings_loads_for_authenticated_user(): void
    {
        $user = User::first();
        $response = $this->actingAs($user)->get('/my-bookings');
        $response->assertOk();
    }
}
