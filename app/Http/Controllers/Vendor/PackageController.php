<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorClient;
use App\Models\VendorClientMembership;
use App\Models\VendorMembershipUsage;
use App\Models\VendorPackage;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $expert = $request->user()->expert;

        return view('vendor.packages.index', [
            'packages' => VendorPackage::where('expert_id', $expert->id)->with('services')->latest()->get(),
            'memberships' => VendorClientMembership::where('expert_id', $expert->id)->with('client', 'package')->latest()->paginate(15),
            'services' => $expert->services()->orderBy('name_ar')->get(),
            'clients' => VendorClient::where('expert_id', $expert->id)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $expert = $request->user()->expert;
        $validated = $request->validate([
            'name' => 'required|string|max:160',
            'type' => 'required|in:package,membership,gift_card,bridal',
            'description' => 'nullable|string|max:1000',
            'session_count' => 'nullable|integer|min:0',
            'validity_days' => 'nullable|integer|min:0',
            'price' => 'required|numeric|min:0',
            'deposit_amount' => 'nullable|numeric|min:0',
            'services' => 'nullable|array',
        ]);

        $package = VendorPackage::create($validated + ['expert_id' => $expert->id, 'is_active' => $request->boolean('is_active', true)]);
        $package->services()->sync(collect($validated['services'] ?? [])->mapWithKeys(fn ($id) => [$id => ['quantity' => 1]])->all());

        return back()->with('success', 'تم حفظ الباقة.');
    }

    public function sellMembership(Request $request)
    {
        $expert = $request->user()->expert;
        $validated = $request->validate([
            'vendor_client_id' => 'required|exists:vendor_clients,id',
            'vendor_package_id' => 'required|exists:vendor_packages,id',
            'paid_amount' => 'nullable|numeric|min:0',
        ]);
        $package = VendorPackage::where('expert_id', $expert->id)->findOrFail($validated['vendor_package_id']);

        VendorClientMembership::create([
            'expert_id' => $expert->id,
            'vendor_client_id' => $validated['vendor_client_id'],
            'vendor_package_id' => $package->id,
            'code' => 'MEM-' . now()->format('ymdHis') . '-' . $expert->id,
            'status' => 'active',
            'sessions_total' => $package->session_count ?? 0,
            'sessions_used' => 0,
            'starts_on' => now()->toDateString(),
            'expires_on' => $package->validity_days ? now()->addDays($package->validity_days)->toDateString() : null,
            'paid_amount' => $validated['paid_amount'] ?? $package->price,
        ]);

        return back()->with('success', 'تم بيع الباقة للعميلة.');
    }

    public function useMembership(Request $request, VendorClientMembership $membership)
    {
        $expert = $request->user()->expert;
        abort_unless($membership->expert_id === $expert->id, 403);

        $validated = $request->validate([
            'sessions_used' => 'required|integer|min:1|max:20',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($membership->status !== 'active' || $membership->remaining_sessions < $validated['sessions_used']) {
            return back()->withErrors(['sessions_used' => 'لا توجد جلسات كافية في هذه العضوية.']);
        }

        VendorMembershipUsage::create([
            'expert_id' => $expert->id,
            'vendor_client_membership_id' => $membership->id,
            'sessions_used' => $validated['sessions_used'],
            'notes' => $validated['notes'] ?? null,
            'used_at' => now(),
        ]);

        $membership->increment('sessions_used', $validated['sessions_used']);
        if ($membership->fresh()->remaining_sessions === 0) {
            $membership->update(['status' => 'completed']);
            $expert->notifications()->create([
                'type' => 'membership.completed',
                'title' => 'انتهت جلسات عضوية',
                'body' => "عضوية {$membership->client?->name} اكتملت. يمكن اقتراح تجديد الباقة.",
                'priority' => 'normal',
                'action_url' => route('vendor.packages.index'),
            ]);
        }

        return back()->with('success', 'تم تسجيل استخدام الجلسة.');
    }
}
