@extends('store.layout')
@section('title','الرئيسية')
@section('content')
@php($storeSettings = \App\Models\StoreSetting::first())
<section class="hero-store mb-4"><div class="container"><div class="hero-copy"><span class="badge rounded-pill text-bg-light text-success px-3 py-2 mb-3">جودة وتوفير</span><h1>{{ $storeSettings?->storefront_hero_title ?: 'عز العرب ماركت' }}</h1><p>{{ $storeSettings?->storefront_hero_subtitle ?: 'كل احتياجاتك.. في مكان واحد' }}</p><a href="#products" class="btn btn-store btn-lg px-4">تسوق الآن <i class="bi bi-cart3"></i></a></div></div></section>
<div class="container pb-4">

<section id="categories" class="mb-5"><div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h4 section-title mb-0">تسوق حسب الأقسام</h2><a class="small fw-bold text-brand" href="#products">عرض المنتجات <i class="bi bi-arrow-left"></i></a></div><div class="row g-3">@forelse($categories as $category)<div class="col-6 col-sm-4 col-md-3 col-lg-2"><a class="category-tile" data-category-filter="{{ $category->id }}" href="{{ route('store.home',['category'=>$category->id]) }}">@if($category->image)<img src="{{ asset('media/'.$category->image) }}" alt="{{ $category->name }}" class="mb-2">@else<div class="py-3"><i class="bi bi-basket2 fs-1 text-brand"></i></div>@endif<div class="fw-bold">{{ $category->name }}</div></a></div>@empty<div class="col-12"><div class="alert alert-light">لا توجد أقسام متاحة حاليًا.</div></div>@endforelse</div></section>
<section id="products" data-products-section><div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-3"><div><h2 class="h4 section-title mb-1">أحدث المنتجات</h2><p class="muted mb-0">اختيارات مميزة من منتجات المتجر</p></div><form class="d-flex gap-2" method="GET" action="{{ route('store.home') }}"><input type="hidden" name="category" value="{{ request('category') }}"><input style="min-width:180px" name="search" class="form-control store-live-search" autocomplete="off" value="{{ request('search') }}" placeholder="ابحث عن منتج"><button class="btn btn-store">بحث</button></form></div>
<div data-live-results><div class="row g-3 g-lg-4">@forelse($products as $product)@php($variant=$product->variants->first())@php($shapeOptions=$product->sales_mode==='shape' ? $product->variants->map(fn($v)=>['id'=>$v->id,'name'=>$v->name,'price'=>round((float)$v->selling_price*(1-max((float)$product->discount_percentage,(float)($product->category?->discount_percentage??0))/100),2),'stock'=>(float)$v->stock_quantity,'unit'=>$v->unit,'image'=>$v->image ? asset('media/'.$v->image) : null]) : collect())}<div class="col-6 col-md-4 col-xl-3"><article class="product-card"><a href="{{ route('store.product',$product) }}" @if($product->sales_mode==='shape') data-open-shapes data-product-name="{{ $product->name }}" data-variants="{{ $shapeOptions->toJson() }}" @endif><div class="product-image">@if($product->image)<img src="{{ asset('media/'.$product->image) }}" alt="{{ $product->name }}">@else<span class="image-placeholder fs-1">🛒</span>@endif</div></a><div class="p-3"><div class="small muted mb-1">{{ $product->category?->name ?? 'منتجات' }}</div><a href="{{ route('store.product',$product) }}" @if($product->sales_mode==='shape') data-open-shapes data-product-name="{{ $product->name }}" data-variants="{{ $shapeOptions->toJson() }}" @endif class="fw-bold d-block mb-2">{{ $product->name }}</a>@if($variant)
@php($rate=max((float)$product->discount_percentage,(float)($product->category?->discount_percentage??0)))
@if($product->sales_mode==='shape')
<button type="button" class="btn btn-store w-100" data-open-shapes data-product-name="{{ $product->name }}" data-variants="{{ $shapeOptions->toJson() }}">اختار الشكل والكمية</button>
@else
<div class="small muted mb-2">{{ $product->sales_mode==='weight' ? 'يباع بالوزن' : $variant->name.' · قطعة' }}</div>
<div class="d-flex justify-content-between align-items-center gap-2 flex-wrap"><span class="price">{{ number_format((float)$variant->selling_price*(1-$rate/100),2) }} ج.م @if($product->sales_mode==='weight') / {{ $variant->unit==='kg'?'كيلو':'جرام' }} @endif</span>@if($product->sales_mode==='piece')<form method="POST" action="{{ route('store.cart.add') }}" data-ajax-cart>@csrf<input type="hidden" name="variant_id" value="{{ $variant->id }}"><button class="btn btn-sm btn-store" {{ (float)$variant->stock_quantity<=0?'disabled':'' }}>أضف للسلة</button></form>@else<a class="btn btn-sm btn-store" href="{{ route('store.product',$product) }}">حدد الوزن أو السعر</a>@endif</div>
@endif
@endif</div></article></div>@empty<div class="col-12"><div class="bg-white rounded-4 border text-center p-5"><i class="bi bi-search fs-1 text-muted"></i><h3 class="h5 mt-2">مفيش منتجات مطابقة</h3><p class="muted mb-0">جرّب كلمة بحث أو قسم تاني.</p></div></div>@endforelse</div><div class="mt-4">{{ $products->links() }}</div></div></section>
</div>

