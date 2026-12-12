@extends('layouts.admin')

@section('title', 'لوحة التحكم')

@section('content')
<div class="page-heading"><div><h1>لوحة التحكم</h1><p class="text-muted mb-0 mt-2">أهلاً بك، {{ auth()->user()->name }} — إدارة عز العرب ماركت</p></div></div>
<h2 class="h5 fw-bold mb-3">ملخص اليوم</h2>
<div class="row g-3 mb-4">
@foreach([['مبيعات اليوم',number_format($stats['sales'],2).' ج','success'],['مشتريات اليوم',number_format($stats['purchases'],2).' ج','primary'],['مصروفات اليوم',number_format($stats['expenses'],2).' ج','danger'],['أصناف منخفضة المخزون',$stats['low_stock'],'warning'],['العملاء',$stats['customers'],'info'],['الموردون',$stats['suppliers'],'secondary']] as [$label,$value,$color])
<div class="col-6 col-md-4 col-xl-2"><div class="card h-100"><div class="card-body"><div class="small text-muted mb-2">{{ $label }}</div><div class="h4 fw-bold text-{{ $color }} mb-0">{{ $value }}</div></div></div></div>
@endforeach
</div>
<div class="d-flex flex-wrap gap-2 mb-4"><a class="btn btn-warning" href="{{ route('products.low-stock') }}">الأصناف منخفضة المخزون ({{ $stats['low_stock'] }})</a><a class="btn btn-outline-danger" href="{{ route('sales.index',['status'=>'pending']) }}">فواتير بانتظار التأكيد ({{ $stats['pending_orders'] }})</a></div>
<h2 class="h5 fw-bold mb-3">أقسام النظام</h2>
@php($modules = [
['sales.create','bi-cart-plus','نقطة البيع','إنشاء فاتورة وخصم المخزون','success'],['sales.index','bi-receipt','سجل المبيعات','عرض الفواتير والطباعة','primary'],['products.index','bi-box-seam','المنتجات','إدارة المنتجات والعبوات والأسعار','success'],['categories.index','bi-tags','التصنيفات','إدارة أقسام المنتجات','primary'],['purchases.index','bi-bag-check','المشتريات','فواتير الشراء والمدفوعات','info'],['purchase-returns.index','bi-arrow-return-right','مرتجعات المشتريات','تسجيل ومتابعة المرتجعات','danger'],['stock-movements.index','bi-boxes','حركة المخزون','الوارد والمنصرف','warning'],['suppliers.index','bi-truck','الموردون','بيانات الموردين وحساباتهم','secondary'],['customers.index','bi-people','العملاء','حسابات العملاء والتحصيل','info'],['expenses.index','bi-cash-stack','المصروفات','تسجيل ومتابعة مصروفات المتجر','danger'],['reports.index','bi-graph-up','التقارير','ملخص المبيعات والربحية والمخزون','primary'],['settings.edit','bi-gear','إعدادات المتجر','بيانات المتجر والفواتير','secondary']
])
<div class="row g-3 mb-4">
@foreach($modules as [$routeName,$icon,$label,$description,$color])
@if(Route::has($routeName))<div class="col-12 col-sm-6 col-xl-4"><a href="{{ route($routeName) }}" class="card h-100 text-decoration-none text-reset module-card"><div class="card-body p-3"><div class="d-flex align-items-center gap-3"><span class="rounded-3 bg-{{ $color }}-subtle text-{{ $color }} p-3"><i class="bi {{ $icon }} fs-4"></i></span><div><h3 class="h6 fw-bold mb-1">{{ $label }}</h3><p class="text-muted small mb-0">{{ $description }}</p></div></div></div></a></div>@endif
@endforeach
</div>
<div class="card"><div class="card-body"><h2 class="h5 fw-bold mb-3">أحدث فواتير البيع</h2><div class="table-responsive"><table class="table table-hover"><thead><tr><th>رقم الفاتورة</th><th>العميل</th><th>الإجمالي</th><th>التاريخ</th><th></th></tr></thead><tbody>
@forelse($recentSales as $sale)<tr><td>{{ $sale->invoice_number }}</td><td>{{ $sale->customer_name }}</td><td>{{ number_format($sale->total,2) }}</td><td>{{ $sale->sold_at?->format('Y-m-d H:i') }}</td><td><a class="btn btn-sm btn-outline-success" href="{{ route('sales.show',$sale) }}">عرض</a></td></tr>@empty<tr><td colspan="5" class="text-center text-muted py-4">لا توجد مبيعات حتى الآن</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>.module-card{transition:transform .18s ease,box-shadow .18s ease}.module-card:hover{transform:translateY(-3px);box-shadow:0 10px 25px #163b251b}</style>
@endpush
