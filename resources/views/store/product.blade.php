@extends('store.layout')
@section('title',$product->name)
@section('content')
<div class="mb-3"><a href="{{ route('store.home') }}" class="text-brand">الرئيسية</a> <span class="muted">/ {{ $product->name }}</span></div>
@php($discountRate=max((float)$product->discount_percentage,(float)($product->category?->discount_percentage??0)))
<div class="row g-4"><div class="col-md-5"><div class="panel p-3 h-100"><div class="product-image rounded-4" style="height:360px">@if($product->image)<img src="{{ asset('media/'.$product->image) }}" alt="{{ $product->name }}">@else<span class="image-placeholder">🛒</span>@endif</div></div></div>
<div class="col-md-7"><div class="panel p-4 h-100"><div class="small text-brand fw-bold mb-2">{{ $product->category?->name }}</div><h1 class="h2 fw-bold mb-3">{{ $product->name }}</h1><p class="muted">{{ $product->description }}</p>
<form method="POST" action="{{ route('store.cart.add') }}" class="mt-4" data-ajax-cart>@csrf
@if($product->sales_mode==='shape')
<label class="form-label fw-bold">اختار الشكل أو النوع</label><div class="row g-2 mb-3">@foreach($product->variants as $variant)<div class="col-6"><label class="border rounded-3 p-3 d-block h-100"><input type="radio" name="variant_id" value="{{ $variant->id }}" data-price="{{ number_format((float)$variant->selling_price*(1-$discountRate/100),2,'.','') }}" data-stock="{{ $variant->stock_quantity }}" data-unit="{{ $variant->unit }}" {{ $loop->first?'checked':'' }} {{ (float)$variant->stock_quantity<=0?'disabled':'' }}> <strong>{{ $variant->name }}</strong><div class="price mt-2">{{ number_format((float)$variant->selling_price*(1-$discountRate/100),2) }} ج.م</div><small class="muted">المتاح: {{ number_format((float)$variant->stock_quantity,3) }}</small></label></div>@endforeach</div>
@else
<input type="hidden" name="variant_id" value="{{ $product->variants->first()->id }}" id="variantId">
@endif
@if($product->sales_mode==='weight')
@php($v=$product->variants->first())
<div class="mb-3"><div class="price fs-4">{{ number_format((float)$v->selling_price*(1-$discountRate/100),2) }} ج.م / {{ $v->unit==='kg'?'كيلو':'جرام' }}</div><small class="muted">المتاح: {{ number_format((float)$v->stock_quantity,3) }} {{ $v->unit==='kg'?'كيلو':'جرام' }}</small></div>
<div class="border rounded-3 p-3 mb-3"><label class="form-label fw-bold">الكمية أو المبلغ</label><div class="mb-3"><label class="form-label" for="weightInput">الوزن ({{ $v->unit==='kg'?'كيلو':'جرام' }})</label><input class="form-control" type="number" id="weightInput" name="quantity" min="0.001" step="0.001" placeholder="اكتب الوزن مباشرة"></div><div><label class="form-label" for="amountInput">المبلغ (ج.م)</label><input class="form-control" type="number" id="amountInput" min="0.01" step="0.01" placeholder="اكتب المبلغ مباشرة"></div></div>
@else
<div class="d-flex align-items-center gap-3 mb-3"><span class="price fs-4" id="selectedPrice">{{ number_format((float)$product->variants->first()->selling_price*(1-$discountRate/100),2) }} ج.م</span><span class="small muted" id="selectedStock"></span></div>
<div class="row g-2 align-items-end mb-3"><div class="col-4"><label class="form-label">العدد</label><input class="form-control" type="number" name="quantity" min="1" step="1" value="1" required></div></div>
@endif
<button class="btn btn-brand btn-lg w-100" id="addButton" {{ $product->variants->every(fn($x)=>(float)$x->stock_quantity<=0)?'disabled':'' }}>أضف إلى السلة</button>
</form></div></div></div>
<script>
(function(){const form=document.querySelector('form[data-ajax-cart]'),button=document.getElementById('addButton');
@if($product->sales_mode==='shape')
const radios=[...document.querySelectorAll('input[name="variant_id"]')];function sync(){const r=radios.find(x=>x.checked);if(!r)return;const stock=Number(r.dataset.stock);document.getElementById('selectedPrice').textContent=r.dataset.price+' ج.م';document.getElementById('selectedStock').textContent='المتاح: '+stock;button.disabled=stock<=0;}radios.forEach(r=>r.addEventListener('change',sync));
@elseif($product->sales_mode==='weight')
const weight=document.getElementById('weightInput'),amount=document.getElementById('amountInput'),price={{ (float)$product->variants->first()->selling_price*(1-$discountRate/100) }};let lastEdited='weight';weight.addEventListener('input',function(){lastEdited='weight';const q=Number(weight.value);amount.value=q>0&&price>0?(q*price).toFixed(2):'';});amount.addEventListener('input',function(){lastEdited='amount';const a=Number(amount.value);weight.value=a>0&&price>0?(a/price).toFixed(3):'';});form.addEventListener('submit',function(){if(lastEdited==='amount'&&Number(amount.value)>0&&price>0){weight.value=(Number(amount.value)/price).toFixed(3);}weight.name='quantity';amount.removeAttribute('name');});
@else
const variant={{ $product->variants->first()->id }},stock={{ (float)$product->variants->first()->stock_quantity }};button.disabled=stock<=0;
@endif
})();
</script>
@endsection
