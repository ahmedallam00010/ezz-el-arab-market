@extends('layouts.admin')
@section('title', 'مرتجعات الزبائن')
@section('content')
<div class="page-heading"><div><h1>مرتجعات الزبائن</h1><p class="text-muted mb-0">سجل الأصناف التي أعادها الزبائن وتأثيرها على المخزون</p></div><a href="{{ route('sales.index') }}" class="btn btn-outline-primary">اختيار فاتورة لعمل مرتجع</a></div>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>رقم المرتجع</th><th>الفاتورة</th><th>العميل</th><th>الأصناف</th><th>قيمة المرتجع</th><th>التاريخ</th><th>المستخدم</th></tr></thead><tbody>
@forelse($returns as $return)<tr><td class="fw-semibold">{{ $return->return_number }}</td><td>{{ $return->sale?->invoice_number ?? '—' }}</td><td>{{ $return->customer?->name ?? $return->sale?->customer_name ?? 'عميل نقدي' }}</td><td>@foreach($return->items as $item)<div>{{ $item->product_name }} × {{ number_format($item->quantity,3) }}</div>@endforeach</td><td class="fw-bold">{{ number_format($return->total,2) }} ج.م</td><td>{{ $return->returned_at?->format('Y-m-d H:i') }}</td><td>{{ $return->user?->name ?? '—' }}</td></tr>
@empty<tr><td colspan="7" class="text-center text-muted py-5">لا توجد مرتجعات زبائن حتى الآن.</td></tr>@endforelse
</tbody></table></div></div><div class="mt-3">{{ $returns->links() }}</div>
@endsection
