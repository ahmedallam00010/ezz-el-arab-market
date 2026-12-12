@extends('layouts.admin')

@section('title', 'تفاصيل فاتورة الشراء')

@section('content')
<div class="container-fluid py-3">
<div style="max-width: 1200px; margin: auto; padding: 20px;">

        <h1>تفاصيل فاتورة الشراء</h1>

        <a href="{{ route('purchases.index') }}">
            العودة لفواتير الشراء
        </a>

        <div style="margin-top: 20px; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">

    <h2>بيانات الفاتورة</h2>

    <div style="margin-top: 20px; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">

    @if($purchase->items->contains(fn ($item) =>
    (float) $item->returned_quantity < (float) $item->quantity
))
    <a href="{{ route('purchase-returns.create', $purchase->id) }}"
       style="display: inline-block; padding: 10px 15px; background: #dc3545; color: white; text-decoration: none; border-radius: 6px; margin-bottom: 15px;">
        إنشاء مرتجع مشتريات
    </a>
@endif

    <h2>أصناف الفاتورة</h2>

    <table style="width: 100%; border-collapse: collapse; text-align: center;">

        <thead>
            <tr style="background: #f2f2f2;">
                <th style="padding: 10px; border: 1px solid #ddd;">#</th>
                <th style="padding: 10px; border: 1px solid #ddd;">المنتج</th>
                <th style="padding: 10px; border: 1px solid #ddd;">العبوة</th>
                <th style="padding: 10px; border: 1px solid #ddd;">الباركود</th>
                <th style="padding: 10px; border: 1px solid #ddd;">الكمية</th>
                <th style="padding: 10px; border: 1px solid #ddd;">تكلفة الوحدة</th>
                <th style="padding: 10px; border: 1px solid #ddd;">الإجمالي</th>
            </tr>
        </thead>

        <tbody>
            @foreach($purchase->items as $index => $item)
                <tr>
                    <td style="padding: 10px; border: 1px solid #ddd;">
                        {{ $index + 1 }}
                    </td>

                    <td style="padding: 10px; border: 1px solid #ddd;">
                        {{ $item->product_name }}
                    </td>

                    <td style="padding: 10px; border: 1px solid #ddd;">
                        {{ $item->unit }}
                    </td>

                    <td style="padding: 10px; border: 1px solid #ddd;">
                        {{ $item->barcode ?? '-' }}
                    </td>

                    <td style="padding: 10px; border: 1px solid #ddd;">
                        {{ $item->quantity }}
                    </td>

                    <td style="padding: 10px; border: 1px solid #ddd;">
                        {{ number_format($item->unit_cost, 2) }}
                    </td>

                    <td style="padding: 10px; border: 1px solid #ddd;">
                        {{ number_format($item->total, 2) }}
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>

    <div style="margin-top: 20px; padding: 20px; border: 1px solid #ddd; border-radius: 8px; max-width: 450px;">

    <h2>ملخص الفاتورة</h2>

    <p>
        <strong>إجمالي الأصناف:</strong>
        {{ number_format($purchase->subtotal, 2) }} جنيه
    </p>

    <p>
        <strong>الخصم:</strong>
        {{ number_format($purchase->discount_amount, 2) }} جنيه
    </p>

    <hr>

    @php
        $totalReturns = $purchase->returns->sum('total');
        $netAfterReturns = (float) $purchase->total - $totalReturns;
    @endphp

    <p>
        <strong>إجمالي الفاتورة الأصلي:</strong>
        {{ number_format($purchase->total, 2) }} جنيه
    </p>

    <p style="color: #dc3545;">
        <strong>إجمالي المرتجعات:</strong>
        {{ number_format($totalReturns, 2) }} جنيه
    </p>

    <p style="font-size: 20px; color: #198754;">
        <strong>صافي الفاتورة بعد المرتجعات:</strong>
        {{ number_format($netAfterReturns, 2) }} جنيه
    </p>

    <p>
        <strong>المبلغ المدفوع:</strong>
        {{ number_format($purchase->paid_amount, 2) }} جنيه
    </p>

    <p style="color: #dc3545;">
        <strong>المبلغ المتبقي:</strong>
        {{ number_format($purchase->remaining_amount, 2) }} جنيه
    </p>

</div>

