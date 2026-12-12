@extends('layouts.admin')

@section('title', 'إنشاء مرتجع مشتريات')

@push('styles')
<style>

        .container {
            max-width: 1100px;
            margin: auto;
        }
    </style>
@endpush

@section('content')
<div class="container-fluid py-3">
<div class="container">
    <h2>{{ isset($purchaseReturn) ? 'تعديل مرتجع مشتريات' : 'إنشاء مرتجع مشتريات' }}</h2>

    <div class="card mb-3">
        <div class="card-body">
            <p><strong>رقم الفاتورة:</strong> {{ $purchase->invoice_number }}</p>
            <p><strong>المورد:</strong> {{ $purchase->supplier->name ?? $purchase->supplier_name }}</p>
            <p><strong>تاريخ الفاتورة:</strong> {{ $purchase->purchased_at?->format('Y-m-d H:i') }}</p>
        </div>
    </div>

    <form action="{{ isset($purchaseReturn)
        ? route('purchase-returns.update', $purchaseReturn->id)
        : route('purchase-returns.store', $purchase->id) }}"
        method="POST">

        @csrf

        @if(isset($purchaseReturn))
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="returned_at" class="form-label">تاريخ المرتجع</label>
            <input type="datetime-local"
                name="returned_at"
                id="returned_at"
                class="form-control"
                value="{{ old('returned_at', isset($purchaseReturn) ? $purchaseReturn->returned_at?->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                required>
        </div>

        <div class="mb-3">
            <label for="reason" class="form-label">سبب المرتجع</label>
            <textarea name="reason" id="reason" class="form-control" rows="2">{{ old('reason', $purchaseReturn->reason ?? '') }}</textarea>
        </div>

        <h5>أصناف الفاتورة</h5>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>الصنف</th>
                        <th>الكمية المشتراة</th>
                        <th>الكمية المرتجعة سابقًا</th>
                        <th>المتاح للمرتجع</th>
                        <th>كمية المرتجع الآن</th>
                        <th>تكلفة الوحدة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchase->items as $item)
                        @php
                            $currentReturnItem = ($returnedItems ?? collect())->get($item->id);

                            $currentReturnQuantity = (float) ($currentReturnItem->quantity ?? 0);

                            $previouslyReturned = (float) $item->returned_quantity
                                - $currentReturnQuantity;

                            $availableQuantity = (float) $item->quantity
                                - (float) $item->returned_quantity
                                + $currentReturnQuantity;
                        @endphp

                        @if($availableQuantity > 0 || $currentReturnItem)
                            <tr>
                                <td>
                                    {{ $item->product_name }}

                                    <input type="hidden"
                                        name="items[{{ $item->id }}][purchase_item_id]"
                                        value="{{ $item->id }}">
                                </td>

                                <td>{{ number_format($item->quantity, 3) }}</td>

                                <td>{{ number_format($previouslyReturned, 3) }}</td>

                                <td>{{ number_format($availableQuantity, 3) }}</td>

                                <td>
                                    <input type="number"
                                        name="items[{{ $item->id }}][quantity]"
                                        class="form-control"
                                        min="0"
                                        max="{{ $availableQuantity }}"
                                        step="0.001"
                                        value="{{ old('items.'.$item->id.'.quantity', $currentReturnQuantity) }}">
                                </td>

                                <td>{{ number_format($item->unit_cost, 2) }}</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>

    <button type="submit" class="btn btn-primary">
        {{ isset($purchaseReturn) ? 'حفظ التعديلات' : 'حفظ المرتجع' }}
    </button>
        <a href="{{ route('purchases.show', $purchase->id) }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
</div>
@endsection
