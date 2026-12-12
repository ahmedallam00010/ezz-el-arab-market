@extends('layouts.admin')

@section('title', 'إضافة وارد للمخزون')

@push('styles')
<style>
        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
        h2 { color: #198754; }
        label {
            display: block;
            margin: 15px 0 7px;
        }
        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
        }
        button {
            margin-top: 20px;
            padding: 12px 25px;
            background: #198754;
            color: white;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
        }
        .error {
            color: #dc3545;
            font-size: 14px;
        }
    </style>
@endpush

@section('content')
<div class="container-fluid py-3">
<div class="container">
    <h2>إضافة وارد للمخزون</h2>

    <a href="{{ route('stock-movements.index') }}">العودة لسجل الحركات</a>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('stock-movements.store') }}" method="POST">
        @csrf

        <label for="product_id">المنتج</label>
        <select name="product_id" id="product_id" required>
            <option value="">اختر المنتج</option>
            @foreach($products as $product)
                <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>
                    {{ $product->name }}
                </option>
            @endforeach
        </select>

        <label for="product_variant_id">العبوة</label>
        <select name="product_variant_id" id="product_variant_id" required>
            <option value="">اختر العبوة</option>
            @foreach($products as $product)
                @foreach($product->variants as $variant)
                    <option
                        value="{{ $variant->id }}"
                        data-product="{{ $product->id }}"
                        @selected(old('product_variant_id') == $variant->id)
                    >
                        {{ $product->name }} - {{ $variant->name }}
                    </option>
                @endforeach
            @endforeach
        </select>

        <label for="quantity">الكمية الواردة</label>
        <input type="number" name="quantity" id="quantity"
               min="0.001" step="0.001" value="{{ old('quantity') }}" required>

        <label for="unit_cost">تكلفة شراء الوحدة</label>
        <input type="number" name="unit_cost" id="unit_cost"
               min="0" step="0.01" value="{{ old('unit_cost') }}" required>

        <label for="notes">ملاحظات</label>
        <textarea name="notes" id="notes" rows="3">{{ old('notes') }}</textarea>

        <button type="submit">حفظ حركة الوارد</button>
    </form>
</div>

<script>
    const productSelect = document.getElementById('product_id');
    const variantSelect = document.getElementById('product_variant_id');

    function filterVariants() {
        const productId = productSelect.value;

        variantSelect.value = '';

        Array.from(variantSelect.options).forEach(option => {
            if (!option.value) return;

            option.hidden = option.dataset.product !== productId;
        });
    }

    productSelect.addEventListener('change', filterVariants);
    filterVariants();
</script>
</div>
@endsection
