<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorClient;
use App\Models\VendorClientMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClientCrmController extends Controller
{
    public function show(Request $request, VendorClient $client)
    {
        abort_unless($client->expert_id === $request->user()->expert->id, 403);
        $client->load('profile', 'media', 'memberships.package', 'appointments', 'posSales.items');
        $completedAppointments = $client->appointments->where('status', 'completed');
        $noShows = $client->appointments->where('status', 'no_show');
        $finishedCount = $completedAppointments->count() + $noShows->count();
        $attendanceRate = $finishedCount > 0 ? round(($completedAppointments->count() / $finishedCount) * 100) : 100;
        $lastAppointment = $client->appointments->sortByDesc('starts_at')->first();
        $visitTimeline = $client->appointments
            ->map(fn ($appointment) => [
                'date' => $appointment->starts_at,
                'title' => $appointment->service_name,
                'type' => 'موعد خاص',
                'amount' => $appointment->price,
                'status' => $appointment->status,
            ])
            ->merge($client->posSales->map(fn ($sale) => [
                'date' => $sale->sold_at,
                'title' => $sale->items->pluck('name')->join('، '),
                'type' => 'فاتورة POS',
                'amount' => $sale->total_amount,
                'status' => $sale->payment_status,
            ]))
            ->sortByDesc('date')
            ->values();

        return view('vendor.clients.crm', [
            'client' => $client,
            'attendanceRate' => $attendanceRate,
            'noShows' => $noShows,
            'lastAppointment' => $lastAppointment,
            'visitTimeline' => $visitTimeline,
        ]);
    }

    public function updateProfile(Request $request, VendorClient $client)
    {
        abort_unless($client->expert_id === $request->user()->expert->id, 403);

        $validated = $request->validate([
            'allergies' => 'nullable|string|max:1000',
            'preferences' => 'nullable|string|max:1000',
            'skin_hair_notes' => 'nullable|string|max:1000',
            'birthday' => 'nullable|date',
            'source' => 'nullable|string|max:80',
        ]);

        $client->profile()->updateOrCreate([], $validated);

        return back()->with('success', 'تم تحديث ملف العميلة.');
    }

    public function storeMedia(Request $request, VendorClient $client)
    {
        abort_unless($client->expert_id === $request->user()->expert->id, 403);
        $validated = $request->validate([
            'type' => 'required|in:before,after,reference,formula',
            'title' => 'nullable|string|max:120',
            'image_url' => 'nullable|url|max:500|required_without:image_file',
            'image_file' => 'nullable|image|max:4096|required_without:image_url',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('vendor/client-media', 'public');
            $validated['image_url'] = Storage::url($path);
        }

        unset($validated['image_file']);

        VendorClientMedia::create($validated + ['vendor_client_id' => $client->id]);

        return back()->with('success', 'تم إضافة صورة للملف.');
    }
}
