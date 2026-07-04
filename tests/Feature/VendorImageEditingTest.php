<?php

namespace Tests\Feature;

use App\Models\Expert;
use App\Models\Service;
use App\Services\VendorImageProcessor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VendorImageEditingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('public');
    }

    public function test_vendor_image_processor_crops_service_images_to_display_size(): void
    {
        $path = app(VendorImageProcessor::class)->process(
            UploadedFile::fake()->image('service.png', 400, 900),
            VendorImageProcessor::SERVICE_PRESET,
            'warm'
        );

        Storage::disk('public')->assertExists($path);
        [$width, $height] = getimagesize(Storage::disk('public')->path($path));

        $this->assertSame([1200, 800], [$width, $height]);
    }

    public function test_vendor_can_upload_processed_portfolio_image(): void
    {
        $expert = Expert::whereNotNull('user_id')->firstOrFail();

        $this->actingAs($expert->user)->post(route('vendor.portfolio.store'), [
            'title' => 'Soft bridal look',
            'portfolio_image' => UploadedFile::fake()->image('portfolio.jpg', 1600, 900),
            'image_effect' => 'soft',
            'is_active' => '1',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $item = $expert->portfolioItems()->where('title', 'Soft bridal look')->firstOrFail();

        $this->assertStringStartsWith('/storage/vendor-portfolio/', $item->image_url);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $item->image_url));
    }

    public function test_vendor_service_upload_is_processed_before_saving(): void
    {
        $expert = Expert::whereNotNull('user_id')->firstOrFail();
        $service = Service::whereDoesntHave('experts', fn ($query) => $query->where('experts.id', $expert->id))->first()
            ?? Service::firstOrFail();

        $this->actingAs($expert->user)->post(route('vendor.services.store'), [
            'service_id' => $service->id,
            'price' => 700,
            'duration_minutes' => 90,
            'service_image' => UploadedFile::fake()->image('service.jpg', 500, 500),
            'image_effect' => 'clean',
            'is_salon_available' => '1',
            'is_active' => '1',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $saved = $expert->services()->where('service_id', $service->id)->firstOrFail();

        $this->assertStringStartsWith('vendor-services/', $saved->pivot->image_path);
        Storage::disk('public')->assertExists($saved->pivot->image_path);
    }
}
