<?php

namespace App\Http\Controllers;

use App\Models\CustomerReturn;
use App\Models\CustomerReturnItem;
use App\Models\ProductVariant;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CustomerReturnController extends Controller
{
    public function index()
    {
        $returns = CustomerReturn::with(['sale', 'customer', 'user', 'items'])
            ->latest('returned_at')->paginate(20);
        return view('customer-returns.index', compact('returns'));
    }

    public function create(Request $request, Sale $sale)
    {
        abort_unless($sale->status === 'completed', 404);
        $sale->load('items');
        $returned = CustomerReturnItem::whereIn('sale_item_id', $sale->items->pluck('id'))
            ->selectRaw('sale_item_id, SUM(quantity) as returned_quantity')
            ->groupBy('sale_item_id')->pluck('returned_quantity', 'sale_item_id');
        $selectedItemId = $request->query('item_id');
        if ($selectedItemId === null) return redirect()->route('sales.show', $sale);
        if ($selectedItemId !== null) {
            $selectedItem = $sale->items->firstWhere('id', (int) $selectedItemId);
            abort_unless($selectedItem, 404);
            $remaining = (float) $selectedItem->quantity - (float) ($returned[$selectedItem->id] ?? 0);
            abort_unless($remaining > 0, 404);
        }
        return view('customer-returns.create', compact('sale', 'returned', 'selectedItemId'));
    }

    public function store(Request $request, Sale $sale)
    {
        abort_unless($sale->status === 'completed', 404);
        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'numeric', 'min:0'],
            'selected_item_id' => ['required', 'integer'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $return = DB::transaction(function () use ($data, $sale) {
            $lockedSale = Sale::whereKey($sale->id)->lockForUpdate()->firstOrFail();
            $return = CustomerReturn::create([
                'return_number' => 'RET-' . now()->format('YmdHis') . '-' . random_int(10, 99),
                'sale_id' => $lockedSale->id,
                'customer_id' => $lockedSale->customer_id,
                'user_id' => Auth::id(),
                'total' => 0,
                'notes' => $data['notes'] ?? null,
                'returned_at' => now(),
            ]);

            $total = 0;
            $hasItems = false;
            foreach (($data['items'] ?? []) as $saleItemId => $quantityInput) {
                $quantity = (float) ($quantityInput ?? 0);
                if ($quantity <= 0) continue;
                if (!empty($data['selected_item_id']) && (int) $saleItemId !== (int) $data['selected_item_id']) {
                    throw ValidationException::withMessages(['items' => 'يمكن تسجيل مرتجع لصنف واحد فقط في هذه العملية.']);
                }
                $item = SaleItem::where('sale_id', $lockedSale->id)->whereKey($saleItemId)->lockForUpdate()->firstOrFail();
                $alreadyReturned = (float) CustomerReturnItem::where('sale_item_id', $item->id)->sum('quantity');
                $remaining = (float) $item->quantity - $alreadyReturned;
                if ($quantity > $remaining + 0.0001) {
                    throw ValidationException::withMessages(['items.' . $saleItemId => 'كمية المرتجع أكبر من الكمية المتبقية من هذا الصنف.']);
                }
                if (!$item->product_variant_id) {
                    throw ValidationException::withMessages(['items.' . $saleItemId => 'لا يمكن إرجاع هذا الصنف للمخزون لعدم وجود عبوة مرتبطة به.']);
                }
                $variant = ProductVariant::whereKey($item->product_variant_id)->lockForUpdate()->firstOrFail();
                $before = (float) $variant->stock_quantity;
                $after = $before + $quantity;
                $lineTotal = $quantity * (float) $item->selling_price;
                $return->items()->create([
                    'sale_item_id' => $item->id,
                    'product_id' => $item->product_id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $item->product_name,
                    'quantity' => $quantity,
                    'unit_price' => $item->selling_price,
                    'total' => $lineTotal,
                ]);
                $variant->update(['stock_quantity' => $after]);
                StockMovement::create([
                    'product_id' => $item->product_id,
                    'product_variant_id' => $variant->id,
                    'user_id' => Auth::id(),
                    'movement_type' => 'return_in',
                    'quantity' => $quantity,
                    'unit_cost' => $item->purchase_price,
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'reference_type' => 'customer_return',
                    'reference_id' => $return->id,
                    'notes' => 'مرتجع زبون للفاتورة ' . $lockedSale->invoice_number,
                    'movement_at' => now(),
                ]);
                $total += $lineTotal;
                $hasItems = true;
            }
            if (!$hasItems) throw ValidationException::withMessages(['items' => 'حدد كمية مرتجعة لصنف واحد على الأقل.']);
            $return->update(['total' => $total]);
            return $return;
        });

        return redirect()->route('customer-returns.index')->with('success', 'تم تسجيل مرتجع الزبون وإضافة الكمية للمخزون.');
    }
}
