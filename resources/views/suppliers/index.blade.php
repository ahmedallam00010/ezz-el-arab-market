@extends('layouts.admin')

@section('title', 'الموردين')

@section('content')
<div class="container-fluid py-3">
<div style="max-width: 1100px; margin: auto; background: white; padding: 25px; border-radius: 10px;">

    <h2>إدارة الموردين</h2>

    @if(session('success'))
        <div style="background: #d1e7dd; color: #0f5132; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #f8d7da; color: #842029; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            {{ session('error') }}
        </div>
    @endif

    <a href="{{ route('suppliers.create') }}"
       style="display: inline-block; padding: 10px 15px; background: #198754; color: white; text-decoration: none; border-radius: 6px; margin-bottom: 15px;">
        + إضافة مورد جديد
    </a>

    <a href="{{ route('dashboard') }}"
       style="display: inline-block; padding: 10px 15px; background: #6c757d; color: white; text-decoration: none; border-radius: 6px; margin-right: 10px;">
        الرئيسية
    </a>

    <form action="{{ route('suppliers.index') }}" method="GET" style="margin-bottom: 20px;">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="ابحث بالاسم أو الهاتف..."
               style="padding: 10px; width: 250px;">

        <button type="submit" style="padding: 10px 15px; cursor: pointer;">
            بحث
        </button>

        @if(request('search'))
            <a href="{{ route('suppliers.index') }}">إلغاء البحث</a>
        @endif
    </form>

    <table width="100%" border="1" cellpadding="10" cellspacing="0" style="border-collapse: collapse; text-align: center;">

        <thead style="background: #eee;">
            <tr>
                <th>#</th>
                <th>اسم المورد</th>
                <th>الهاتف</th>
                <th>البريد الإلكتروني</th>
                <th>الرصيد الافتتاحي</th>
                <th>إجمالي المشتريات</th>
                <th>إجمالي المدفوعات</th>
                <th>الرصيد المستحق</th>
                <th>الحالة</th>
                <th>تاريخ الإضافة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>

        <tbody>

            @forelse($suppliers as $supplier)

                <tr>
                    <td>{{ $supplier->id }}</td>

                    <td>{{ $supplier->name }}</td>

                    <td>{{ $supplier->phone ?? '-' }}</td>

                    <td>{{ $supplier->email ?? '-' }}</td>

                    <td>{{ number_format($supplier->opening_balance, 2) }}</td>

                    <td>{{ number_format($supplier->total_purchases ?? 0, 2) }}</td>

                    <td>{{ number_format($supplier->total_payments ?? 0, 2) }}</td>

                    <td>
                        {{ number_format(
                            $supplier->opening_balance
                            + ($supplier->total_purchases ?? 0)
                            - ($supplier->total_payments ?? 0)
                            - ($supplier->total_returns ?? 0),
                            2
                        ) }}
                    </td>

                    <td>
                        @if($supplier->is_active)
                            <span style="color: green;">نشط</span>
                        @else
                            <span style="color: red;">غير نشط</span>
                        @endif
                    </td>

                    <td>{{ $supplier->created_at->format('Y-m-d') }}</td>

                    <td>
                        <a href="{{ route('suppliers.edit', $supplier) }}"
                        style="display: inline-block; padding: 7px 12px; background: #0d6efd; color: white; text-decoration: none; border-radius: 5px;">
                            تعديل
                        </a>
                        <a href="{{ route('suppliers.show', $supplier) }}"
                            style="display: inline-block; padding: 7px 12px; background: #198754; color: white; text-decoration: none; border-radius: 5px;">
                            تفاصيل الحساب
                        </a>
                        <form action="{{ route('suppliers.destroy', $supplier) }}"
                            method="POST"
                            style="display: inline-block;"
                            onsubmit="return confirm('هل أنت متأكد من حذف هذا المورد؟ لا يمكن حذف مورد مرتبط بفواتير أو مدفوعات.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="padding: 7px 12px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer;">
                                حذف
                            </button>
                        </form>
                        <form action="{{ route('suppliers.toggle-status', $supplier) }}"
                            method="POST"
                            style="display: inline-block;">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    style="padding: 7px 12px; background: {{ $supplier->is_active ? '#dc3545' : '#198754' }}; color: white; border: none; border-radius: 5px; cursor: pointer;">
                                {{ $supplier->is_active ? 'تعطيل' : 'تفعيل' }}
                            </button>
                        </form>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="11">لا يوجد موردين مسجلين حتى الآن.</td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div style="margin-top: 20px;">
        {{ $suppliers->links() }}
    </div>

</div>
</div>
@endsection
