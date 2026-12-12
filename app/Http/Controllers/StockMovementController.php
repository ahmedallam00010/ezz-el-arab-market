<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ], ['to.after_or_equal' => 'تاريخ النهاية يجب أن يكون بعد تاريخ البداية.']);

        $movements = StockMovement::with([
            'product',
            'productVariant',
            'user',
        ])
            ->when($request->filled('from'), fn ($query) => $query->whereDate('movement_at', '>=', $request->from))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('movement_at', '<=', $request->to))
            ->orderByDesc('movement_at')
            ->paginate(20)->withQueryString();

        return view('stock-movements.index', compact('movements'));
    }

    public function create()
    {
        $products = \App\Models\Product::with([
            'variants' => function ($query) {
                $query->where('is_active', true);
            }
        ])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('stock-movements.create', compact('products'));
    }

    public function createOut()
{
    $products = \App\Models\Product::with([
        'variants' => function ($query) {
            $query->where('is_active', true);
        }
    ])
        ->where('is_active', true)
        ->orderBy('name')
        ->get();

    return view('stock-movements.create-out', compact('products'));
}

    public function store(Request $request)
{
    $validated = $request->validate([
        'product_id' => ['required', 'exists:products,id'],
        'product_variant_id' => ['required', 'exists:product_variants,id'],
        'quantity' => ['required', 'numeric', 'gt:0'],
        'unit_cost' => ['required', 'numeric', 'min:0'],
        'notes' => ['nullable', 'string', 'max:1000'],
    ], [
        'product_id.required' => 'يجب اختيار المنتج.',
        'product_variant_id.required' => 'يجب اختيار العبوة.',
        'quantity.gt' => 'الكمية يجب أن تكون أكبر من صفر.',
        'unit_cost.min' => 'تكلفة الشراء لا يمكن أن تكون سالبة.',
    ]);

    DB::transaction(function () use ($validated) {
        $product = Product::findOrFail($validated['product_id']);

        $variant = $product->variants()
            ->where('id', $validated['product_variant_id'])
            ->lockForUpdate()
            ->firstOrFail();

        $quantity = (float) $validated['quantity'];
        $stockBefore = (float) $variant->stock_quantity;
        $stockAfter = $stockBefore + $quantity;

        $variant->update([
            'stock_quantity' => $stockAfter,
            'purchase_price' => $validated['unit_cost'],
        ]);

        $variant->stockMovements()->create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'movement_type' => 'in',
            'quantity' => $quantity,
            'unit_cost' => $validated['unit_cost'],
            'stock_before' => $stockBefore,
            'stock_after' => $stockAfter,
            'reference_type' => 'manual_in',
            'reference_id' => null,
            'notes' => $validated['notes'] ?? 'إضافة وارد للمخزون',
            'movement_at' => now(),
        ]);
    });

    return redirect()
        ->route('stock-movements.index')
        ->with('success', 'تم تسجيل الوارد وتحديث المخزون بنجاح.');
}

public function storeOut(Request $request)
{
    $validated = $request->validate([
        'product_id' => 'required|exists:products,id',
        'product_variant_id' => 'required|exists:product_variants,id',
        'quantity' => 'required|numeric|gt:0',
        'notes' => 'nullable|string|max:1000',
    ]);

    DB::transaction(function () use ($validated) {

        $product = Product::findOrFail($validated['product_id']);

        $variant = $product->variants()
            ->where('id', $validated['product_variant_id'])
            ->lockForUpdate()
            ->firstOrFail();

        $stockBefore = (float) $variant->stock_quantity;
        $quantity = (float) $validated['quantity'];
        $stockAfter = $stockBefore - $quantity;

        $settings = \App\Models\StoreSetting::first();

        $allowNegativeStock = $settings
            ? (bool) $settings->allow_negative_stock
            : false;

        if ($stockAfter < 0 && !$allowNegativeStock) {
            throw ValidationException::withMessages([
                'quantity' => 'الكمية المصروفة أكبر من المخزون المتاح. المخزون الحالي: ' . $stockBefore,
            ]);
        }

        $variant->update([
            'stock_quantity' => $stockAfter,
        ]);

        $variant->stockMovements()->create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'movement_type' => 'out',
            'quantity' => $quantity,
            'unit_cost' => $variant->purchase_price,
            'stock_before' => $stockBefore,
            'stock_after' => $stockAfter,
            'reference_type' => 'manual_out',
            'reference_id' => null,
            'notes' => $validated['notes'] ?? 'صرف من المخزون',
            'movement_at' => now(),
        ]);
    });

    return redirect()
        ->route('stock-movements.index')
        ->with('success', 'تم صرف الكمية وتحديث المخزون بنجاح.');
}
}
