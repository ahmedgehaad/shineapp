<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorClient;
use App\Models\VendorWaitlistEntry;
use Illuminate\Http\Request;

class WaitlistController extends Controller
{
    public function index(Request $request)
    {
        $expert = $request->user()->expert;

        return view('vendor.waitlist.index', [
            'entries' => VendorWaitlistEntry::where('expert_id', $expert->id)->with('service', 'client')->orderBy('priority')->latest()->paginate(20),
            'services' => $expert->services()->orderBy('name_ar')->get(),
            'clients' => VendorClient::where('expert_id', $expert->id)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $expert = $request->user()->expert;
        $validated = $request->validate([
            'service_id' => 'nullable|exists:services,id',
            'vendor_client_id' => 'nullable|exists:vendor_clients,id',
            'customer_name' => 'required|string|max:120',
            'customer_phone' => 'required|string|max:30',
            'preferred_date' => 'nullable|date',
            'preferred_from' => 'nullable',
            'preferred_to' => 'nullable',
            'priority' => 'required|integer|min:1|max:5',
            'notes' => 'nullable|string|max:1000',
        ]);

        VendorWaitlistEntry::create($validated + ['expert_id' => $expert->id, 'status' => 'waiting']);

        return back()->with('success', 'تم إضافة العميلة لقائمة الانتظار.');
    }

    public function update(Request $request, VendorWaitlistEntry $entry)
    {
        abort_unless($entry->expert_id === $request->user()->expert->id, 403);
        $entry->update($request->validate(['status' => 'required|in:waiting,offered,booked,expired,cancelled']));

        if (in_array($entry->status, ['offered', 'booked'], true)) {
            $entry->expert->notifications()->create([
                'type' => 'waitlist.updated',
                'title' => $entry->status === 'booked' ? 'تم تحويل قائمة انتظار لحجز' : 'تم عرض موعد على قائمة الانتظار',
                'body' => "{$entry->customer_name} - {$entry->preferred_date?->format('Y-m-d')}",
                'priority' => 'normal',
                'action_url' => route('vendor.waitlist.index'),
            ]);
        }

        return back()->with('success', 'تم تحديث حالة الانتظار.');
    }
}
