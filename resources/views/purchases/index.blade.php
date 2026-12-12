@extends('layouts.admin')

@section('title', 'فواتير المشتريات')

@section('content')
<div class="container-fluid py-3">
<div style="max-width: 1200px; margin: auto; background: white; padding: 25px; border-radius: 10px;">

    <h2>إدارة المشتريات</h2>

    @if(session('success'))
        <div style="background: #d1e7dd; color: #0f5132; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background: #f8d7da; color: #842029; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <a href="{{ route('dashboard') }}"
       style="display: inline-block; padding: 10px 15px; background: #6c757d; color: white; text-decoration: none; border-radius: 6px; margin-bottom: 15px;">
        الرئيسية
    </a>

    <a href="{{ route('purchase-returns.index') }}"
       style="display: inline-block; padding: 10px 15px; background: #198754; color: white; text-decoration: none; border-radius: 6px; margin-bottom: 15px;">
        سجل مرتجعات المشتريات
    </a>

    <a href="{{ route('purchases.create') }}"
       style="display: inline-block; padding: 10px 15px; background: #0d6efd; color: white; text-decoration: none; border-radius: 6px; margin-bottom: 15px;">
        + إضافة فاتورة مشتريات جديدة
    </a>

    <form method="GET" action="{{ route('purchases.index') }}" class="row g-2 align-items-end mb-4 p-3"
          style="background:#f8f9fa; border:1px solid #dee2e6; border-radius:8px;">
        <div class="col-md-3">
            <label class="form-label">من تاريخ</label>
            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">إلى تاريخ</label>
            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">اسم المورد</label>
            <input type="text" name="supplier" class="form-control" placeholder="اكتب اسم المورد" value="{{ request('supplier') }}">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">بحث</button>
            <a href="{{ route('purchases.index') }}" class="btn btn-outline-secondary">إلغاء التصفية</a>
        </div>
    </form>

    <table width="100%" border="1" cellpadding="10" cellspacing="0"
           style="border-collapse: collapse; text-align: center;">

        <thead style="background: #eee;">
            <tr>
                <th>#</th>
                <th>رقم الفاتورة</th>
                <th>المورد</th>
                <th>تاريخ الشراء</th>
                <th>الإجمالي</th>
                <th>المدفوع</th>
                <th>المتبقي</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>

        <tbody>
            @forelse($purchases as $purchase)
                <tr>
                    <td>{{ $purchase->id }}</td>
                    <td>{{ $purchase->invoice_number }}</td>
                    <td>{{ $purchase->supplier?->name ?? $purchase->supplier_name }}</td>
                    <td>{{ $purchase->purchased_at?->format('Y-m-d') ?? '-' }}</td>
                    <td>{{ number_format($purchase->total, 2) }}</td>
                    <td>{{ number_format($purchase->paid_amount, 2) }}</td>
                    <td>{{ number_format($purchase->remaining_amount, 2) }}</td>
                    <td>{{ $purchase->status }}</td>
                    <td>
                        <a href="{{ route('purchases.show', $purchase->id) }}"
                        style="display: inline-block; padding: 6px 12px; background: #0d6efd; color: white; text-decoration: none; border-radius: 5px; margin: 2px;">
                            عرض التفاصيل
                        </a>
                        <form action="{{ route('purchases.destroy', $purchase->id) }}" method="POST" style="display:inline-block; margin:2px;"
                              onsubmit="return confirm('هل أنت متأكد من حذف بيانات فاتورة المشتريات رقم {{ addslashes($purchase->invoice_number) }}؟
كميات المخزون لن تتغير.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="padding: 6px 12px; background: #dc3545; color: white; border: 0; border-radius: 5px; cursor: pointer;">
                                حذف الفاتورة
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">لا توجد فواتير مشتريات حتى الآن.</td>
                </tr>
            @endforelse
        </tbody>

    </table>

    <div style="margin-top: 20px;">
        {{ $purchases->links() }}
    </div>

</div>
</div>
@endsection
