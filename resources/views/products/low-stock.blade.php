@extends('layouts.admin')
@section('title','الأصناف منخفضة المخزون')
@section('content')
<div class="page-heading"><div><h1>الأصناف منخفضة المخزون</h1><p class="text-muted mb-0">الأصناف التي وصلت للحد الأدنى أو أقل</p></div><a class="btn btn-outline-secondary" href="{{ route('dashboard') }}">العودة للرئيسية</a></div>
<div class="card"><div class="table-responsive"><table class="table"><thead><tr><th>المنتج</th><th>الوحدة</th><th>المتاح</th><th>الحد الأدنى</th><th>الحالة</th><th></th></tr></thead><tbody>
@forelse($variants as $v)<tr><td>{{ $v->product?->name }}</td><td>{{ $v->name }} ({{ $v->unit }})</td><td class="text-danger fw-bold">{{ number_format($v->stock_quantity,2) }}</td><td>{{ number_format($v->minimum_stock,2) }}</td><td><span class="badge bg-warning text-dark">منخفض</span></td><td><a class="btn btn-sm btn-outline-success" href="{{ route('products.show',$v->product_id) }}">عرض المنتج</a></td></tr>@empty<tr><td colspan="6" class="text-center p-4">لا توجد أصناف منخفضة المخزون.</td></tr>@endforelse
</tbody></table></div><div class="p-3">{{ $variants->links() }}</div></div>
@endsection
