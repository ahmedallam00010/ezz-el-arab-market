<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseReturnController extends Controller
{
    public function create(Purchase $purchase)
    {
        $purchase->load([
            'supplier',
            'items.product',
            'items.productVariant',
        ]);

        return view('purchase_returns.create', compact('purchase'));
    }

    public function edit(PurchaseReturn $purchaseReturn)
{
    $purchaseReturn->load([
        'purchase.supplier',
        'purchase.items.product',
        'purchase.items.productVariant',
        'items',
    ]);

    $purchase = $purchaseReturn->purchase;

    $returnedItems = $purchaseReturn->items->keyBy('purchase_item_id');

    return view('purchase_returns.create', compact(
        'purchase',
        'purchaseReturn',
        'returnedItems'
    ));
}

public function update(Request $request, PurchaseReturn $purchaseReturn)
{
    $validated = $request->validate([
        'returned_at' => ['required', 'date'],
        'reason' => ['nullable', 'string'],
        'items' => ['required', 'array'],
        'items.*.purchase_item_id' => [
            'required',
            'integer',
            'distinct',
            'exists:purchase_items,id',
        ],
        'items.*.quantity' => ['required', 'numeric', 'min:0'],
    ]);

    DB::transaction(function () use ($validated, $purchaseReturn) {

        $return = PurchaseReturn::whereKey($purchaseReturn->id)
            ->lockForUpdate()
            ->firstOrFail();

        $purchase = Purchase::whereKey($return->purchase_id)
            ->lockForUpdate()
            ->firstOrFail();

        $purchaseItems = PurchaseItem::where('purchase_id', $purchase->id)
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        $oldItems = PurchaseReturnItem::where(
            'purchase_return_id',
            $return->id
        )->lockForUpdate()->get();

        // أولاً: عكس تأثير المرتجع القديم
        foreach ($oldItems as $oldItem) {

            $purchaseItem = $purchaseItems->get($oldItem->purchase_item_id);

            if (!$purchaseItem) {
                throw ValidationException::withMessages([
                    'items' => 'تعذر العثور على صنف تابع للفاتورة.',
                ]);
            }

            $variant = $purchaseItem->productVariant()
                ->lockForUpdate()
                ->first();

            if (!$variant) {
                throw ValidationException::withMessages([
                    'items' => "عبوة الصنف {$purchaseItem->product_name} غير موجودة.",
                ]);
            }

            $quantity = (float) $oldItem->quantity;
            $stockBefore = (float) $variant->stock_quantity;
            $stockAfter = $stockBefore + $quantity;

            $variant->update([
                'stock_quantity' => $stockAfter,
            ]);

            $purchaseItem->update([
                'returned_quantity' =>
                    (float) $purchaseItem->returned_quantity - $quantity,
            ]);

            $variant->stockMovements()->create([
                'product_id' => $purchaseItem->product_id,
                'user_id' => Auth::id(),
                'movement_type' => 'in',
                'quantity' => $quantity,
                'unit_cost' => $oldItem->unit_cost,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'reference_type' => 'purchase_return_edit',
                'reference_id' => $return->id,
                'notes' => 'عكس كمية مرتجع قبل التعديل رقم ' . $return->return_number,
                'movement_at' => $validated['returned_at'],
            ]);
        }

        // ثانياً: تجهيز الكميات الجديدة
        $selectedItems = collect($validated['items'])
            ->filter(fn ($item) => (float) $item['quantity'] > 0);

        if ($selectedItems->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'يجب إدخال كمية مرتجعة لصنف واحد على الأقل.',
            ]);
        }

        $subtotal = (float) $purchase->subtotal;
        $invoiceDiscount = (float) $purchase->discount_amount;

        if ($subtotal <= 0) {
            throw ValidationException::withMessages([
                'items' => 'لا يمكن حساب قيمة المرتجع لهذه الفاتورة.',
            ]);
        }

        $returnItems = [];
        $returnTotal = 0;

        foreach ($selectedItems as $selectedItem) {

            $purchaseItem = $purchaseItems->get(
                $selectedItem['purchase_item_id']
            );

            if (!$purchaseItem) {
                throw ValidationException::withMessages([
                    'items' => 'أحد الأصناف لا يتبع فاتورة الشراء المحددة.',
                ]);
            }

            $quantity = (float) $selectedItem['quantity'];

            $availableQuantity = (float) $purchaseItem->quantity
                - (float) $purchaseItem->returned_quantity;

            if ($quantity > $availableQuantity) {
                throw ValidationException::withMessages([
                    'items' => "الكمية المرتجعة من {$purchaseItem->product_name} أكبر من المتاح.",
                ]);
            }

            $variant = $purchaseItem->productVariant()
                ->lockForUpdate()
                ->first();

            if (!$variant) {
                throw ValidationException::withMessages([
                    'items' => "عبوة الصنف {$purchaseItem->product_name} غير موجودة.",
                ]);
            }

            if ((float) $variant->stock_quantity < $quantity) {
                throw ValidationException::withMessages([
                    'items' => "المخزون الحالي من {$purchaseItem->product_name} أقل من الكمية المطلوب إرجاعها.",
                ]);
            }

            $itemOriginalTotal = (float) $purchaseItem->total;

            $itemDiscount = round(
                $invoiceDiscount * ($itemOriginalTotal / $subtotal),
                2
            );

            $itemNetTotal = round(
                $itemOriginalTotal - $itemDiscount,
                2
            );

            $originalQuantity = (float) $purchaseItem->quantity;
            $alreadyReturned = (float) $purchaseItem->returned_quantity;

            $previousReturnValue = $originalQuantity > 0
                ? round(
                    $itemNetTotal * ($alreadyReturned / $originalQuantity),
                    2
                )
                : 0;

            $newReturnedQuantity = $alreadyReturned + $quantity;

            if ($newReturnedQuantity >= $originalQuantity) {
                $itemReturnTotal = round(
                    $itemNetTotal - $previousReturnValue,
                    2
                );
            } else {
                $itemReturnTotal = round(
                    $itemNetTotal * ($quantity / $originalQuantity),
                    2
                );
            }

            $returnTotal += $itemReturnTotal;

            $returnItems[] = [
                'purchase_item' => $purchaseItem,
                'variant' => $variant,
                'quantity' => $quantity,
                'unit_cost' => (float) $purchaseItem->unit_cost,
                'total' => $itemReturnTotal,
            ];
        }

        $returnTotal = round($returnTotal, 2);

        // ثالثاً: حفظ المرتجع بالقيم الجديدة
        $return->update([
            'total' => $returnTotal,
            'reason' => $validated['reason'] ?? null,
            'returned_at' => $validated['returned_at'],
        ]);

        // حذف تفاصيل المرتجع القديمة فقط، وليس حركات المخزون
        $return->items()->delete();

        foreach ($returnItems as $item) {

            $purchaseItem = $item['purchase_item'];
            $variant = $item['variant'];
            $quantity = $item['quantity'];

            PurchaseReturnItem::create([
                'purchase_return_id' => $return->id,
                'purchase_item_id' => $purchaseItem->id,
                'product_id' => $purchaseItem->product_id,
                'product_variant_id' => $variant->id,
                'product_name' => $purchaseItem->product_name,
                'barcode' => $purchaseItem->barcode,
                'unit' => $purchaseItem->unit,
                'quantity' => $quantity,
                'unit_cost' => $item['unit_cost'],
                'total' => $item['total'],
            ]);

            $stockBefore = (float) $variant->stock_quantity;
            $stockAfter = $stockBefore - $quantity;

            $variant->update([
                'stock_quantity' => $stockAfter,
            ]);

            $purchaseItem->update([
                'returned_quantity' =>
                    (float) $purchaseItem->returned_quantity + $quantity,
            ]);

            $variant->stockMovements()->create([
                'product_id' => $purchaseItem->product_id,
                'user_id' => Auth::id(),
                'movement_type' => 'out',
                'quantity' => $quantity,
                'unit_cost' => $item['unit_cost'],
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'reference_type' => 'purchase_return',
                'reference_id' => $return->id,
                'notes' => 'تعديل مرتجع مشتريات رقم ' . $return->return_number,
                'movement_at' => $validated['returned_at'],
            ]);
        }

        // رابعاً: تعديل رصيد الفاتورة بالفرق بين القيمة القديمة والجديدة
        $purchase->update([
            'remaining_amount' => round(
                (float) $purchase->remaining_amount
                + (float) $purchaseReturn->total
                - $returnTotal,
                2
            ),
        ]);
    });

    return redirect()
        ->route('purchase-returns.index')
        ->with('success', 'تم تعديل المرتجع وتحديث المخزون وحساب الفاتورة بنجاح.');
}

    public function destroy(PurchaseReturn $purchaseReturn)
    {
        DB::transaction(function () use ($purchaseReturn) {
            $return = PurchaseReturn::whereKey($purchaseReturn->id)
                ->lockForUpdate()
                ->firstOrFail();

            $purchase = Purchase::whereKey($return->purchase_id)
                ->lockForUpdate()
                ->firstOrFail();

            $items = PurchaseReturnItem::where('purchase_return_id', $return->id)
                ->lockForUpdate()
                ->get();

            foreach ($items as $returnItem) {
                $purchaseItem = PurchaseItem::whereKey($returnItem->purchase_item_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $variant = $purchaseItem->productVariant()
                    ->lockForUpdate()
                    ->first();

                if (!$variant) {
                    throw ValidationException::withMessages([
                        'return' => "تعذر حذف المرتجع لأن عبوة الصنف {$returnItem->product_name} غير موجودة.",
                    ]);
                }

                $quantity = (float) $returnItem->quantity;
                $stockBefore = (float) $variant->stock_quantity;
                $stockAfter = $stockBefore + $quantity;

                // إلغاء أثر المرتجع على المخزون وإرجاع الكمية للمخزن.
                $variant->update(['stock_quantity' => $stockAfter]);
                $purchaseItem->update([
                    'returned_quantity' => max(0, (float) $purchaseItem->returned_quantity - $quantity),
                ]);

                // تسجيل حركة عكسية للحفاظ على سجل حركة المخزون.
                $variant->stockMovements()->create([
                    'product_id' => $purchaseItem->product_id,
                    'user_id' => Auth::id(),
                    'movement_type' => 'in',
                    'quantity' => $quantity,
                    'unit_cost' => (float) $returnItem->unit_cost,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reference_type' => 'purchase_return_delete',
                    'reference_id' => $return->id,
                    'notes' => 'عكس حذف مرتجع مشتريات رقم ' . $return->return_number,
                    'movement_at' => now(),
                ]);
            }

            // قيمة المرتجع كانت قد زادت المبلغ المتبقي للمورد؛ نعكس هذا الأثر.
            $purchase->update([
                'remaining_amount' => round(
                    (float) $purchase->remaining_amount - (float) $return->total,
                    2
                ),
            ]);

            $return->delete();
        });

        return redirect()
            ->route('purchase-returns.index')
            ->with('success', 'تم حذف المرتجع وإعادة الكميات للمخزون وتحديث حساب فاتورة الشراء.');
    }

    public function index(Request $request)
{
    $query = PurchaseReturn::with([
        'purchase',
        'supplier',
        'user',
    ]);

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('return_number', 'like', "%{$search}%")
                ->orWhereHas('purchase', function ($purchaseQuery) use ($search) {
                    $purchaseQuery->where('invoice_number', 'like', "%{$search}%");
                })
                ->orWhereHas('supplier', function ($supplierQuery) use ($search) {
                    $supplierQuery->where('name', 'like', "%{$search}%");
                });
        });
    }

    $returns = $query
        ->latest('returned_at')
        ->paginate(15)
        ->withQueryString();

    return view('purchase_returns.index', compact('returns'));
}

    public function store(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'returned_at' => ['required', 'date'],
            'reason' => ['nullable', 'string'],
            'items' => ['required', 'array'],
            'items.*.purchase_item_id' => [
                'required',
                'integer',
                'distinct',
                'exists:purchase_items,id',
            ],
            'items.*.quantity' => ['required', 'numeric', 'min:0'],
        ]);

        $return = DB::transaction(function () use ($validated, $purchase) {

            $purchase = Purchase::whereKey($purchase->id)
                ->lockForUpdate()
                ->firstOrFail();

            $purchaseItems = PurchaseItem::where('purchase_id', $purchase->id)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $selectedItems = collect($validated['items'])
                ->filter(fn ($item) => (float) $item['quantity'] > 0);

            if ($selectedItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'items' => 'يجب إدخال كمية مرتجعة لصنف واحد على الأقل.',
                ]);
            }

            $subtotal = (float) $purchase->subtotal;
            $invoiceDiscount = (float) $purchase->discount_amount;

            if ($subtotal <= 0) {
                throw ValidationException::withMessages([
                    'items' => 'لا يمكن حساب قيمة المرتجع لهذه الفاتورة.',
                ]);
            }

            $returnItems = [];
            $returnTotal = 0;

            foreach ($selectedItems as $selectedItem) {

                $purchaseItem = $purchaseItems->get(
                    $selectedItem['purchase_item_id']
                );

                if (!$purchaseItem) {
                    throw ValidationException::withMessages([
                        'items' => 'أحد الأصناف لا يتبع فاتورة الشراء المحددة.',
                    ]);
                }

                $quantity = (float) $selectedItem['quantity'];

                $availableQuantity = (float) $purchaseItem->quantity
                    - (float) $purchaseItem->returned_quantity;

                if ($quantity > $availableQuantity) {
                    throw ValidationException::withMessages([
                        'items' => "الكمية المرتجعة من {$purchaseItem->product_name} أكبر من الكمية المتاحة للمرتجع.",
                    ]);
                }

                $variant = null;

                if ($purchaseItem->product_variant_id) {
                    $variant = $purchaseItem->productVariant()
                        ->lockForUpdate()
                        ->first();
                }

                if (!$variant) {
                    throw ValidationException::withMessages([
                        'items' => "عبوة الصنف {$purchaseItem->product_name} غير موجودة.",
                    ]);
                }

                if ((float) $variant->stock_quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "المخزون الحالي من {$purchaseItem->product_name} أقل من الكمية المطلوب إرجاعها.",
                    ]);
                }

                $itemOriginalTotal = (float) $purchaseItem->total;

                $itemDiscount = $subtotal > 0
                    ? round(
                        $invoiceDiscount * ($itemOriginalTotal / $subtotal),
                        2
                    )
                    : 0;

                $itemNetTotal = round(
                    $itemOriginalTotal - $itemDiscount,
                    2
                );

                $originalQuantity = (float) $purchaseItem->quantity;
                $alreadyReturned = (float) $purchaseItem->returned_quantity;

                $previousReturnValue = $originalQuantity > 0
                    ? round(
                        $itemNetTotal * ($alreadyReturned / $originalQuantity),
                        2
                    )
                    : 0;

                $newReturnedQuantity = $alreadyReturned + $quantity;

                if ($newReturnedQuantity >= $originalQuantity) {
                    $itemReturnTotal = round(
                        $itemNetTotal - $previousReturnValue,
                        2
                    );
                } else {
                    $itemReturnTotal = round(
                        $itemNetTotal * ($quantity / $originalQuantity),
                        2
                    );
                }

                $returnTotal += $itemReturnTotal;

                $returnItems[] = [
                    'purchase_item' => $purchaseItem,
                    'variant' => $variant,
                    'quantity' => $quantity,
                    'unit_cost' => (float) $purchaseItem->unit_cost,
                    'total' => $itemReturnTotal,
                ];
            }

            $returnTotal = round($returnTotal, 2);

            $return = PurchaseReturn::create([
                'purchase_id' => $purchase->id,
                'supplier_id' => $purchase->supplier_id,
                'user_id' => Auth::id(),
                'return_number' => 'PR-' . now()->format('YmdHis') . '-' . $purchase->id,
                'total' => $returnTotal,
                'reason' => $validated['reason'] ?? null,
                'returned_at' => $validated['returned_at'],
            ]);

            foreach ($returnItems as $item) {

                $purchaseItem = $item['purchase_item'];
                $variant = $item['variant'];
                $quantity = $item['quantity'];

                PurchaseReturnItem::create([
                    'purchase_return_id' => $return->id,
                    'purchase_item_id' => $purchaseItem->id,
                    'product_id' => $purchaseItem->product_id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $purchaseItem->product_name,
                    'barcode' => $purchaseItem->barcode,
                    'unit' => $purchaseItem->unit,
                    'quantity' => $quantity,
                    'unit_cost' => $item['unit_cost'],
                    'total' => $item['total'],
                ]);

                $stockBefore = (float) $variant->stock_quantity;
                $stockAfter = $stockBefore - $quantity;

                $variant->update([
                    'stock_quantity' => $stockAfter,
                ]);

                $purchaseItem->update([
                    'returned_quantity' =>
                        (float) $purchaseItem->returned_quantity + $quantity,
                ]);

                $variant->stockMovements()->create([
                    'product_id' => $purchaseItem->product_id,
                    'user_id' => Auth::id(),
                    'movement_type' => 'out',
                    'quantity' => $quantity,
                    'unit_cost' => $item['unit_cost'],
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reference_type' => 'purchase_return',
                    'reference_id' => $return->id,
                    'notes' => 'مرتجع مشتريات رقم ' . $return->return_number,
                    'movement_at' => $validated['returned_at'],
                ]);
            }

        $purchase->update([
            'remaining_amount' => round(
                (float) $purchase->remaining_amount - $returnTotal,
                2
            ),
        ]);

            return $return;
        });

        return redirect()
            ->route('purchases.show', $purchase->id)
            ->with('success', 'تم حفظ مرتجع المشتريات وتحديث المخزون والحساب بنجاح.');
    }
}
