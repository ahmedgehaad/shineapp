<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorClient;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $expert = auth()->user()->expert;
        $query = $expert->vendorClients();

        if ($request->filled('q')) {
            $query->where('name', 'like', "%{$request->q}%")
                  ->orWhere('phone', 'like', "%{$request->q}%");
        }

        $clients = $query->latest()->paginate(20);
        return view('vendor.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('vendor.clients.form', ['client' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'notes' => 'nullable|string|max:1000',
            'source' => 'nullable|string|max:50',
        ]);

        auth()->user()->expert->vendorClients()->create($validated);
        return redirect()->route('vendor.clients.index')->with('success', 'تمت إضافة العميلة بنجاح.');
    }

    public function edit(VendorClient $client)
    {
        abort_unless($client->expert_id === auth()->user()->expert->id, 403);
        return view('vendor.clients.form', compact('client'));
    }

    public function update(Request $request, VendorClient $client)
    {
        abort_unless($client->expert_id === auth()->user()->expert->id, 403);
        $client->update($request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'notes' => 'nullable|string|max:1000',
        ]));
        return redirect()->route('vendor.clients.index')->with('success', 'تم تحديث بيانات العميلة بنجاح.');
    }

    public function destroy(VendorClient $client)
    {
        abort_unless($client->expert_id === auth()->user()->expert->id, 403);
        $client->delete();
        return back()->with('success', 'تم حذف العميلة.');
    }
}
