@extends('store.layout')
@section('title','إتمام الطلب')
@section('content')
<h1 class="h3 fw-bold mb-4">إتمام الطلب</h1>
<div class="row g-4">
    <div class="col-lg-7">
        <form class="panel p-4" method="POST" action="{{ route('store.checkout.place') }}">
            @csrf
            <h2 class="h5 fw-bold mb-3">بيانات التوصيل</h2>
            <div class="mb-3"><label class="form-label">الاسم بالكامل *</label><input class="form-control" name="customer_name" value="{{ old('customer_name', $accountCustomer?->name ?? '') }}" required maxlength="255"></div>
            <div class="mb-3"><label class="form-label">رقم الموبايل *</label><input class="form-control" name="customer_phone" value="{{ old('customer_phone', $accountCustomer?->phone ?? '') }}" required maxlength="20" inputmode="tel"></div>
            <div class="mb-3"><label class="form-label">العنوان بالتفصيل *</label><textarea class="form-control" name="address" rows="3" required>{{ old('address', $accountCustomer?->address ?? '') }}</textarea></div>

            <div class="mb-3">
                <label class="form-label" for="deliveryGroup">القسم *</label>
                <select class="form-select" id="deliveryGroup" name="delivery_group_id" required>
                    <option value="">اختر قسم التوصيل</option>
                    @foreach($deliveryGroups as $group)
                        <option value="{{ $group->id }}" @selected(old('delivery_group_id') == $group->id)>{{ $group->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="deliveryZone">المنطقة داخل القسم *</label>
                <select class="form-select" id="deliveryZone" name="delivery_zone_id" required disabled>
                    <option value="">اختر القسم أولاً</option>
                </select>
                <small class="text-muted">ستظهر هنا المناطق التابعة للقسم الذي اخترته فقط.</small>
            </div>

            <div class="mb-4"><label class="form-label">ملاحظات (اختياري)</label><textarea class="form-control" name="notes" rows="2">{{ old('notes') }}</textarea></div>
            <div class="alert alert-info small">طريقة الدفع المتاحة حالياً: الدفع نقداً عند الاستلام.</div>
            <button class="btn btn-brand btn-warning w-100" type="submit">تأكيد الطلب</button>
        </form>
    </div>
    <div class="col-lg-5">
        <div class="panel p-4">
            <h2 class="h5 fw-bold mb-3">طلبك</h2>
            @foreach($items as $item)
                <div class="d-flex justify-content-between gap-3 mb-3"><div><div class="fw-semibold">{{ $item->variant->product->name }}</div><small class="muted">{{ $item->variant->name }} × {{ $item->quantity }}</small></div><strong>{{ number_format($item->line_total,2) }} ج.م</strong></div>
            @endforeach
            <hr>
            <div class="d-flex justify-content-between mb-2"><span>الإجمالي الفرعي</span><strong>{{ number_format($subtotal,2) }} ج.م</strong></div>
            <div class="d-flex justify-content-between mb-2"><span>الخصم</span><strong class="text-success">- {{ number_format($discount,2) }} ج.م</strong></div>
            <div class="d-flex justify-content-between mb-2"><span>رسوم التوصيل</span><strong id="deliveryFee">0.00 ج.م</strong></div>
            <div class="d-flex justify-content-between mb-2"><span>الضريبة ({{ $taxRate }}%)</span><strong id="taxValue">{{ number_format(($subtotal-$discount)*$taxRate/100,2) }} ج.م</strong></div>
            <hr>
            <div class="d-flex justify-content-between"><span class="fw-bold">الإجمالي النهائي</span><strong class="price" id="grandTotal">{{ number_format(($subtotal-$discount)*(1+$taxRate/100),2) }} ج.م</strong></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const deliveryGroups = @json($deliveryGroupsForJs);
const groupSelect = document.getElementById('deliveryGroup');
const zoneSelect = document.getElementById('deliveryZone');
const oldGroupId = @json(old('delivery_group_id'));
const oldZoneId = @json(old('delivery_zone_id'));

function updateCheckoutTotal() {
    const fee = Number(zoneSelect?.selectedOptions[0]?.dataset.fee || 0);
    const net = {{ $subtotal-$discount }};
    const taxRate = {{ $taxRate }};
    const tax = net * taxRate / 100;
    document.getElementById('deliveryFee').textContent = fee.toFixed(2) + ' ج.م';
    document.getElementById('taxValue').textContent = tax.toFixed(2) + ' ج.م';
    document.getElementById('grandTotal').textContent = (net + tax + fee).toFixed(2) + ' ج.م';
}

function populateZones(groupId, selectedZoneId = '') {
    const group = deliveryGroups.find(item => String(item.id) === String(groupId));
    zoneSelect.replaceChildren();
    const placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = group ? 'اختر المنطقة داخل القسم' : 'اختر القسم أولاً';
    zoneSelect.appendChild(placeholder);
    if (!group || !group.children.length) {
        zoneSelect.disabled = true;
        updateCheckoutTotal();
        return;
    }
    group.children.forEach(zone => {
        const option = document.createElement('option');
        option.value = zone.id;
        option.dataset.fee = zone.fee;
        option.textContent = `${zone.name} — ${Number(zone.fee).toFixed(2)} ج.م`;
        if (String(zone.id) === String(selectedZoneId)) option.selected = true;
        zoneSelect.appendChild(option);
    });
    zoneSelect.disabled = false;
    updateCheckoutTotal();
}

groupSelect.addEventListener('change', () => populateZones(groupSelect.value));
zoneSelect.addEventListener('change', updateCheckoutTotal);
if (oldGroupId) {
    groupSelect.value = oldGroupId;
    populateZones(oldGroupId, oldZoneId);
} else {
    populateZones('');
}

const orderForm = document.querySelector('form[action="{{ route('store.checkout.place') }}"]');
orderForm?.addEventListener('submit', async event => {
    event.preventDefault();
    const button = orderForm.querySelector('button[type="submit"]');
    if (button) button.disabled = true;
    try {
        const response = await fetch(orderForm.action, {
            method: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json'},
            body: new FormData(orderForm),
            credentials: 'same-origin'
        });
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || 'راجع بيانات الطلب');
        if (data.redirect) window.location.href = data.redirect;
    } catch (error) {
        alert(error.message);
        if (button) button.disabled = false;
    }
});
</script>
@endpush
