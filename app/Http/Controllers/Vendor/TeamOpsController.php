<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\VendorAppointment;
use App\Models\VendorStaff;
use App\Models\VendorStaffShift;
use App\Models\VendorStaffTimeOff;
use Illuminate\Http\Request;

class TeamOpsController extends Controller
{
    public function index(Request $request)
    {
        $expert = $request->user()->expert;
        $staffPerformance = VendorStaff::where('expert_id', $expert->id)->get()->mapWithKeys(function ($member) use ($expert) {
            $bookingRevenue = Booking::where('expert_id', $expert->id)
                ->where('vendor_staff_id', $member->id)
                ->where('status', 'completed')
                ->sum('total_amount');
            $appointmentRevenue = VendorAppointment::where('expert_id', $expert->id)
                ->where('vendor_staff_id', $member->id)
                ->where('status', 'completed')
                ->sum('price');
            $noShows = VendorAppointment::where('expert_id', $expert->id)
                ->where('vendor_staff_id', $member->id)
                ->where('status', 'no_show')
                ->count();

            return [$member->id => [
                'completed_count' => Booking::where('expert_id', $expert->id)->where('vendor_staff_id', $member->id)->where('status', 'completed')->count()
                    + VendorAppointment::where('expert_id', $expert->id)->where('vendor_staff_id', $member->id)->where('status', 'completed')->count(),
                'revenue' => $bookingRevenue + $appointmentRevenue,
                'no_shows' => $noShows,
            ]];
        });

        return view('vendor.team-ops.index', [
            'staff' => VendorStaff::where('expert_id', $expert->id)->with('shifts', 'timeOffs', 'commissions')->get(),
            'staffPerformance' => $staffPerformance,
        ]);
    }

    public function storeShift(Request $request)
    {
        $validated = $request->validate([
            'vendor_staff_id' => 'required|exists:vendor_staff,id',
            'shift_date' => 'required|date',
            'starts_at' => 'nullable',
            'ends_at' => 'nullable',
            'status' => 'required|in:scheduled,present,late,absent',
            'notes' => 'nullable|string|max:500',
        ]);
        $staff = VendorStaff::findOrFail($validated['vendor_staff_id']);
        abort_unless($staff->expert_id === $request->user()->expert->id, 403);

        VendorStaffShift::create($validated);

        return back()->with('success', 'تم تسجيل الشيفت.');
    }

    public function storeTimeOff(Request $request)
    {
        $validated = $request->validate([
            'vendor_staff_id' => 'required|exists:vendor_staff,id',
            'starts_on' => 'required|date',
            'ends_on' => 'required|date|after_or_equal:starts_on',
            'reason' => 'nullable|string|max:160',
            'status' => 'required|in:requested,approved,rejected',
        ]);
        $staff = VendorStaff::findOrFail($validated['vendor_staff_id']);
        abort_unless($staff->expert_id === $request->user()->expert->id, 403);

        VendorStaffTimeOff::create($validated);

        return back()->with('success', 'تم تسجيل الإجازة.');
    }
}
