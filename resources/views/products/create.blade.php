@extends('layouts.admin')

@section('title', 'إضافة منتج جديد')

@push('styles')
<style>
        * {
            box-sizing: border-box;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.06);
        }

        h2 {
            margin-top: 0;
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

        input, textarea, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 15px;
            font-family: inherit;
        }

        textarea {
            resize: vertical;
            min-height: 85px;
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

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 5px;
        }

        .note {
            color: #777;
            font-size: 13px;
            margin-top: 6px;
        }
    </style>
@endpush

@section('content')
<div class="container-fluid py-3">
<div class="container">

    <h2>إضافة منتج جديد</h2>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="name">اسم المنتج</label>
            <input type="text" id="name" name="name"
                   placeholder="مثال: زيت عباد الشمس">
        </div>

        <div class="form-group">
            <label for="category_id">التصنيف</label>
            <select id="category_id" name="category_id">
                <option value="">اختر التصنيف</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="image">صورة المنتج</label><input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
        </div>
        <div class="form-group"><label for="discount_percentage">خصم المنتج (%)</label><input type="number" id="discount_percentage" name="discount_percentage" min="0" max="100" step="0.01" value="0"></div>
        <div class="form-group">
            <label for="description">وصف المنتج</label>
            <textarea id="description" name="description"
                      placeholder="وصف اختياري للمنتج"></textarea>
        </div>


<hr style="margin:25px 0;border:0;border-top:1px solid #ddd;">
<div class="form-group">
    <label for="sales_mode">طريقة البيع للعميل</label>
    <select id="sales_mode" name="sales_mode" required>
        <option value="piece">بيع بالقطعة</option>
        <option value="shape">بيع بالأشكال والأنواع</option>
        <option value="weight">بيع بالوزن (بالوزن أو بالمبلغ)</option>
    </select>
    <div class="note">الأشكال: تضيف أكثر من نوع تحت المنتج. الوزن: السعر يكون لكل كيلو أو جرام حسب الوحدة المختارة.</div>
</div>
<h3 id="variantsHeading">بيانات القطعة</h3>
<div id="variantsContainer">
    <div class="variant-card border rounded-3 p-3 mb-3" data-variant-card>
        <h4 class="h6">بيانات وحدة البيع</h4>
        <div class="form-group"><label>اسم الشكل / الوحدة</label><input name="variants[0][name]" required value="قطعة" placeholder="مثال: أحمر - أزرق / كيلو"></div>
        <div class="form-group">
            <label>الباركود / QR</label>
            <input name="variants[0][barcode]" type="text" inputmode="text" autocomplete="off" data-barcode-input placeholder="اكتب الباركود يدويًا أو وجّه مسدس الليزر إلى الخانة">
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-top:8px">
                <button type="button" class="btn btn-outline-primary" data-barcode-camera style="padding:8px 12px">📷 مسح بكاميرا الموبايل</button>
                <small class="note" style="margin:0">يمكنك الكتابة يدويًا أو المسح بمسدس الليزر أو بالكاميرا.</small>
            </div>
        </div>
        <div class="form-group"><label>كود المنتج الداخلي (SKU)</label><input name="variants[0][sku]"></div>
        <div class="form-group"><label>وحدة البيع</label><select name="variants[0][unit]" data-unit><option value="piece">قطعة</option><option value="kg">كيلو</option><option value="gram">جرام</option><option value="liter">لتر</option><option value="pack">عبوة</option><option value="box">كرتونة</option></select></div>
        <div class="form-group"><label>سعر الشراء للوحدة</label><input type="number" name="variants[0][purchase_price]" min="0" step="0.01" required placeholder="0.00"></div>
        <div class="form-group"><label>سعر البيع للوحدة</label><input type="number" name="variants[0][selling_price]" min="0.01" step="0.01" required placeholder="0.00"></div>
        <div class="form-group"><label>الكمية الحالية في المخزون</label><input type="number" name="variants[0][stock_quantity]" min="0" step="0.001" value="0" required></div>
        <div class="form-group"><label>حد التنبيه عند نقص المخزون</label><input type="number" name="variants[0][minimum_stock]" min="0" step="0.001" value="0" required></div>
    </div>
</div>
<div id="productBarcodeCameraModal" hidden style="position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,.84);padding:18px;overflow:auto">
    <div style="max-width:540px;margin:5vh auto;background:#fff;color:#243042;border-radius:12px;padding:16px;text-align:center">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:12px">
            <strong>وجّه كاميرا الموبايل إلى QR أو الباركود</strong>
            <button type="button" id="productBarcodeCameraClose" style="background:#dc3545;color:#fff;padding:8px 12px;border:0;border-radius:7px">إغلاق</button>
        </div>
        <div id="productBarcodeCameraReader" style="width:100%"></div>
        <small id="productBarcodeCameraStatus" style="display:block;margin-top:10px;color:#475569">اسمح للمتصفح باستخدام الكاميرا عند ظهور رسالة الإذن.</small>
    </div>