<div class="shape-modal" id="shapePickerModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="shapePickerTitle" hidden>
    <div class="shape-modal-backdrop" data-shape-close></div>
    <div class="shape-modal-dialog">
        <div class="shape-modal-header">
            <div>
                <h5 id="shapePickerTitle">اختار الشكل والكمية</h5>
                <div class="small text-muted">حدد الكمية المطلوبة من كل شكل</div>
            </div>
            <button type="button" class="shape-modal-close" data-shape-close aria-label="إغلاق">×</button>
        </div>
        <div class="shape-modal-body">
            <div class="row g-3" id="shapePickerItems"></div>
        </div>
        <div class="shape-modal-footer">
            <strong>الإجمالي: <span id="shapePickerTotal">0.00</span> ج.م</strong>
            <button type="button" class="btn btn-store" id="shapePickerAdd">أضف الاختيارات للسلة</button>
        </div>
    </div>
</div>

 </div>
</div>
@endsection

@push('styles')
<style>
.shape-modal[hidden]{display:none!important}.shape-modal{position:fixed;inset:0;z-index:2000;display:flex;align-items:center;justify-content:center;padding:16px}.shape-modal-backdrop{position:absolute;inset:0;background:rgba(12,25,17,.68)}.shape-modal-dialog{position:relative;z-index:1;width:min(900px,100%);max-height:90vh;display:flex;flex-direction:column;background:#fff;border-radius:18px;box-shadow:0 20px 70px #0005;overflow:hidden}.shape-modal-header,.shape-modal-footer{padding:16px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px;border-bottom:1px solid #e6ece8}.shape-modal-header h5{margin:0 0 4px;font-weight:900}.shape-modal-close{border:0;background:#eef2ef;color:#25382c;border-radius:50%;width:38px;height:38px;font-size:25px;line-height:1}.shape-modal-body{padding:18px;overflow:auto}.shape-modal-footer{border-top:1px solid #e6ece8;border-bottom:0;flex-wrap:wrap}.shape-variant-image{width:100%;aspect-ratio:1/1;object-fit:contain;background:#f7f9f7;border-radius:12px}.shape-qty-btn{min-width:38px;min-height:38px;font-weight:900}.shape-modal-open{overflow:hidden}
</style>
@endpush

@push('scripts')
<script>
(function(){
    let searchTimer = null;
    let activeSearchController = null;
    const sectionSelector = '[data-products-section]';

    async function liveSearch(value, sourceInput){
        const section = document.querySelector(sectionSelector);
        const results = section?.querySelector('[data-live-results]');
        if(!section || !results) return;
        if(activeSearchController) activeSearchController.abort();
        activeSearchController = new AbortController();
        const url = new URL(window.location.href);
        const category = section.querySelector('input[name="category"]')?.value || url.searchParams.get('category') || '';
        if(value.trim()) url.searchParams.set('search', value.trim()); else url.searchParams.delete('search');
        if(category) url.searchParams.set('category', category); else url.searchParams.delete('category');
        url.searchParams.delete('page');
        section.classList.add('opacity-50');
        try{
            const response = await fetch(url.toString(), {headers:{'X-Requested-With':'XMLHttpRequest','Accept':'text/html'}, credentials:'same-origin', signal:activeSearchController.signal});
            if(!response.ok) throw new Error('تعذر تنفيذ البحث');
            const html = await response.text();
            const doc = new DOMParser().parseFromString(html,'text/html');
            const nextResults = doc.querySelector(sectionSelector+' [data-live-results]');
            if(!nextResults) throw new Error('تعذر عرض نتائج البحث');
            const current = document.querySelector(sectionSelector+' [data-live-results]');
            if(current) current.innerHTML = nextResults.innerHTML;
            document.querySelectorAll('.store-live-search').forEach(input=>{ if(input!==sourceInput) input.value=value; });
            history.replaceState({},'',url.toString());
        }catch(error){ if(error.name!=='AbortError') console.error(error); }
        finally{ section.classList.remove('opacity-50'); }
    }

    document.addEventListener('input', function(event){
        const input = event.target.closest('.store-live-search');
        if(!input) return;
        document.querySelectorAll('.store-live-search').forEach(other=>{if(other!==input) other.value=input.value;});
        clearTimeout(searchTimer);
        searchTimer = setTimeout(()=>liveSearch(input.value,input),250);
    });
    document.addEventListener('submit', function(event){
        const form=event.target.closest('form');
        if(!form || !form.querySelector('.store-live-search')) return;
        event.preventDefault();
        const input=form.querySelector('.store-live-search');
        liveSearch(input.value,input);
    });

    document.addEventListener('change', function(event){
        const select=event.target.closest('[data-shape-select]'); if(!select) return;
        const option=select.selectedOptions[0], card=select.closest('.product-card'); if(!option||!card) return;
        const price=card.querySelector('[data-shape-price]'), stock=card.querySelector('[data-shape-stock]'), button=card.querySelector('button[type=submit]');
        if(price) price.textContent=Number(option.dataset.price||0).toFixed(2)+' ج.م';
        if(stock){const qty=Number(option.dataset.stock||0);stock.textContent='المتاح: '+qty.toLocaleString('ar-EG');stock.classList.toggle('text-danger',qty<=0);stock.classList.toggle('text-success',qty>0);}
        if(button) button.disabled=Number(option.dataset.stock||0)<=0;
    });

    async function loadCategory(url, clicked){
        const section=document.querySelector(sectionSelector); if(!section) return;
        const nextUrl=new URL(url,window.location.origin);
        const term=document.querySelector('.store-live-search')?.value?.trim();
        if(term) nextUrl.searchParams.set('search',term);
        section.classList.add('opacity-50');
        try {
            const response=await fetch(nextUrl.toString(),{headers:{'X-Requested-With':'XMLHttpRequest'}});
            if(!response.ok) throw new Error('تعذر تحميل منتجات القسم');
            const html=await response.text();
            const doc=new DOMParser().parseFromString(html,'text/html');
            const next=doc.querySelector(sectionSelector);
            if(!next) throw new Error('تعذر عرض المنتجات');
            section.replaceWith(next);
            document.querySelectorAll('.store-live-search').forEach(input=>input.value=term||'');
            history.pushState({},'',nextUrl.toString());
            document.querySelectorAll('[data-category-filter]').forEach(a=>a.classList.toggle('active', clicked===a));
        } catch(e){ window.location.href=nextUrl.toString(); }
    }
    document.addEventListener('click',function(e){
        const a=e.target.closest('[data-category-filter]'); if(!a) return;
        if(e.ctrlKey||e.metaKey||e.button!==0) return;
        e.preventDefault(); loadCategory(a.href,a);
    });
    document.addEventListener('click',function(e){
        const a=e.target.closest(sectionSelector+' .pagination a'); if(!a) return;
        e.preventDefault(); loadCategory(a.href,null);
    });
    window.addEventListener('popstate',()=>window.location.reload());

    const pickerEl=document.getElementById('shapePickerModal');
    if(pickerEl){
      const itemsBox=document.getElementById('shapePickerItems'); let activeVariants=[];
      const money=n=>Number(n||0).toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2});
      const closePicker=()=>{pickerEl.hidden=true;pickerEl.setAttribute('aria-hidden','true');document.body.classList.remove('shape-modal-open');};
      const openPicker=()=>{pickerEl.hidden=false;pickerEl.setAttribute('aria-hidden','false');document.body.classList.add('shape-modal-open');};
      function updateTotal(){let total=0;itemsBox.querySelectorAll('[data-shape-row]').forEach(row=>{const q=Number(row.querySelector('[data-qty]').value||0),price=Number(row.dataset.price||0);total+=q*price;row.querySelector('[data-line-total]').textContent=money(q*price);});document.getElementById('shapePickerTotal').textContent=money(total);}
      document.addEventListener('click',e=>{const trigger=e.target.closest('[data-open-shapes]');if(!trigger)return;e.preventDefault();try{activeVariants=JSON.parse(trigger.dataset.variants||'[]');}catch(_){activeVariants=[];}if(!activeVariants.length)return;document.getElementById('shapePickerTitle').textContent=trigger.dataset.productName||'اختار الشكل والكمية';itemsBox.innerHTML='';activeVariants.forEach(v=>{const available=Number(v.stock||0);const row=document.createElement('div');row.className='col-6 col-md-4';row.innerHTML=`<div class="border rounded-4 p-2 h-100" data-shape-row data-price="${Number(v.price)}"><div class="ratio ratio-1x1 bg-light rounded-3 overflow-hidden mb-2">${v.image?`<img class="shape-variant-image" src="${v.image}" alt="">`:'<div class="d-flex align-items-center justify-content-center fs-1">🛒</div>'}</div><div class="fw-bold small mb-1"></div><div class="text-success fw-bold small mb-1">${money(v.price)} ج.م</div><div class="text-muted" style="font-size:12px">المتاح: ${available}</div><div class="d-flex align-items-center justify-content-between gap-1 mt-2"><button type="button" class="btn btn-outline-secondary shape-qty-btn" data-minus ${available<=0?'disabled':''}>−</button><input class="form-control form-control-sm text-center" style="max-width:70px" type="number" min="0" max="${available}" step="${v.unit==='piece'?'1':'0.001'}" value="0" data-qty ${available<=0?'disabled':''}><button type="button" class="btn btn-outline-secondary shape-qty-btn" data-plus ${available<=0?'disabled':''}>+</button></div><div class="small mt-2">الإجمالي: <b data-line-total>0.00</b> ج.م</div></div>`;row.querySelector('.fw-bold.small').textContent=v.name;row.querySelector('[data-shape-row]').dataset.variantId=v.id;itemsBox.appendChild(row);});updateTotal();openPicker();});
      pickerEl.addEventListener('click',e=>{if(e.target.closest('[data-shape-close]'))closePicker();});
      document.addEventListener('keydown',e=>{if(e.key==='Escape'&&!pickerEl.hidden)closePicker();});
      itemsBox.addEventListener('click',e=>{const row=e.target.closest('[data-shape-row]');if(!row)return;const input=row.querySelector('[data-qty]');const step=input.step==='1'?1:0.25;if(e.target.closest('[data-plus]'))input.value=Math.min(Number(input.max),Number(input.value||0)+step);if(e.target.closest('[data-minus]'))input.value=Math.max(0,Number(input.value||0)-step);updateTotal();});
      itemsBox.addEventListener('input',e=>{if(e.target.matches('[data-qty]')){const max=Number(e.target.max);let val=Math.max(0,Math.min(max,Number(e.target.value||0)));if(e.target.step==='1')val=Math.floor(val);e.target.value=val;updateTotal();}});
      document.getElementById('shapePickerAdd').addEventListener('click', async () => {
    const selected = [];

    itemsBox.querySelectorAll('[data-shape-row]').forEach(row => {
        const quantity = Number(row.querySelector('[data-qty]').value || 0);

        if (quantity > 0) {
            selected.push({
                variant_id: Number(row.dataset.variantId),
                quantity: quantity
            });
        }
    });

    if (!selected.length) {
        alert('اختار كمية من شكل واحد على الأقل.');
        return;
    }

    const btn = document.getElementById('shapePickerAdd');
    btn.disabled = true;

    try {
        for (const item of selected) {
            const body = new FormData();

            body.append('_token', document.querySelector('meta[name="csrf-token"]')?.content || '');
            body.append('variant_id', item.variant_id);
            body.append('quantity', item.quantity);

            const response = await fetch('{{ route('store.cart.add') }}', {
                method: 'POST',
                body,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message ||
                    Object.values(data.errors || {}).flat()[0] ||
                    'تعذرت إضافة الاختيارات'
                );
            }

            document.querySelectorAll('#storeCartCount,#storeCartCountFloating')
                .forEach(el => el.textContent = data.count);
        }

        closePicker();
        alert('تمت إضافة الاختيارات إلى السلة بنجاح.');

    } catch (err) {
        alert(err.message);
    } finally {
        btn.disabled = false;
    }
});
    }

})();
</script>
@endpush
