<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorExpense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $expert = auth()->user()->expert;
        $query = $expert->vendorExpenses();

        if ($request->filled('month')) {
            $query->whereMonth('expense_date', $request->month);
        }

        $expenses = $query->latest('expense_date')->paginate(20);

        $monthlyTotal = $expert->vendorExpenses()
            ->whereMonth('expense_date', $request->input('month', now()->month))
            ->sum('amount');

        return view('vendor.expenses.index', compact('expenses', 'monthlyTotal'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:50',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        auth()->user()->expert->vendorExpenses()->create($validated);
        return back()->with('success', 'تم إضافة المصروف.');
    }

    public function destroy(VendorExpense $expense)
    {
        abort_unless($expense->expert_id === auth()->user()->expert->id, 403);
        $expense->delete();
        return back()->with('success', 'تم حذف المصروف.');
    }
}
