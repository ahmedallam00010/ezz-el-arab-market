@extends('layouts.admin')

@section('title', 'سجل مرتجعات المشتريات')

@push('styles')
<style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }
    </style>
@endpush

@section('content')
<div class="container-fluid py-3">
<div class="container">

    <h2 class="mb-4">سجل مرتجعات المشتريات</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form method="GET" action="{{ route('purchase-returns.index') }}" class="mb-4">
        <div class="input-group">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="ابحث برقم المرتجع أو الفاتورة أو المورد"
                value="{{ request('search') }}"
            >

            <button type="submit" class="btn btn-primary">بحث</button>

            <a href="{{ route('purchase-returns.index') }}" class="btn btn-secondary">
                إعادة ضبط
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center align-middle">

            <thead class="table-dark">
                <tr>
                    <th>رقم المرتجع</th>
                    <th>رقم فاتورة الشراء</th>
                    <th>المورد</th>
                    <th>تاريخ المرتجع</th>
                    <th>قيمة المرتجع</th>
                    <th>المسؤول</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>

            <tbody>
                @forelse($returns as $return)
                    <tr>
                        <td>{{ $return->return_number }}</td>

                        <td>
                            {{ $return->purchase?->invoice_number ?? '-' }}
                        </td>

                        <td>
                            {{ $return->supplier?->name ?? '-' }}
                        </td>

                        <td>
                            {{ $return->returned_at?->format('Y-m-d H:i') }}
                        </td>

                        <td>
                            {{ number_format($return->total, 2) }} جنيه
                        </td>

                        <td>
                            {{ $return->user?->name ?? '-' }}
                        </td>

                        <td>
                            <a href="{{ route('purchase-returns.edit', $return->id) }}"
                            class="btn btn-warning btn-sm">
                                تعديل
                            </a>
                            <form action="{{ route('purchase-returns.destroy', $return->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('هل أنت متأكد من حذف هذا المرتجع؟ سيتم إعادة الكميات للمخزون وتحديث حساب فاتورة الشراء.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">لا توجد مرتجعات مسجلة.</td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="mt-3">
        {{ $returns->links() }}
    </div>

    <a href="{{ route('purchases.index') }}" class="btn btn-secondary mt-3">
        العودة لفواتير الشراء
    </a>

</div>
</div>
@endsection
