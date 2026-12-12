@extends('layouts.admin')

@section('title', 'تفاصيل المنتج')

@push('styles')
<style>
        * {
            box-sizing: border-box;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        h2, h3 {
            margin-top: 0;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
        }

        .info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
        }

        .info strong {
            display: block;
            margin-bottom: 8px;
            color: #777;
            font-size: 14px;
        }

        .info span {
            font-size: 16px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: right;
        }

        th {
            background: #f8f9fa;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 13px;
        }

        .active {
            background: #d1e7dd;
            color: #0f5132;
        }

        .inactive {
            background: #f8d7da;
            color: #842029;
        }

        .back {
            display: inline-block;
            background: #6c757d;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #777;
        }

        @media (max-width: 700px) {

            .table-wrapper {
                overflow-x: auto;
            }

            table {
                min-width: 700px;
            }
        }
    </style>
@endpush

@section('content')
<div class="container-fluid py-3">
<div class="container">

<div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;">

    <a href="{{ route('products.index') }}" class="back">
        رجوع للمنتجات
    </a>

    <a href="{{ route('products.edit', $product) }}"
       style="display:inline-block;background:#0d6efd;color:white;text-decoration:none;padding:10px 18px;border-radius:7px;">
        تعديل المنتج
    </a>
    <a href="{{ route('products.variants.create', $product) }}"
   style="display: inline-block; padding: 10px 15px; background: #198754; color: white; text-decoration: none; border-radius: 6px;">
    إضافة عبوة جديدة
</a>

</div>

    <div class="card">

        <h2>تفاصيل المنتج: {{ $product->name }}</h2>

        <div class="info-grid">

            <div class="info">
                <strong>رقم المنتج</strong>
                <span>{{ $product->id }}</span>
            </div>

            <div class="info">
                <strong>التصنيف</strong>
                <span>{{ $product->category->name ?? 'بدون تصنيف' }}</span>
            </div>

            <div class="info">
                <strong>حالة المنتج</strong>
                <span class="badge {{ $product->is_active ? 'active' : 'inactive' }}">
                    {{ $product->is_active ? 'نشط' : 'غير نشط' }}
                </span>
            </div>

            <div class="info">
                <strong>تاريخ الإضافة</strong>
                <span>{{ $product->created_at->format('Y-m-d') }}</span>
            </div>

        </div>

        @if($product->description)
            <div style="margin-top:20px;">
                <strong>الوصف:</strong>
                <p>{{ $product->description }}</p>
            </div>
        @endif

    </div>

    <div class="card">

        <h3>العبوات ووحدات البيع</h3>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>اسم العبوة</th>
                        <th>الباركود</th>
                        <th>SKU</th>
                        <th>الوحدة</th>
                        <th>سعر الشراء</th>
                        <th>سعر البيع</th>
                        <th>المخزون</th>
                        <th>حد التنبيه</th>
                        <th>الحالة</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($product->variants as $variant)

                        <tr>
                            <td>{{ $variant->name }}</td>

                            <td>{{ $variant->barcode ?? '—' }}</td>

                            <td>{{ $variant->sku ?? '—' }}</td>

                            <td>{{ $variant->unit }}</td>

                            <td>{{ number_format($variant->purchase_price, 2) }}</td>

                            <td>{{ number_format($variant->selling_price, 2) }}</td>

                            <td>{{ number_format($variant->stock_quantity, 3) }}</td>

                            <td>{{ number_format($variant->minimum_stock, 3) }}</td>

                            <td>
                                <span class="badge {{ $variant->is_active ? 'active' : 'inactive' }}">
                                    {{ $variant->is_active ? 'نشط' : 'غير نشط' }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="empty">
                                لا توجد عبوات مسجلة لهذا المنتج.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
</div>
@endsection
