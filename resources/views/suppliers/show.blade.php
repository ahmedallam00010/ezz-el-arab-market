@extends('layouts.admin')

@section('title', 'تفاصيل المورد')

@section('content')
<div class="container-fluid py-3">
<div style="max-width: 1100px; margin: auto; background: white; padding: 25px; border-radius: 10px;">

    <h2>حساب المورد: {{ $supplier->name }}</h2>

    <a href="{{ route('suppliers.index') }}"
       style="display: inline-block; padding: 10px 15px; background: #6c757d; color: white; text-decoration: none; border-radius: 6px;">
        العودة للموردين
    </a>

    <hr>

    <h3>بيانات المورد</h3>

    <p><strong>الاسم:</strong> {{ $supplier->name }}</p>
    <p><strong>الهاتف:</strong> {{ $supplier->phone ?? '-' }}</p>
    <p><strong>البريد الإلكتروني:</strong> {{ $supplier->email ?? '-' }}</p>
    <p><strong>العنوان:</strong> {{ $supplier->address ?? '-' }}</p>

    <hr>

    <h3>ملخص الحساب</h3>

    <p>
        <strong>الرصيد الافتتاحي:</strong>
        {{ number_format($supplier->opening_balance, 2) }} جنيه
    </p>

    <p>
        <strong>إجمالي المشتريات:</strong>
        {{ number_format($supplier->purchases->sum('total'), 2) }} جنيه
    </p>

    <p>
        <strong>إجمالي المدفوعات:</strong>
        {{ number_format($supplier->payments->sum('amount'), 2) }} جنيه
    </p>

    <p>
        <strong>إجمالي المرتجعات:</strong>
        {{ number_format($supplier->returns->sum('total'), 2) }} جنيه
    </p>

    <p style="font-size: 20px; color: #dc3545;">
        <strong>الرصيد المستحق:</strong>
        {{ number_format(
            $supplier->opening_balance
            + $supplier->purchases->sum('total')
            - $supplier->payments->sum('amount')
            - $supplier->returns->sum('total'),
            2
        ) }} جنيه
    </p>

    <hr>

    <h3>فواتير المشتريات</h3>

    <table width="100%" border="1" cellpadding="10" cellspacing="0"
           style="border-collapse: collapse; text-align: center;">

        <thead style="background: #eee;">
            <tr>
                <th>رقم الفاتورة</th>
                <th>التاريخ</th>
                <th>الإجمالي</th>
                <th>المدفوع</th>
                <th>المتبقي</th>
            </tr>
        </thead>

        <tbody>
            @forelse($supplier->purchases as $purchase)
                <tr>
                    <td>
                        <a href="{{ route('purchases.show', $purchase->id) }}">
                            {{ $purchase->invoice_number }}
                        </a>
                    </td>
                    <td>{{ $purchase->purchased_at?->format('Y-m-d') }}</td>
                    <td>{{ number_format($purchase->total, 2) }}</td>
                    <td>{{ number_format($purchase->paid_amount, 2) }}</td>
                    <td>{{ number_format($purchase->remaining_amount, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">لا توجد فواتير مشتريات لهذا المورد.</td>
                </tr>
            @endforelse
        </tbody>

    </table>

    <hr>

    <h3>سجل المدفوعات</h3>

    <table width="100%" border="1" cellpadding="10" cellspacing="0"
           style="border-collapse: collapse; text-align: center;">

        <thead style="background: #eee;">
            <tr>
                <th>المبلغ</th>
                <th>طريقة الدفع</th>
                <th>رقم المرجع</th>
                <th>تاريخ الدفع</th>
                <th>ملاحظات</th>
            </tr>
        </thead>

        <tbody>
            @forelse($supplier->payments as $payment)
                <tr>
                    <td>{{ number_format($payment->amount, 2) }}</td>
                    <td>{{ $payment->payment_method }}</td>
                    <td>{{ $payment->reference_number ?? '-' }}</td>
                    <td>{{ $payment->paid_at?->format('Y-m-d H:i') }}</td>
                    <td>{{ $payment->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">لا توجد مدفوعات مسجلة لهذا المورد.</td>
                </tr>
            @endforelse
        </tbody>

    </table>

</div>
</div>
@endsection
