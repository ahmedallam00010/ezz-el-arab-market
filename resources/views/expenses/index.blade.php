<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>المصروفات</title>    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin-polish.css') }}" rel="stylesheet">
</head>
<body style="font-family:Tahoma;background:#f4f6f8;padding:24px">
@include('partials.admin-navbar')

<main style="max-width:1100px;margin:auto;background:#fff;padding:24px">
    <h2>المصروفات</h2>
    <a href="{{ route('dashboard') }}">الرئيسية</a>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif
    @if($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <h3>تسجيل مصروف</h3>
    <form method="POST" action="{{ route('expenses.store') }}" style="display:flex;gap:8px;flex-wrap:wrap">
        @csrf
        <input name="title" placeholder="بيان المصروف" required>
        <input name="category" placeholder="التصنيف" required>
        <input name="amount" type="number" min=".01" step=".01" placeholder="المبلغ" required>
        <select name="payment_method">
            <option value="cash">نقدي</option><option value="card">بطاقة</option><option value="wallet">محفظة</option><option value="bank">تحويل</option>
        </select>
        <input name="expense_date" type="datetime-local" value="{{ now()->format('Y-m-d\TH:i') }}" required>
        <input name="notes" placeholder="ملاحظات">
        <button type="submit">حفظ</button>
    </form>

    <hr>
    <form method="GET" action="{{ route('expenses.index') }}">
        <input name="from" type="date" value="{{ request('from') }}">
        <input name="to" type="date" value="{{ request('to') }}">
        <button type="submit">تصفية</button>
    </form>

    <h3>إجمالي المصروفات: {{ number_format($total, 2) }} جنيه</h3>
    <table width="100%" cellpadding="9">
        <thead><tr><th>التاريخ</th><th>البيان</th><th>التصنيف</th><th>المبلغ</th><th>طريقة الدفع</th><th>المسؤول</th><th></th></tr></thead>
        <tbody>
        @forelse($expenses as $e)
            <tr>
                <td>{{ $e->expense_date?->format('Y-m-d H:i') }}</td>
                <td>{{ $e->title }}</td>
                <td>{{ $e->category }}</td>
                <td>{{ number_format($e->amount, 2) }}</td>
                <td>{{ $e->payment_method }}</td>
                <td>{{ $e->user?->name }}</td>
                <td>
                    <form method="POST" action="{{ route('expenses.destroy', $e) }}" onsubmit="return confirm('حذف المصروف؟')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">حذف</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7">لا توجد مصروفات مسجلة</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $expenses->links() }}
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