<div style="margin-top: 20px; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">

    <div style="margin-top: 20px; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">

    <h2>سجل المرتجعات</h2>

    @if($purchase->returns->count() > 0)

        <table style="width: 100%; border-collapse: collapse; text-align: center;">
            <thead>
                <tr style="background: #f2f2f2;">
                    <th style="padding: 10px; border: 1px solid #ddd;">رقم المرتجع</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">التاريخ</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">المسؤول</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">السبب</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">القيمة</th>
                </tr>
            </thead>

            <tbody>
                @foreach($purchase->returns as $return)
                    <tr>
                        <td style="padding: 10px; border: 1px solid #ddd;">
                            {{ $return->return_number }}
                        </td>
                        <td style="padding: 10px; border: 1px solid #ddd;">
                            {{ $return->returned_at?->format('Y-m-d H:i') }}
                        </td>
                        <td style="padding: 10px; border: 1px solid #ddd;">
                            {{ $return->user?->name ?? '-' }}
                        </td>
                        <td style="padding: 10px; border: 1px solid #ddd;">
                            {{ $return->reason ?? '-' }}
                        </td>
                        <td style="padding: 10px; border: 1px solid #ddd;">
                            {{ number_format($return->total, 2) }} جنيه
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @else
        <p>لا توجد مرتجعات مسجلة لهذه الفاتورة.</p>
    @endif

</div>

    <h2>المدفوعات</h2>

    @if($purchase->payments->count() > 0)

        <table style="width: 100%; border-collapse: collapse; text-align: center;">

            <thead>
                <tr style="background: #f2f2f2;">
                    <th style="padding: 10px; border: 1px solid #ddd;">المبلغ</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">طريقة الدفع</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">رقم المرجع</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">التاريخ</th>
                </tr>
            </thead>

            <tbody>
                @foreach($purchase->payments as $payment)
                    <tr>
                        <td style="padding: 10px; border: 1px solid #ddd;">
                            {{ number_format($payment->amount, 2) }} جنيه
                        </td>

                        <td style="padding: 10px; border: 1px solid #ddd;">
                            {{ $payment->payment_method }}
                        </td>

                        <td style="padding: 10px; border: 1px solid #ddd;">
                            {{ $payment->reference_number ?? '-' }}
                        </td>

                        <td style="padding: 10px; border: 1px solid #ddd;">
                            {{ $payment->paid_at?->format('Y-m-d H:i') ?? '-' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

    @else

        <p>لا توجد مدفوعات مسجلة بشكل منفصل لهذه الفاتورة.</p>

    @endif

    @if($purchase->remaining_amount > 0)

    <div style="margin-top: 20px; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">

        <h2>تسجيل دفعة جديدة</h2>

        @if($errors->any())
            <div style="background: #f8d7da; color: #842029; padding: 12px; border-radius: 6px;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST"
              action="{{ route('purchases.payments.store', $purchase->id) }}">

            @csrf

            <div style="margin-bottom: 15px;">
                <label>المبلغ المدفوع</label>
                <input type="number"
                       name="amount"
                       step="0.01"
                       min="0.01"
                       max="{{ $purchase->remaining_amount }}"
                       required>
            </div>

            <div style="margin-bottom: 15px;">
                <label>طريقة الدفع</label>
                <select name="payment_method" required>
                    <option value="cash">نقدي</option>
                    <option value="bank_transfer">تحويل بنكي</option>
                    <option value="wallet">محفظة إلكترونية</option>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label>رقم المرجع</label>
                <input type="text" name="reference_number">
            </div>

            <div style="margin-bottom: 15px;">
                <label>تاريخ الدفع</label>
                <input type="datetime-local"
                       name="paid_at"
                       value="{{ now()->format('Y-m-d\TH:i') }}"
                       required>
            </div>

            <div style="margin-bottom: 15px;">
                <label>ملاحظات</label>
                <textarea name="notes"></textarea>
            </div>

            <button type="submit"
                    style="background: #198754; color: white; border: none; padding: 12px 25px; border-radius: 6px; cursor: pointer;">
                تسجيل الدفعة
            </button>

        </form>

    </div>

@endif

</div>

</div>

    <p>
        <strong>رقم الفاتورة:</strong>
        {{ $purchase->invoice_number }}
    </p>

    <p>
        <strong>المورد:</strong>
        {{ $purchase->supplier_name }}
    </p>

    <p>
        <strong>رقم الهاتف:</strong>
        {{ $purchase->supplier_phone ?? 'غير مسجل' }}
    </p>

    <p>
        <strong>تاريخ الشراء:</strong>
        {{ $purchase->purchased_at->format('Y-m-d H:i') }}
    </p>

    <p>
        <strong>مسؤول تسجيل الفاتورة:</strong>
        {{ $purchase->user?->name ?? 'غير معروف' }}
    </p>

</div>

    </div>
</div>
@endsection
