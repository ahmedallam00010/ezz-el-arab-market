@extends('store.layout')
@section('title','سلة التسوق')
@section('content')
<div class="container py-3" id="cartPageContent">
    <h1 class="h3 fw-bold mb-4">سلة التسوق</h1>
    @if($items->isEmpty())
        <div class="panel text-center p-5"><div class="fs-1 mb-3">🛍️</div><h2 class="h5">سلتك لسه فاضية</h2><p class="muted">ابدأ بإضافة المنتجات اللي محتاجها.</p><a class="btn btn-store" href="{{ route('store.home') }}">تصفح المنتجات</a></div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="bg-white border rounded-4 p-2 p-md-3">
                    <form method="POST" action="{{ route('store.cart.update') }}" data-ajax-cart id="cartUpdateForm">
                        @csrf @method('PUT')
                        <div class="table-responsive"><table class="table mb-0">
                            <thead><tr><th>المنتج</th><th>السعر</th><th style="width:130px">الكمية</th><th>الإجمالي</th><th></th></tr></thead>
                            <tbody>
                            @foreach($items as $item)
                                <tr data-cart-row="{{ $item->variant->id }}" data-unit-price="{{ $item->variant->selling_price }}" data-discount-rate="{{ $item->discount_rate }}">
                                    <td><div class="fw-bold">{{ $item->variant->product->name }}</div><small class="muted">{{ $item->variant->name }}</small></td>
                                    <td>{{ number_format((float)$item->variant->selling_price*(1-$item->discount_rate/100),2) }} ج.م @if($item->discount_rate>0)<small class="text-success d-block">بعد الخصم</small>@endif</td>
                                    <td><input class="form-control" type="number" min="{{ $item->variant->unit === 'piece' ? 1 : 0.001 }}" step="{{ $item->variant->unit === 'piece' ? 1 : 0.001 }}" max="{{ $item->variant->stock_quantity }}" name="quantities[{{ $item->variant->id }}]" value="{{ $item->variant->unit === 'piece' ? (int)$item->quantity : number_format((float)$item->quantity,3,'.','') }}"></td>
                                    <td class="fw-bold cartLineTotal">{{ number_format($item->line_total,2) }} ج.م</td>
                                    <td><button class="btn btn-sm btn-outline-danger" type="button" data-cart-remove data-url="{{ route('store.cart.remove',$item->variant->id) }}" data-variant-id="{{ $item->variant->id }}"><i class="bi bi-trash"></i> حذف</button></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table></div>
                        <div class="p-2"><button class="btn btn-outline-success" type="submit">تحديث السلة</button><small class="text-muted d-block mt-2">المنتجات بالقطعة تقبل أعدادًا صحيحة، والمنتجات الموزونة تقبل الكسور العشرية، ولا يمكن تجاوز المتاح بالمخزون.</small></div>
                    </form>
                </div>
            </div>
            <div class="col-lg-4"><div class="bg-white border rounded-4 p-4" id="cartSummary">
                <h2 class="h5 fw-bold mb-3">ملخص الطلب</h2>
                <div class="d-flex justify-content-between mb-2"><span class="muted">الإجمالي الفرعي</span><strong><span id="cartSubtotal">{{ number_format($subtotal,2) }}</span> ج.م</strong></div><hr>
                <div class="d-flex justify-content-between mb-2"><span>الخصم</span><strong class="text-success">- <span id="cartDiscount">{{ number_format($discount,2) }}</span> ج.م</strong></div>
                <div class="d-flex justify-content-between mb-3"><span class="fw-bold">الإجمالي بعد الخصم</span><strong class="price"><span id="cartNet">{{ number_format($subtotal-$discount,2) }}</span> ج.م</strong></div>
                <a href="{{ route('store.checkout') }}" class="btn btn-warning btn-lg w-100">إتمام الطلب</a><a href="{{ route('store.home') }}" class="btn btn-link w-100 mt-2">متابعة التسوق</a>
            </div></div>
        </div>
    @endif
</div>
@endsection