</div>
<button type="button" class="btn btn-outline-primary mb-3" id="addVariant" style="display:none">+ إضافة شكل / نوع آخر</button>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
(function(){
 const mode=document.getElementById('sales_mode'), box=document.getElementById('variantsContainer'), add=document.getElementById('addVariant'), heading=document.getElementById('variantsHeading');
 let count=1;
 function sync(){const m=mode.value; add.style.display=m==='shape'?'inline-block':'none'; heading.textContent=m==='shape'?'أشكال وأنواع المنتج':(m==='weight'?'بيانات المنتج المباع بالوزن':'بيانات القطعة');
   box.querySelectorAll('[data-variant-card]').forEach((card,i)=>{const unit=card.querySelector('[data-unit]'); if(m==='weight'){unit.innerHTML='<option value="kg">كيلو</option><option value="gram">جرام</option>';unit.value='kg';} else if(m==='piece'){unit.innerHTML='<option value="piece">قطعة</option>';unit.value='piece';} else {unit.innerHTML='<option value="piece">قطعة</option><option value="kg">كيلو</option><option value="gram">جرام</option><option value="liter">لتر</option><option value="pack">عبوة</option><option value="box">كرتونة</option>';unit.value='piece';}
    const remove=card.querySelector('[data-remove-variant]'); if(remove) remove.style.display=m==='shape'?'inline-block':'none';
   });
 }
 add.addEventListener('click',()=>{const i=count++, first=box.querySelector('[data-variant-card]'), clone=first.cloneNode(true); clone.querySelector('h4').textContent='شكل / نوع جديد'; clone.querySelectorAll('input,select').forEach(el=>{el.name=el.name.replace(/variants\[0\]/,'variants['+i+']'); if(el.name.endsWith('[name]'))el.value='';else if(el.name.endsWith('[stock_quantity]')||el.name.endsWith('[minimum_stock]'))el.value='0';else el.value='';}); const btn=document.createElement('button');btn.type='button';btn.className='btn btn-outline-danger';btn.textContent='حذف هذا الشكل';btn.dataset.removeVariant='1';btn.onclick=()=>clone.remove();clone.appendChild(btn);box.appendChild(clone);sync();});
 // مسدس الليزر يكتب مباشرة داخل خانة الباركود، ونمنع Enter من إرسال النموذج.
 box.addEventListener('keydown',function(event){
   if(event.target.matches('[data-barcode-input]') && event.key==='Enter') event.preventDefault();
 });

 const cameraModal=document.getElementById('productBarcodeCameraModal');
 const cameraClose=document.getElementById('productBarcodeCameraClose');
 const cameraStatus=document.getElementById('productBarcodeCameraStatus');
 let activeBarcodeInput=null, cameraScanner=null, cameraStarting=false, cameraHandled=false;
 async function stopBarcodeCamera(){
   if(cameraScanner && cameraScanner.isScanning){try{await cameraScanner.stop();}catch(error){}}
   if(cameraScanner){try{await cameraScanner.clear();}catch(error){}}
   cameraScanner=null;cameraStarting=false;cameraModal.hidden=true;
 }
 box.addEventListener('click',async function(event){
   const button=event.target.closest('[data-barcode-camera]');
   if(!button)return;
   if(cameraStarting)return;
   activeBarcodeInput=button.closest('[data-variant-card]').querySelector('[data-barcode-input]');
   cameraModal.hidden=false;
   if(!window.Html5Qrcode){cameraStatus.textContent='تعذر تحميل أداة الكاميرا. تأكد من اتصال الإنترنت ثم أعد المحاولة.';return;}
   if(!window.isSecureContext && location.hostname!=='localhost' && location.hostname!=='127.0.0.1'){
     cameraStatus.textContent='لاستخدام الكاميرا من الموبايل، افتح الموقع من خلال اتصال HTTPS آمن.';return;
   }
   cameraStarting=true;cameraHandled=false;cameraStatus.textContent='جاري تشغيل الكاميرا...';
   cameraScanner=new Html5Qrcode('productBarcodeCameraReader',{formatsToSupport:[
     Html5QrcodeSupportedFormats.QR_CODE,Html5QrcodeSupportedFormats.EAN_13,
     Html5QrcodeSupportedFormats.EAN_8,Html5QrcodeSupportedFormats.UPC_A,
     Html5QrcodeSupportedFormats.UPC_E,Html5QrcodeSupportedFormats.CODE_128,
     Html5QrcodeSupportedFormats.CODE_39,Html5QrcodeSupportedFormats.ITF,
     Html5QrcodeSupportedFormats.DATA_MATRIX
   ],verbose:false});
   try{
     await cameraScanner.start({facingMode:'environment'},{fps:10,qrbox:{width:260,height:180},aspectRatio:1.4},async function(decodedText){
       if(cameraHandled)return;
       const code=String(decodedText||'').trim();if(!code)return;
       cameraHandled=true;
       await stopBarcodeCamera();
       if(activeBarcodeInput){activeBarcodeInput.value=code;activeBarcodeInput.dispatchEvent(new Event('input',{bubbles:true}));activeBarcodeInput.focus();}
     },function(){});
     cameraStarting=false;cameraStatus.textContent='الكاميرا تعمل. قرّب QR أو الباركود داخل الإطار.';
   }catch(error){
     cameraStatus.textContent='لم نتمكن من تشغيل الكاميرا. تأكد من السماح باستخدامها وأنها غير مستخدمة في تطبيق آخر.';
     cameraStarting=false;if(cameraScanner){try{await cameraScanner.clear();}catch(cleanupError){}cameraScanner=null;}
   }
 });
 cameraClose.addEventListener('click',stopBarcodeCamera);
 cameraModal.addEventListener('click',function(event){if(event.target===cameraModal)stopBarcodeCamera();});
 mode.addEventListener('change',sync);sync();
})();
</script>

        <div class="actions">
            <button type="submit">حفظ المنتج</button>
            <a href="{{ route('products.index') }}" class="back">رجوع</a>
        </div>
    </form>

</div>
</div>
@endsection
