<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorNote;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        $notes = auth()->user()->expert->vendorNotes()
            ->orderByDesc('is_pinned')->latest()->paginate(20);
        return view('vendor.notes.index', compact('notes'));
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|string|max:255', 'body' => 'nullable|string|max:5000']);
        auth()->user()->expert->vendorNotes()->create($request->only('title', 'body'));
        return back()->with('success', 'تم إضافة الملاحظة.');
    }

    public function togglePin(VendorNote $note)
    {
        abort_unless($note->expert_id === auth()->user()->expert->id, 403);
        $note->update(['is_pinned' => !$note->is_pinned]);
        return back();
    }

    public function destroy(VendorNote $note)
    {
        abort_unless($note->expert_id === auth()->user()->expert->id, 403);
        $note->delete();
        return back()->with('success', 'تم حذف الملاحظة.');
    }
}
