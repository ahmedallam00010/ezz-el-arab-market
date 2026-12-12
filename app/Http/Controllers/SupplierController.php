<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
public function index(Request $request)
{
    $query = Supplier::query()
        ->withSum('purchases as total_purchases', 'total')
        ->withSum('payments as total_payments', 'amount')
        ->withSum('returns as total_returns', 'total');

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    $suppliers = $query
        ->orderBy('name')
        ->paginate(15)
        ->withQueryString();

    return view('suppliers.index', compact('suppliers'));
}

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'opening_balance' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $validated['opening_balance'] = $validated['opening_balance'] ?? 0;
        $validated['is_active'] = true;

        Supplier::create($validated);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'تم إضافة المورد بنجاح.');
    }

    public function edit(Supplier $supplier)
{
    return view('suppliers.edit', compact('supplier'));
}

public function update(Request $request, Supplier $supplier)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'email' => 'nullable|email|max:255',
        'address' => 'nullable|string',
        'opening_balance' => 'nullable|numeric|min:0',
        'notes' => 'nullable|string',
    ]);

    $validated['opening_balance'] = $validated['opening_balance'] ?? 0;

    $supplier->update($validated);

    return redirect()
        ->route('suppliers.index')
        ->with('success', 'تم تحديث بيانات المورد بنجاح.');
}

public function destroy(Supplier $supplier)
{
    if ($supplier->purchases()->exists()
        || $supplier->payments()->exists()
        || $supplier->returns()->exists()) {
        return redirect()
            ->route('suppliers.index')
            ->with('error', 'لا يمكن حذف هذا المورد لوجود فواتير مشتريات أو مدفوعات أو مرتجعات مرتبطة به. يمكنك تعطيله بدلاً من الحذف.');
    }

    $supplier->delete();

    return redirect()
        ->route('suppliers.index')
        ->with('success', 'تم حذف المورد بنجاح.');
}

public function toggleStatus(Supplier $supplier)
{
    $supplier->update([
        'is_active' => !$supplier->is_active,
    ]);

    $message = $supplier->is_active
        ? 'تم تفعيل المورد بنجاح.'
        : 'تم تعطيل المورد بنجاح.';

    return redirect()
        ->route('suppliers.index')
        ->with('success', $message);
}

public function show(Supplier $supplier)
{
    $supplier->load([
        'purchases' => function ($query) {
            $query->latest('purchased_at');
        },
        'payments' => function ($query) {
            $query->latest('paid_at');
        },
        'returns' => function ($query) {
            $query->latest('returned_at');
        },
    ]);

    return view('suppliers.show', compact('supplier'));
}
}
