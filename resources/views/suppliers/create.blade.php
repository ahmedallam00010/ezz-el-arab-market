@extends('layouts.admin')

@section('title', 'إضافة مورد جديد')

@section('content')
<div class="container-fluid py-3">
<div style="max-width: 700px; margin: auto; background: white; padding: 25px; border-radius: 10px;">

    <h2>إضافة مورد جديد</h2>

    @if ($errors->any())
        <div style="background: #f8d7da; color: #842029; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('suppliers.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 15px;">
            <label>اسم المورد *</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   style="width: 100%; padding: 10px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>رقم الهاتف</label>
            <input type="text" name="phone" value="{{ old('phone') }}"
                   style="width: 100%; padding: 10px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   style="width: 100%; padding: 10px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>العنوان</label>
            <textarea name="address" rows="3"
                      style="width: 100%; padding: 10px; margin-top: 5px;">{{ old('address') }}</textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label>الرصيد الافتتاحي للمورد</label>
            <input type="number" name="opening_balance" value="{{ old('opening_balance', 0) }}"
                   min="0" step="0.01"
                   style="width: 100%; padding: 10px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>ملاحظات</label>
            <textarea name="notes" rows="3"
                      style="width: 100%; padding: 10px; margin-top: 5px;">{{ old('notes') }}</textarea>
        </div>

        <button type="submit"
                style="padding: 12px 20px; background: #198754; color: white; border: none; border-radius: 6px; cursor: pointer;">
            حفظ المورد
        </button>

        <a href="{{ route('suppliers.index') }}"
           style="padding: 12px 20px; background: #6c757d; color: white; text-decoration: none; border-radius: 6px; margin-right: 10px;">
            رجوع
        </a>

    </form>

</div>
</div>
@endsection
