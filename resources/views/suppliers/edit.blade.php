@extends('layouts.admin')

@section('title', 'تعديل بيانات المورد')

@section('content')
<div class="container-fluid py-3">
<div style="max-width: 700px; margin: auto; background: white; padding: 25px; border-radius: 10px;">

    <h2>تعديل بيانات المورد</h2>

    @if ($errors->any())
        <div style="background: #f8d7da; color: #842029; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 15px;">
            <label>اسم المورد *</label>
            <input type="text" name="name" value="{{ old('name', $supplier->name) }}" required
                   style="width: 100%; padding: 10px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>رقم الهاتف</label>
            <input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}"
                   style="width: 100%; padding: 10px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" value="{{ old('email', $supplier->email) }}"
                   style="width: 100%; padding: 10px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>العنوان</label>
            <textarea name="address" rows="3"
                      style="width: 100%; padding: 10px; margin-top: 5px;">{{ old('address', $supplier->address) }}</textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label>الرصيد الافتتاحي</label>
            <input type="number" name="opening_balance"
                   value="{{ old('opening_balance', $supplier->opening_balance) }}"
                   min="0" step="0.01"
                   style="width: 100%; padding: 10px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>ملاحظات</label>
            <textarea name="notes" rows="3"
                      style="width: 100%; padding: 10px; margin-top: 5px;">{{ old('notes', $supplier->notes) }}</textarea>
        </div>

        <button type="submit"
                style="padding: 12px 20px; background: #198754; color: white; border: none; border-radius: 6px; cursor: pointer;">
            حفظ التعديلات
        </button>

        <a href="{{ route('suppliers.index') }}"
           style="padding: 12px 20px; background: #6c757d; color: white; text-decoration: none; border-radius: 6px; margin-right: 10px;">
            رجوع
        </a>

    </form>

</div>
</div>
@endsection
