<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'عز العرب ماركت') | عز العرب ماركت</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @php($storeTheme = \App\Models\StoreSetting::value('storefront_theme') ?? 'green')
    @php($storeSettings = \App\Models\StoreSetting::first())
    @php($customHero = $storeTheme === 'red' ? $storeSettings?->storefront_hero_red : $storeSettings?->storefront_hero_green)
    @php($heroImage = $customHero ? asset('media/'.$customHero) : asset($storeTheme === 'red' ? 'images/storefront/red-hero.png' : 'images/storefront/green-hero.webp'))
    <style>
        :root{--brand:#087b35;--brand-dark:#075c2b;--brand-soft:#eaf7ee;--ink:#17251c;--muted:#68776d;--line:#e6ece8;--page:#f7f9f7;--accent:#f5c400}
        @if($storeTheme === 'red') :root{--brand:#c90016;--brand-dark:#9f0011;--brand-soft:#fff0f1;--page:#fffafa;--line:#f0e1e2} @endif
        *{font-family:'Cairo',sans-serif}html,body{min-height:100%;margin:0}body{min-height:100vh;display:flex;flex-direction:column;background:var(--page);color:var(--ink)}main{flex:1 0 auto}footer.footer{flex-shrink:0;margin-top:auto!important}a{text-decoration:none;color:inherit}
        .store-top{background:var(--brand-dark);color:white;font-size:.82rem}.store-head{background:#fff}.store-logo{max-width:210px;max-height:74px;object-fit:contain}.store-brand{font-weight:900;color:var(--brand-dark);font-size:1.45rem;line-height:1.2}.search-box{border:1px solid #dfe6e1;border-radius:30px;overflow:hidden;background:#f8faf8}.search-box input{border:0!important;background:transparent!important;box-shadow:none!important;min-height:44px}.search-box button{background:var(--brand);color:#fff;border:0;padding:0 18px}.store-nav{background:var(--brand);color:#fff;position:sticky;top:0;z-index:1030;box-shadow:0 3px 12px #00000018}.store-nav .nav-link{color:#fff;font-weight:800;padding:.8rem 1rem;border-radius:8px}.store-nav .nav-link:hover,.store-nav .nav-link.active{background:#ffffff25;color:#fff}.btn-store{background:var(--brand);border:1px solid var(--brand);color:#fff;font-weight:800}.btn-store:hover{background:var(--brand-dark);border-color:var(--brand-dark);color:#fff}.btn-store-outline{border:1px solid var(--brand);color:var(--brand);background:#fff;font-weight:800}.btn-store-outline:hover{background:var(--brand);color:#fff}.hero-store{min-height:330px;background-image:linear-gradient(90deg,rgba(0,0,0,.04),rgba(0,0,0,.04)),url('{{ $heroImage }}');background-size:cover;background-position:70% center;border-radius:0 0 18px 18px;display:flex;align-items:center;overflow:hidden}.hero-copy{max-width:48%;padding:34px 5%;background:linear-gradient(90deg,rgba(255,255,255,.92),rgba(255,255,255,.68),transparent);border-radius:18px;text-shadow:0 1px 8px #ffffff75}.hero-copy h1{font-size:clamp(1.7rem,3.6vw,3.4rem);font-weight:900;color:var(--brand-dark)}.hero-copy p{font-weight:800;font-size:1.15rem}.service-tile,.category-tile,.product-card{background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:0 4px 15px #173b250a}.service-tile{padding:16px 10px;text-align:center;height:100%;font-weight:800}.service-tile i{font-size:1.7rem;color:var(--brand)}.category-tile{display:block;padding:15px 10px;text-align:center;height:100%;transition:.2s}.category-tile:hover,.product-card:hover{transform:translateY(-3px);box-shadow:0 9px 24px #173b2515}.category-tile img{width:76px;height:65px;object-fit:contain}.category-chip{border:1px solid var(--line);background:#fff;border-radius:30px;padding:9px 18px;white-space:nowrap}.category-chip.active,.category-chip:hover{background:var(--brand);color:#fff;border-color:var(--brand)}.section-title{font-weight:900;color:#17251c}.section-title:after{content:'';display:block;width:64px;height:3px;background:var(--brand);margin-top:8px;border-radius:9px}.product-card{height:100%;overflow:hidden;transition:.2s}.product-image{width:100%;aspect-ratio:1/1;height:auto;background:#f4f7f4;display:grid;place-items:center;overflow:hidden}.product-image img{display:block;width:100%;height:100%;max-width:100%;max-height:100%;object-fit:contain;padding:10px}.price{font-weight:900;color:var(--brand);font-size:1.05rem}.muted{color:var(--muted)}.footer{background:var(--brand-dark);color:#fff}.form-control,.form-select{min-height:44px;border-color:#dce5de;border-radius:10px}.form-control:focus,.form-select:focus{border-color:var(--brand);box-shadow:0 0 0 .2rem color-mix(in srgb,var(--brand) 14%,transparent)}
        @media(max-width:767px){.hero-store{background-position:68% center}.hero-copy{max-width:72%;background:rgba(255,255,255,.86);margin:12px;border-radius:14px}.store-logo{max-width:145px}.hero-store{min-height:240px;background-position:center}.hero-copy{max-width:68%;padding:20px 4%}.hero-copy p{font-size:.9rem}.store-nav .nav-link{padding:.55rem .7rem}}
        .store-floating-cart{right:18px;bottom:18px;z-index:1040;padding:12px 18px;border:2px solid #fff}@media(max-width:480px){.store-floating-cart{right:12px;bottom:12px}.hero-copy{max-width:75%}.hero-copy h1{font-size:1.4rem}.hero-copy p{font-size:.78rem}}
    </style>
    @stack('styles')
</head>
<body class="store-theme-{{ $storeTheme }}">
<div class="store-top py-2"><div class="container d-flex justify-content-between flex-wrap gap-2"><span><i class="bi bi-truck"></i> التوصيل متاح حسب مناطق الخدمة</span><span><i class="bi bi-shop"></i> مرحباً بيك في عز العرب ماركت</span></div></div>
<header class="store-head"><div class="container py-3"><div class="row align-items-center g-3"><div class="col-6 col-lg-3"><a href="{{ route('store.home') }}" class="d-flex align-items-center gap-2">@if($storeSettings?->logo)<img class="store-logo" src="{{ asset('media/'.$storeSettings->logo) }}" alt="عز العرب ماركت">@else<span class="store-brand"><i class="bi bi-cart4"></i> عز العرب ماركت</span>@endif</a></div><div class="col-12 col-lg-6 order-3 order-lg-2"><form class="search-box d-flex" method="GET" action="{{ route('store.home') }}"><input class="form-control store-live-search" name="search" autocomplete="off" value="{{ request('search') }}" placeholder="ابحث عن منتج..."><button aria-label="بحث"><i class="bi bi-search"></i></button></form></div><div class="col-6 col-lg-3 order-2 order-lg-3 text-start"><a class="btn btn-store-outline position-relative" href="{{ route('store.cart') }}"><i class="bi bi-cart3"></i> سلة التسوق <span class="badge text-bg-danger" id="storeCartCount">{{ collect(session('store_cart', []))->sum() }}</span></a></div></div></div></header>
<nav class="navbar navbar-expand-lg store-nav"><div class="container"><button class="navbar-toggler text-white border-white" type="button" data-bs-toggle="collapse" data-bs-target="#storeNav"><i class="bi bi-list fs-3"></i></button><div class="collapse navbar-collapse" id="storeNav"><ul class="navbar-nav gap-lg-2"><li class="nav-item"><a class="nav-link" href="{{ route('store.home') }}"><i class="bi bi-house-fill"></i> الرئيسية</a></li><li class="nav-item"><a class="nav-link" href="{{ route('store.home') }}#categories"><i class="bi bi-grid-fill"></i> الأقسام</a></li><li class="nav-item"><a class="nav-link" href="{{ route('store.home') }}#products"><i class="bi bi-tags-fill"></i> العروض والمنتجات</a></li>@if(session('store_customer_id'))<li class="nav-item"><a class="nav-link" href="{{ route('store.profile') }}">حسابي</a></li><li class="nav-item"><form method="POST" action="{{ route('store.logout') }}">@csrf<button class="btn btn-link nav-link">خروج</button></form></li>@else<li class="nav-item"><a class="nav-link" href="{{ route('store.login.form') }}">تسجيل الدخول</a></li><li class="nav-item"><a class="nav-link" href="{{ route('store.register.form') }}">إنشاء حساب</a></li>@endif</ul>@auth
@if(auth()->user()->canManageAppearance())<a class="btn btn-light btn-sm fw-bold me-auto" href="{{ route('appearance.edit') }}">إدارة المظهر</a>@endif
@if(auth()->user()->isSuperAdmin())<a class="btn btn-warning btn-sm fw-bold me-2" href="{{ route('dashboard') }}">لوحة الإدارة</a>@endif
@endauth</div></div></nav>
<a class="btn btn-store position-fixed shadow-lg rounded-pill store-floating-cart" href="{{ route('store.cart') }}" aria-label="فتح سلة التسوق"><i class="bi bi-cart3"></i> السلة <span class="badge text-bg-light text-dark" id="storeCartCountFloating">{{ collect(session('store_cart', []))->sum() }}</span></a>
<main>
@if(session('success'))<div class="container mt-3"><div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div></div>@endif
@if(session('error'))<div class="container mt-3"><div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div></div>@endif
@if($errors->any())<div class="container mt-3"><div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div></div>@endif
@yield('content')
</main>
<footer class="footer mt-auto py-4">
    <div class="container">
        <div class="row align-items-center gy-3 text-center text-md-start">
            <div class="col-md-4">
                <strong class="fs-5">عز العرب ماركت</strong>
                <div class="small opacity-75">كل احتياجات بيتك في مكان واحد</div>
            </div>
            <div class="col-md-4 text-center">
                <div class="fw-bold">Designed &amp; Developed by Ahmed Allam</div>
                <a class="d-inline-flex align-items-center gap-2 text-white fw-bold mt-1" href="tel:01091262002" dir="ltr" aria-label="اتصل على 01091262002">
                    <i class="bi bi-telephone-fill"></i> 01091262002
                </a>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="small opacity-75">© {{ date('Y') }} جميع الحقوق محفوظة</div>
            </div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>@stack('scripts')
<script>
(function(){
 const csrf=document.querySelector('meta[name="csrf-token"]')?.content||'';
 function updateCounters(count){['storeCartCount','storeCartCountFloating'].forEach(id=>{const el=document.getElementById(id);if(el)el.textContent=count;});}
 function notice(message,error=false){let el=document.getElementById('storeAjaxNotice');if(!el){el=document.createElement('div');el.id='storeAjaxNotice';document.body.appendChild(el);}el.className='alert '+(error?'alert-danger':'alert-success')+' position-fixed top-0 start-50 translate-middle-x shadow';el.style.cssText='z-index:2200;margin-top:90px;min-width:240px;text-align:center';el.textContent=message;el.hidden=false;clearTimeout(el._timer);el._timer=setTimeout(()=>el.hidden=true,2600);}
 function updateSummary(data){const map={cartSubtotal:data.subtotal,cartDiscount:data.discount,cartNet:data.net};Object.entries(map).forEach(([id,val])=>{const el=document.getElementById(id);if(el)el.textContent=Number(val||0).toFixed(2);});}
 document.addEventListener('click',async function(event){
  const button=event.target.closest('[data-cart-remove]');if(!button)return;
  event.preventDefault();if(button.disabled)return;button.disabled=true;
  try{
   const response=await fetch(button.dataset.url,{method:'DELETE',headers:{'X-CSRF-TOKEN':csrf,'X-Requested-With':'XMLHttpRequest','Accept':'application/json'},credentials:'same-origin'});
   const data=await response.json();if(!response.ok)throw new Error(data.message||'تعذر حذف المنتج من السلة.');
   document.querySelector('[data-cart-row="'+button.dataset.variantId+'"]')?.remove();updateCounters(data.count);updateSummary(data);
   if(document.querySelectorAll('[data-cart-row]').length===0){const page=document.getElementById('cartPageContent');if(page)page.innerHTML='<h1 class="h3 fw-bold mb-4">سلة التسوق</h1><div class="bg-white border rounded-4 text-center p-5"><div class="fs-1 mb-3">🛍️</div><h2 class="h5">سلتك لسه فاضية</h2><p class="text-secondary">ابدأ بإضافة المنتجات اللي محتاجها.</p><a class="btn btn-store" href="'+'{{ route('store.home') }}'+'">تصفح المنتجات</a></div>';}
   notice(data.message||'تم حذف المنتج من السلة.');
  }catch(error){notice(error.message,true);button.disabled=false;}
 });
 document.addEventListener('submit',async function(event){
  const form=event.target.closest('form[data-ajax-cart]');if(!form)return;event.preventDefault();
  const button=form.querySelector('button[type="submit"],button:not([type])');if(button)button.disabled=true;
  try{
   const response=await fetch(form.action,{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'},body:new FormData(form),credentials:'same-origin'});
   const data=await response.json();if(!response.ok)throw new Error(data.message||Object.values(data.errors||{}).flat()[0]||'تعذر تنفيذ العملية.');
   updateCounters(data.count);if(data.subtotal!==undefined)updateSummary(data);notice(data.message||'تمت العملية بنجاح.');
  }catch(error){notice(error.message,true);}finally{if(button)button.disabled=false;}
 });
})();
</script>
</body></html>
