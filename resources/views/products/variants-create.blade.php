@extends('layouts.admin')

@section('title', 'إضافة عبوة جديدة')

@push('styles')
<style>
        * {
            box-sizing: border-box;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.06);
        }

        h2 {
            margin-top: 0;
            margin-bottom: 10px;
        }

        .product-name {
            color: #0d6efd;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 15px;
            font-family: inherit;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button, .back {
            padding: 11px 22px;
            border: 0;
            border-radius: 7px;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
        }

        button {
            background: #198754;
            color: white;
        }

        .back {
            background: #e9ecef;
            color: #333;
        }

        .note {
            background: #e7f1ff;
            color: #084298;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
@endpush

@section('content')
<div class="container-fluid py-3">
<div class="container">

    <h2>إضافة عبوة جديدة</h2>

    <div class="product-name">
        المنتج: {{ $product->name }}
    </div>

    <div class="note">
        العبوة الجديدة هتكون لها سعر وباركود ومخزون مستقل عن باقي عبوات المنتج.
    </div>

    <form action="{{ route('products.variants.store', $product) }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">اسم العبوة</label>
            <input type="text" id="name" name="name"
                   placeholder="مثال: عبوة 2 لتر">
        </div>

        <div class="form-group">
            <label for="barcode">الباركود</label>
            <input type="text" id="barcode" name="barcode"
                   placeholder="امسح الباركود أو اكتبه">
        </div>

        <div class="form-group">
            <label for="sku">كود المنتج الداخلي SKU</label>
            <input type="text" id="sku" name="sku"
                   placeholder="اختياري">
        </div>

        <div class="form-group">
            <label for="unit">وحدة البيع</label>
            <select id="unit" name="unit">
                <option value="piece">قطعة</option>
                <option value="kg">كيلو</option>
                <option value="gram">جرام</option>
                <option value="liter">لتر</option>
                <option value="pack">عبوة</option>
                <option value="box">كرتونة</option>
            </select>
        </div>

        <div class="form-group">
            <label for="purchase_price">سعر الشراء</label>
            <input type="number" id="purchase_price"
                   name="purchase_price" min="0" step="0.01">
        </div>

        <div class="form-group">
            <label for="selling_price">سعر البيع</label>
            <input type="number" id="selling_price"
                   name="selling_price" min="0" step="0.01">
        </div>

        <div class="form-group">
            <label for="stock_quantity">الرصيد الافتتاحي</label>
            <input type="number" id="stock_quantity"
                   name="stock_quantity" min="0" step="0.001" value="0">
        </div>

        <div class="form-group">
            <label for="minimum_stock">حد التنبيه عند نقص المخزون</label>
            <input type="number" id="minimum_stock"
                   name="minimum_stock" min="0" step="0.001" value="0">
        </div>

        <div class="actions">
            <button type="submit">حفظ العبوة</button>

            <a href="{{ route('products.show', $product) }}" class="back">
                رجوع
            </a>
        </div>
    </form>

</div>
</div>
@endsection
