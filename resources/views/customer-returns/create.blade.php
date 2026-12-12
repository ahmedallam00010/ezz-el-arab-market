@extends('layouts.admin')
@section('title', 'تسجيل مرتجع زبون')
@section('content')
<div class="page-heading"><div><h1>مرتجع للزبون</h1><p class="text-muted mb-0">الفاتورة: {{ $sale->invoice_number }} — العميل: {{ $sale->customer_name ?: 'عميل نقدي' }}</p></div><a href="{{ route('sales.show', $sale) }}" class="btn btn-outline-secondary">رجوع للفاتورة</a></div>
<form method="POST" action="{{ route('customer-returns.store', $sale) }}">@csrf @if($selectedItemId)<input type="hidden" name="selected_item_id" value="{{ $selectedItemId }}">@endif
<div class="card mb-3"><div class="card-body">
@if($selectedItemId)<div class="alert alert-info">تسجيل مرتجع للصنف المحدد فقط. يمكنك تحديد الكمية المراد إرجاعها.</div>@else<div class="alert alert-secondary">حدد كمية المرتجع أمام كل صنف على حدة؛ لن يتم احتساب المرتجع على إجمالي الفاتورة.</div>@endif<div class="table-responsive"><table class="table align-middle"><thead><tr><th>الصنف</th><th>الكمية المباعة</th><th>مرتجع سابق</th><th>المتاح إرجاعه</th><th style="width:180px">كمية المرتجع الآن</th><th>سعر الوحدة</th></tr></thead><tbody>
@foreach($sale->items->when($selectedItemId, fn($items) => $items->where('id', (int) $selectedItemId)) as $item) @php($previous=(float)($returned[$item->id] ?? 0)) @php($remaining=max(0,(float)$item->quantity-$previous))
<tr><td class="fw-semibold">{{ $item->product_name }}</td><td>{{ number_format($item->quantity,3) }}</td><td>{{ number_format($previous,3) }}</td><td>{{ number_format($remaining,3) }}</td><td><input class="form-control" type="number" name="items[{{ $item->id }}]" min="0" max="{{ $remaining }}" step="0.001" value="0" {{ $remaining <= 0 ? 'disabled' : '' }}></td><td>{{ number_format($item->selling_price,2) }} ج.م</td></tr>
@endforeach
</tbody></table></div><div class="mt-3"><label class="form-label">ملاحظات</label><textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea></div></div></div>
<button class="btn btn-success" onclick="return confirm('تأكيد تسجيل المرتجع وإضافة الكميات للمخزون؟')">تسجيل المرتجع</button>
</form>
@endsection
