@extends('layouts.admin')

@section('title', 'حركات المخزون')

@section('content')
<div class="page-heading">
    <div><h1>سجل حركات المخزون</h1><p class="text-muted mb-0 mt-2">متابعة كل عمليات الوارد والصرف المسجلة</p></div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('stock-movements.create') }}" class="btn btn-success"><i class="bi bi-plus-circle me-1"></i> إضافة وارد</a>
        <a href="{{ route('stock-movements.out.create') }}" class="btn btn-danger"><i class="bi bi-dash-circle me-1"></i> صرف من المخزون</a>
    </div>
</div>
<div class="card mb-3"><div class="card-body">
    <form method="GET" action="{{ route('stock-movements.index') }}" class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label">من تاريخ</label><input type="date" name="from" class="form-control" value="{{ request('from') }}"></div>
        <div class="col-md-3"><label class="form-label">إلى تاريخ</label><input type="date" name="to" class="form-control" value="{{ request('to') }}"></div>
        <div class="col-auto"><button class="btn btn-primary">عرض</button> <a href="{{ route('stock-movements.index') }}" class="btn btn-outline-secondary">إلغاء التصفية</a></div>
    </form>
</div></div>
<div class="card"><div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>التاريخ</th><th>المنتج</th><th>العبوة</th><th>نوع الحركة</th><th>الكمية</th><th>قبل الحركة</th><th>بعد الحركة</th><th>المستخدم</th><th>ملاحظات</th></tr></thead>
            <tbody>
            @forelse($movements as $movement)
                <tr>
                    <td class="text-nowrap">{{ $movement->movement_at }}</td>
                    <td class="fw-semibold">{{ $movement->product?->name ?? 'منتج محذوف' }}</td>
                    <td>{{ $movement->productVariant?->name ?? '-' }}</td>
                    <td><span class="badge text-bg-{{ in_array($movement->movement_type, ['in','purchase','return_in']) ? 'success' : 'warning' }}">{{ $movement->movement_type }}</span></td>
                    <td class="fw-bold">{{ number_format($movement->quantity, 2) }}</td>
                    <td>{{ number_format($movement->stock_before, 2) }}</td><td>{{ number_format($movement->stock_after, 2) }}</td>
                    <td>{{ $movement->user?->name ?? '-' }}</td><td>{{ $movement->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-5">لا توجد حركات مخزون حتى الآن.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div></div>
<div class="mt-3">{{ $movements->links() }}</div>
@endsection
@push('styles')<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">@endpush
