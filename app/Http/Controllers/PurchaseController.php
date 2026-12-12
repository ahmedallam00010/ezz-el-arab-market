<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Models\SupplierPayment;

class PurchaseController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'supplier' => ['nullable', 'string', 'max:255'],
        ]);

        $purchases = Purchase::with(['supplier', 'user'])
            ->when(!empty($filters['from']), fn ($query) => $query->whereDate('purchased_at', '>=', $filters['from']))
            ->when(!empty($filters['to']), fn ($query) => $query->whereDate('purchased_at', '<=', $filters['to']))
            ->when(!empty($filters['supplier']), function ($query) use ($filters) {
                $term = trim($filters['supplier']);
                $query->where(function ($supplierQuery) use ($term) {
                    $supplierQuery->where('supplier_name', 'like', '%' . $term . '%')
                        ->orWhereHas('supplier', fn ($related) => $related->where('name', 'like', '%' . $term . '%'));
                });
            })
            ->latest('purchased_at')
            ->paginate(15)
            ->withQueryString();

        return view('purchases.index', compact('purchases', 'filters'));
    }

    public function create(): View
    {
        $suppliers = Supplier::where('is_active', true)
            ->orderBy('name')
            ->get();

        $categories = \App\Models\Category::where('is_active', true)
            ->orderBy('sort_order')->orderBy('name')->get();

        $products = Product::with([
            'category',
            'variants' => function ($query) {
                $query->where('is_active', true);
            }
        ])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $invoiceNumber = $this->nextInvoiceNumber();

        return view('purchases.create', compact('suppliers', 'products', 'categories', 'invoiceNumber'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'purchased_at' => ['required', 'date'],
            'discount_amount' => ['required', 'numeric', 'min:0'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.product_variant_id' => ['required', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0'],
        ]);

        $purchase = DB::transaction(function () use ($validated) {
            // Generate the invoice number on the server so users cannot reuse an existing number.
            $invoiceNumber = $this->nextInvoiceNumber();
            $supplier = !empty($validated['supplier_id'])
                ? Supplier::findOrFail($validated['supplier_id'])
                : null;

            $subtotal = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                $variant = $product->variants()
                    ->where('id', $item['product_variant_id'])
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();

                if (!$variant) {
                    throw ValidationException::withMessages([
                        'items' => 'إحدى العبوات المختارة لا تتبع المنتج المحدد أو غير نشطة.',
                    ]);
                }

                $quantity = (float) $item['quantity'];
                $unitCost = (float) $item['unit_cost'];
                $itemTotal = round($quantity * $unitCost, 2);

                $subtotal += $itemTotal;

                $itemsData[] = [
                    'product' => $product,
                    'variant' => $variant,
                    'quantity' => $quantity,
                    'unit_cost' => $unitCost,
                    'total' => $itemTotal,
                ];
            }

            $subtotal = round($subtotal, 2);
            $discount = (float) $validated['discount_amount'];

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount_amount' => 'الخصم لا يمكن أن يكون أكبر من إجمالي الفاتورة.',
                ]);
            }

            $total = round($subtotal - $discount, 2);
            $paidAmount = (float) $validated['paid_amount'];

            if ($paidAmount > $total) {
                throw ValidationException::withMessages([
                    'paid_amount' => 'المبلغ المدفوع لا يمكن أن يكون أكبر من صافي الفاتورة.',
                ]);
            }

            $purchase = Purchase::create([
                'invoice_number' => $invoiceNumber,
                'supplier_id' => $supplier->id,
                'supplier_name' => $supplier?->name ?? 'مورد غير محدد',
                'supplier_phone' => $supplier?->phone,
                'user_id' => Auth::id(),
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'total' => $total,
                'paid_amount' => $paidAmount,
                'remaining_amount' => round($total - $paidAmount, 2),
                'status' => 'received',
                'purchased_at' => $validated['purchased_at'],
            ]);

            foreach ($itemsData as $item) {
                $product = $item['product'];
                $variant = $item['variant'];

                $stockBefore = (float) $variant->stock_quantity;
                $stockAfter = $stockBefore + $item['quantity'];

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $product->name,
                    'barcode' => $variant->barcode,
                    'unit' => $variant->unit,
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'discount_amount' => 0,
                    'total' => $item['total'],
                ]);

                $variant->update([
                    'stock_quantity' => $stockAfter,
                    'purchase_price' => $item['unit_cost'],
                ]);

                $variant->stockMovements()->create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'movement_type' => 'in',
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reference_type' => 'purchase',
                    'reference_id' => $purchase->id,
                    'notes' => 'وارد من فاتورة شراء رقم ' . $purchase->invoice_number,
                    'movement_at' => $validated['purchased_at'],
                ]);
            }

            return $purchase;
        });

        return redirect()
            ->route('purchases.index')
            ->with('success', 'تم حفظ فاتورة الشراء وتحديث المخزون بنجاح.');
    }

