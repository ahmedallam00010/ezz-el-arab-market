@extends('layouts.admin')

@section('title', 'إدارة المنتجات | عز العرب ماركت')

@push('styles')
<style>
        * {
            box-sizing: border-box;
            font-family: Tahoma, Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f4f6f8;
            color: #333;
        }

        header {
            background: #198754;
            color: white;
            padding: 20px 30px;
        }

        header h1 {
            margin: 0;
            font-size: 22px;
        }

        main {
            max-width: 1300px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        h2 {
            margin-top: 0;
            color: #198754;
            font-size: 20px;
        }

        .search-form {
            display: flex;
            gap: 10px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 14px;
        }

        button {
            border: 0;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .primary {
            background: #198754;
            color: white;
        }

        .secondary {
            background: #6c757d;
            color: white;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: right;
            vertical-align: top;
        }

        th {
            background: #f8f9fa;
        }

        .variant {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 7px;
            margin-bottom: 7px;
        }

        .variant:last-child {
            margin-bottom: 0;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
        }

        .active {
            background: #d1e7dd;
            color: #0f5132;
        }

        .inactive {
            background: #f8d7da;
            color: #842029;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 600px) {
            main {
                padding: 0 12px;
            }

            .panel {
                padding: 16px;
            }

            .search-form {
                flex-direction: column;
            }
        }
    </style>
@endpush

@section('content')
<div class="container-fluid py-3">
<header>
    <h1>عز العرب ماركت | إدارة المنتجات</h1>
</header>

<main>

    <section class="panel">
        <h2>البحث عن المنتجات</h2>

        <form action="{{ route('products.index') }}" method="GET" class="search-form">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="ابحث باسم المنتج أو الباركود أو SKU..."
            >

            <button type="submit" class="primary">بحث</button>

            <a href="{{ route('products.index') }}">
                <button type="button" class="secondary">إعادة ضبط</button>
            </a>
        </form>
    </section>

    <section class="panel">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"><h2 class="mb-0">قائمة المنتجات</h2><a class="btn btn-success" href="{{ route('products.create') }}">+ إضافة منتج</a></div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>رقم</th>
                        <th>الصورة</th>
                        <th>اسم المنتج</th>
                        <th>التصنيف</th>
                        <th>التفاصيل والوحدات</th>
                        <th>الحالة</th>
                        <th>تاريخ الإضافة</th>
                        <th>التفاصيل</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>@if($product->image)<img src="{{ asset('media/'.$product->image) }}" alt="{{ $product->name }}" style="width:60px;height:60px;object-fit:contain;background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:3px">@else<span class="d-inline-flex align-items-center justify-content-center" style="width:60px;height:60px;background:#f8f9fa;border:1px solid #e5e7eb;border-radius:8px">📦</span>@endif</td>

                            <td>
                                <strong>{{ $product->name }}</strong>

                                @if ($product->description)
                                    <br>
                                    <small>{{ $product->description }}</small>
                                @endif
                            </td>

                            <td>
                                {{ $product->category?->name ?? 'بدون تصنيف' }}
                            </td>

                            <td>
                                @forelse ($product->variants as $variant)
                                    <div class="variant">
                                        <strong>{{ $variant->name }}</strong>
                                        <br>
                                        الباركود: {{ $variant->barcode ?: '—' }}
                                        <br>
                                        الوحدة: {{ $variant->unit }}
                                        <br>
                                        سعر البيع:
                                        {{ number_format((float) $variant->selling_price, 2) }}
                                        جنيه
                                        <br>
                                        المخزون:
                                        {{ number_format((float) $variant->stock_quantity, 3) }}
                                    </div>
                                @empty
                                    لا توجد متغيرات
                                @endforelse
                            </td>

                            <td>
                                @if ($product->is_active)
                                    <span class="badge active">نشط</span>
                                @else
                                    <span class="badge inactive">متوقف</span>
                                @endif
                            </td>

                            <td>{{ $product->created_at?->format('Y-m-d') }}</td>
                            <td><span class="small text-muted">{{ $product->variants->count() }} وحدة/عبوة</span></td>
                            <td style="min-width:260px;white-space:normal">
                                <div class="d-flex flex-wrap gap-1 align-items-center">
                                <form method="POST" action="{{ route('products.toggle-status', $product) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    @if($product->is_active)
                                        <button type="submit" class="btn btn-sm btn-warning" onclick="return confirm('هل تريد إيقاف هذا المنتج؟')">إيقاف المنتج</button>
                                    @else
                                        <button type="submit" class="btn btn-sm btn-success">تنشيط المنتج</button>
                                    @endif
                                </form>
                                <a class="btn btn-sm btn-outline-success" href="{{ route('products.variants.create',$product) }}">إضافة وحدة</a>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('products.edit',$product) }}">تعديل</a>
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('products.show',$product) }}">عرض</a>
                                <form method="POST" action="{{ route('products.destroy',$product) }}" class="d-inline" onsubmit="return confirm('تأكيد إيقاف المنتج وإخفائه من المتجر؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">حذف / إيقاف</button>
                                </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty text-center py-4">
                                لا توجد منتجات حتى الآن. <a class="btn btn-sm btn-success me-2" href="{{ route('products.create') }}">إضافة أول منتج</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $products->links() }}
        </div>
    </section>

</main>
</div>
@endsection
