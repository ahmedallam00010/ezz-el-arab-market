<?php
namespace App\Http\Controllers;

use App\Models\{Sale,SaleItem,Product,ProductVariant,Customer,CustomerPayment,StockMovement,StoreSetting};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB};
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $sales = Sale::with(['customer','user'])->when($request->filled('search'), fn($q)=>$q->where(fn($w)=>$w->where('invoice_number','like','%'.$request->search.'%')->orWhere('customer_name','like','%'.$request->search.'%')))
            ->when($request->filled('from'),fn($q)=>$q->whereDate('sold_at','>=',$request->from))->when($request->filled('to'),fn($q)=>$q->whereDate('sold_at','<=',$request->to))->when($request->filled('status'),fn($q)=>$q->where('status',$request->status))->latest('sold_at')->paginate(20)->withQueryString();
        return view('sales.index',compact('sales'));
    }
    public function create()
    {
        $products=Product::with(['variants'=>fn($q)=>$q->where('is_active',true)])->where('is_active',true)->orderBy('name')->get();
        $customers=Customer::where('is_active',true)->orderBy('name')->get();
        return view('sales.create',compact('products','customers'));
    }
    public function store(Request $request)
    {
        $v=$request->validate(['customer_id'=>'nullable|exists:customers,id','customer_name'=>'nullable|string|max:255','customer_phone'=>'nullable|string|max:30','discount_amount'=>'nullable|numeric|min:0','tax_amount'=>'nullable|numeric|min:0','delivery_fee'=>'nullable|numeric|min:0','paid_amount'=>'required|numeric|min:0','payment_method'=>'required|in:cash,card,wallet,bank,credit','notes'=>'nullable|string|max:2000','items'=>'required|array|min:1','items.*.product_id'=>'required|exists:products,id','items.*.variant_id'=>'required|exists:product_variants,id','items.*.quantity'=>'required|numeric|gt:0']);
        $sale=DB::transaction(function()use($v){
            $rows=[];$subtotal=0;
            foreach($v['items'] as $row){$variant=ProductVariant::where('product_id',$row['product_id'])->where('is_active',true)->lockForUpdate()->findOrFail($row['variant_id']);$qty=(float)$row['quantity'];$before=(float)$variant->stock_quantity;$settings=StoreSetting::first();if($before<$qty && !($settings?->allow_negative_stock??false))throw ValidationException::withMessages(['items'=>'المخزون غير كافٍ للمنتج: '.$variant->product->name.' - '.$variant->name.' (المتاح '.$before.')']);$price=(float)$variant->selling_price;$line=$qty*$price;$subtotal+=$line;$rows[]=[$variant,$qty,$before,$price,$line];}
            $discount=(float)($v['discount_amount']??0);$tax=(float)($v['tax_amount']??0);$deliveryFee=(float)($v['delivery_fee']??0);$total=max(0,$subtotal-$discount+$tax+$deliveryFee);if($discount>$subtotal)throw ValidationException::withMessages(['discount_amount'=>'الخصم أكبر من قيمة المنتجات.']);$paid=(float)$v['paid_amount'];if($paid>$total)throw ValidationException::withMessages(['paid_amount'=>'المبلغ المدفوع لا يمكن أن يتجاوز إجمالي الفاتورة.']);
            $customer=isset($v['customer_id'])?Customer::findOrFail($v['customer_id']):null;
            // يمكن تسجيل الآجل دون ربطه بعميل؛ تتم مراجعته واعتماده لاحقاً.
            $sale=Sale::create(['invoice_number'=>'SAL-'.now()->format('YmdHis').'-'.random_int(10,99),'user_id'=>Auth::id(),'customer_id'=>$customer?->id,'customer_name'=>$customer?->name??($v['customer_name']??'عميل نقدي'),'customer_phone'=>$customer?->phone??($v['customer_phone']??null),'subtotal'=>$subtotal,'discount_amount'=>$discount,'delivery_fee'=>$deliveryFee,'tax_amount'=>$tax,'total'=>$total,'paid_amount'=>$paid,'change_amount'=>0,'payment_method'=>$v['payment_method'],'status'=>($paid<$total || $v['payment_method']==='credit')?'pending':'completed','notes'=>$v['notes']??null,'sold_at'=>now()]);
            foreach($rows as [$variant,$qty,$before,$price,$line]){$after=$before-$qty;$variant->update(['stock_quantity'=>$after]);$sale->items()->create(['product_id'=>$variant->product_id,'product_variant_id'=>$variant->id,'product_name'=>$variant->product->name.' - '.$variant->name,'barcode'=>$variant->barcode,'unit'=>$variant->unit,'quantity'=>$qty,'purchase_price'=>$variant->purchase_price,'selling_price'=>$price,'discount_amount'=>0,'total'=>$line]);StockMovement::create(['product_id'=>$variant->product_id,'product_variant_id'=>$variant->id,'user_id'=>Auth::id(),'movement_type'=>'out','quantity'=>$qty,'unit_cost'=>$variant->purchase_price,'stock_before'=>$before,'stock_after'=>$after,'reference_type'=>'sale','reference_id'=>$sale->id,'notes'=>'بيع فاتورة '.$sale->invoice_number,'movement_at'=>now()]);}
            if($customer && $paid>0){CustomerPayment::create(['customer_id'=>$customer->id,'sale_id'=>$sale->id,'user_id'=>Auth::id(),'amount'=>$paid,'payment_method'=>$v['payment_method'],'paid_at'=>now(),'notes'=>'دفعة عند إصدار الفاتورة']);}
            return $sale;
        });
        return redirect()->route('sales.show',$sale)->with('success','تم حفظ فاتورة البيع وتحديث المخزون.');
    }
    public function updateStatus(Request $request, Sale $sale)
    {
        $data = $request->validate(['status' => ['required', 'in:confirmed,cancelled']]);
        if (!str_starts_with($sale->invoice_number, 'WEB-') && $sale->status !== 'pending') {
            return back()->with('error', 'هذه الفاتورة ليست معلقة للمراجعة.');
        }

        DB::transaction(function () use ($sale, $data) {
            $lockedSale = Sale::whereKey($sale->id)->lockForUpdate()->firstOrFail();
            if ($lockedSale->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'تم التعامل مع هذا الطلب من قبل.']);
            }

            if ($data['status'] === 'cancelled') {
                $lockedSale->load('items');
                foreach ($lockedSale->items as $item) {
                    $variant = ProductVariant::whereKey($item->product_variant_id)->lockForUpdate()->first();
                    if (!$variant) continue;
                    $before = (float) $variant->stock_quantity;
                    $quantity = (float) $item->quantity;
                    $after = $before + $quantity;
                    $variant->update(['stock_quantity' => $after]);
                    StockMovement::create([
                        'product_id' => $item->product_id,
                        'product_variant_id' => $variant->id,
                        'user_id' => Auth::id(),
                        'movement_type' => 'in',
                        'quantity' => $quantity,
                        'unit_cost' => $item->purchase_price,
                        'stock_before' => $before,
                        'stock_after' => $after,
                        'reference_type' => 'sale_cancel',
                        'reference_id' => $lockedSale->id,
                        'notes' => 'إرجاع مخزون طلب متجر ملغي '.$lockedSale->invoice_number,
                        'movement_at' => now(),
                    ]);
                }
            }

            if ($data['status'] === 'cancelled') {
                $lockedSale->payments()->delete();
                $lockedSale->update(['paid_amount' => 0]);
            }
            $lockedSale->update(['status' => $data['status'] === 'confirmed' ? 'completed' : 'cancelled']);
        });

        return back()->with('success', $data['status'] === 'confirmed' ? 'تم اعتماد الفاتورة.' : 'تم إلغاء الفاتورة وإرجاع الكميات للمخزون.');
    }


    public function notifications()
    {
        $pending = Sale::where('status', 'pending')->where('invoice_number', 'like', 'WEB-%');
        return response()->json([
            'count' => (clone $pending)->count(),
            'latest' => (clone $pending)->latest('sold_at')->limit(5)->get(['id','invoice_number','customer_name','total','sold_at']),
        ]);
    }

    public function show(Sale $sale)
    {
        $sale->load(['items','customer','user','payments']);
        $returnedQuantities = \App\Models\CustomerReturnItem::whereIn('sale_item_id', $sale->items->pluck('id'))
            ->selectRaw('sale_item_id, SUM(quantity) as returned_quantity')
            ->groupBy('sale_item_id')->pluck('returned_quantity', 'sale_item_id');
        $settings = StoreSetting::first();
        return view('sales.show', compact('sale', 'settings', 'returnedQuantities'));
    }
}