/** Return the next unused sequential purchase invoice number. */
private function nextInvoiceNumber(): string
{
    $maxNumber = 0;

    foreach (Purchase::query()->pluck('invoice_number') as $existingNumber) {
        if (preg_match('/(\d+)\s*$/', (string) $existingNumber, $matches)) {
            $maxNumber = max($maxNumber, (int) $matches[1]);
        }
    }

    $candidate = (string) ($maxNumber + 1);
    while (Purchase::where('invoice_number', $candidate)->exists()) {
        $maxNumber++;
        $candidate = (string) ($maxNumber + 1);
    }

    return $candidate;
}

public function destroy(Purchase $purchase)
{
    try {
        DB::transaction(function () use ($purchase) {
            $lockedPurchase = Purchase::whereKey($purchase->id)
                ->lockForUpdate()
                ->firstOrFail();

            // لا نحذف فاتورة لها مرتجعات حتى لا نفقد السجل المالي وتفاصيل المرتجع.
            if ($lockedPurchase->returns()->exists()) {
                throw ValidationException::withMessages([
                    'purchase' => 'لا يمكن حذف الفاتورة لوجود مرتجعات مرتبطة بها. احذف/عالج المرتجعات أولاً.',
                ]);
            }

            // الحذف يقتصر على بيانات الفاتورة وبنودها. لا نلمس كميات المخزون
            // ولا نحذف سجل حركات المخزون. دفعات المورد تبقى محفوظة ويُفصل ربطها بالفاتورة
            // تلقائياً حسب إعداد nullOnDelete في قاعدة البيانات.
            $lockedPurchase->delete();
        });
    } catch (ValidationException $exception) {
        return redirect()
            ->route('purchases.index')
            ->withErrors($exception->errors());
    }

    return redirect()
        ->route('purchases.index')
        ->with('success', 'تم حذف بيانات فاتورة المشتريات فقط، ولم يتم تغيير كميات المخزون.');
}

public function show(Purchase $purchase): View
{
    $purchase->load([
        'supplier',
        'user',
        'items.product',
        'items.productVariant',
        'payments',
        'returns.user',
        'returns.items',
    ]);

    return view('purchases.show', compact('purchase'));
}

    public function storePayment(Request $request, Purchase $purchase)
{
    $validated = $request->validate([
        'amount' => ['required', 'numeric', 'gt:0'],
        'payment_method' => ['required', 'string', 'max:255'],
        'reference_number' => ['nullable', 'string', 'max:255'],
        'notes' => ['nullable', 'string', 'max:1000'],
        'paid_at' => ['required', 'date'],
    ]);

    DB::transaction(function () use ($validated, $purchase) {

        $purchase = Purchase::whereKey($purchase->id)
            ->lockForUpdate()
            ->firstOrFail();

        $amount = (float) $validated['amount'];
        $remaining = (float) $purchase->remaining_amount;

        if ($amount > $remaining) {
            throw ValidationException::withMessages([
                'amount' => 'المبلغ المدفوع أكبر من المبلغ المتبقي على الفاتورة.',
            ]);
        }

        SupplierPayment::create([
            'supplier_id' => $purchase->supplier_id,
            'purchase_id' => $purchase->id,
            'user_id' => Auth::id(),
            'amount' => $amount,
            'payment_method' => $validated['payment_method'],
            'reference_number' => $validated['reference_number'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'paid_at' => $validated['paid_at'],
        ]);

        $purchase->update([
            'paid_amount' => (float) $purchase->paid_amount + $amount,
            'remaining_amount' => $remaining - $amount,
        ]);
    });

    return redirect()
        ->route('purchases.show', $purchase->id)
        ->with('success', 'تم تسجيل الدفعة وتحديث رصيد الفاتورة بنجاح.');
}
}
