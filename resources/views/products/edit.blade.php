@extends('layouts.admin')

@section('title', 'تعديل المنتج')

@push('styles')
<style>
        * {
            box-sizing: border-box;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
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
            background: #0d6efd;
            color: white;
        }

        .back {
            background: #e9ecef;
            color: #333;
        }

        .variant-card {
            background: #f8f9fa;
            padding: 20px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .variant-card h3 {
            margin-top: 0;
            margin-bottom: 20px;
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

        .variant-image-editor{background:#f3f8f4;border:1px dashed #9ab9a4;border-radius:12px;padding:14px}
        #addEditVariant{background:#1769aa!important;border-color:#1769aa!important;color:#fff!important}
        .stock-note {
            background: #fff3cd;
            padding: 12px;
            border-radius: 7px;
            color: #856404;
            margin-bottom: 18px;
        }
    </style>
@endpush

@section('content')
<div class="container-fluid py-3">
<div class="container">

    <h2>تعديل المنتج: {{ $product->name }}</h2>

    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">اسم المنتج</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name', $product->name) }}" required>
        </div>

        <div class="form-group">
            <label for="category_id">التصنيف</label>
            <select id="category_id" name="category_id" required>
                <option value="">اختر التصنيف</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group"><label>صورة المنتج الحالية</label>@if($product->image)<img src="{{ asset('media/'.$product->image) }}" style="max-width:150px;display:block;margin-bottom:10px"><label><input type="checkbox" name="remove_image" value="1" style="width:auto"> حذف الصورة الحالية</label>@else <div class="note">لا توجد صورة حالية</div>@endif<label for="image">رفع صورة جديدة</label><input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"></div>
        <div class="form-group"><label for="discount_percentage">خصم المنتج (%)</label><input type="number" id="discount_percentage" name="discount_percentage" min="0" max="100" step="0.01" value="{{ old('discount_percentage',$product->discount_percentage) }}"></div>
        <div class="form-group"><label for="sales_mode">طريقة البيع للعميل</label><select id="sales_mode" name="sales_mode" required><option value="piece" {{ $product->sales_mode === 'piece' ? 'selected' : '' }}>بيع بالقطعة</option><option value="shape" {{ $product->sales_mode === 'shape' ? 'selected' : '' }}>بيع بالأشكال والأنواع</option><option value="weight" {{ $product->sales_mode === 'weight' ? 'selected' : '' }}>بيع بالوزن (بالوزن أو بالمبلغ)</option></select></div>
        <div class="form-group">
            <label for="description">وصف المنتج</label>
            <textarea id="description" name="description">{{ old('description', $product->description) }}</textarea>
        </div>

        <div id="editVariants">
        @foreach ($product->variants as $variant)

            <div class="variant-card" data-variant-card data-variant-id="{{ $variant->id }}">

                <h3>بيانات العبوة: {{ $variant->name }}</h3>

                <input type="hidden" name="variants[{{ $variant->id }}][id]"
                       value="{{ $variant->id }}">

                <div class="form-group">
                    <label>صورة الشكل / النوع</label>
                    <div class="variant-image-editor">
                        <img data-variant-preview src="{{ $variant->image ? asset('media/'.$variant->image) : '' }}" alt="معاينة صورة {{ $variant->name }}" style="{{ $variant->image ? '' : 'display:none;' }}width:120px;height:120px;object-fit:contain;background:#fff;border:1px solid #dce5df;border-radius:12px;padding:5px;margin-bottom:10px">
                        @if(!$variant->image)<div class="note mb-2">لم يتم رفع صورة لهذا الشكل بعد.</div>@endif
                        <input class="form-control form-control-lg" type="file" name="variants[{{ $variant->id }}][image]" accept="image/jpeg,image/png,image/webp" data-variant-image>
                        <div class="note">اختر صورة خاصة بهذا الشكل. ترك الحقل فارغًا يحتفظ بالصورة الحالية.</div>
                    </div>
                </div>
                <div class="form-group">
                    <label>اسم العبوة</label>
                    <input type="text"
                           name="variants[{{ $variant->id }}][name]"
                           value="{{ old('variants.'.$variant->id.'.name', $variant->name) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>الباركود</label>
                    <input type="text"
                           name="variants[{{ $variant->id }}][barcode]"
                           value="{{ old('variants.'.$variant->id.'.barcode', $variant->barcode) }}">
                </div>

                <div class="form-group">
                    <label>SKU</label>
                    <input type="text"
                           name="variants[{{ $variant->id }}][sku]"
                           value="{{ old('variants.'.$variant->id.'.sku', $variant->sku) }}">
                </div>

                <div class="form-group">
                    <label>وحدة البيع</label>
                    <select name="variants[{{ $variant->id }}][unit]" required>
                        @php
                            $units = [
                                'piece' => 'قطعة',
                                'kg' => 'كيلو',
                                'gram' => 'جرام',
                                'liter' => 'لتر',
                                'pack' => 'عبوة',
                                'box' => 'كرتونة',
                            ];
                        @endphp

                        @foreach ($units as $key => $label)
                            <option value="{{ $key }}"
                                {{ old('variants.'.$variant->id.'.unit', $variant->unit) == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>سعر الشراء</label>
                    <input type="number" step="0.01" min="0"
                           name="variants[{{ $variant->id }}][purchase_price]"
                           value="{{ old('variants.'.$variant->id.'.purchase_price', $variant->purchase_price) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>سعر البيع</label>
                    <input type="number" step="0.01" min="0"
                           name="variants[{{ $variant->id }}][selling_price]"
                           value="{{ old('variants.'.$variant->id.'.selling_price', $variant->selling_price) }}"
                           required>
                </div>

                <div class="stock-note">
                    تعديل المخزون سيكون من خلال حركة مخزون منفصلة للحفاظ على سجل الحركات.
                    المخزون الحالي: {{ number_format($variant->stock_quantity, 3) }}
                </div>

                <div class="form-group">
                    <label>حد التنبيه عند نقص المخزون</label>
                    <input type="number" step="0.001" min="0"
                           name="variants[{{ $variant->id }}][minimum_stock]"
                           value="{{ old('variants.'.$variant->id.'.minimum_stock', $variant->minimum_stock) }}"
                           required>
                </div>
                @if($product->sales_mode === 'shape')
                <div class="d-flex justify-content-end mt-3">
                    <button type="button" class="btn btn-outline-danger" data-delete-existing-variant>
                        <i class="bi bi-trash"></i> حذف هذا الشكل من المنتج
                    </button>
                </div>
                @endif

            </div>

        @endforeach
        </div>
        <div id="deletedVariantsInputs"></div>
        <button type="button" class="btn btn-outline-primary btn-lg mb-3" id="addEditVariant">+ إضافة شكل / نوع آخر</button>
        <script>
        (function(){
            const box=document.getElementById('editVariants');
            const mode=document.getElementById('sales_mode');
            const add=document.getElementById('addEditVariant');
            const deleted=document.getElementById('deletedVariantsInputs');
            let n=0;
            function sync(){
                add.style.display=mode.value==='shape'?'inline-block':'none';
                box.querySelectorAll('[data-variant-card]').forEach(card=>{
                    const unit=card.querySelector('select[name$="[unit]"]');if(!unit)return;
                    const original=unit.dataset.original||unit.value;
                    if(mode.value==='weight'){unit.innerHTML='<option value="kg">كيلو</option><option value="gram">جرام</option>';unit.value=['kg','gram'].includes(original)?original:'kg';}
                    else if(mode.value==='piece'){unit.innerHTML='<option value="piece">قطعة</option>';unit.value='piece';}
                    else{unit.innerHTML='<option value="piece">قطعة</option><option value="kg">كيلو</option><option value="gram">جرام</option><option value="liter">لتر</option><option value="pack">عبوة</option><option value="box">كرتونة</option>';unit.value=original||'piece';}
                });
            }
            box.querySelectorAll('select[name$="[unit]"]').forEach(el=>el.dataset.original=el.value);
            add.addEventListener('click',()=>{
                const i='new_'+(n++),card=document.createElement('div');card.className='variant-card';card.dataset.variantCard='';
                card.innerHTML=`<h3>نوع جديد</h3><div class="form-group"><label>صورة الشكل / النوع</label><div><img data-variant-preview alt="معاينة الصورة" style="display:none;width:120px;height:120px;object-fit:contain;background:#fff;border:1px solid #dce5df;border-radius:12px;padding:5px;margin-bottom:10px"></div><input class="form-control form-control-lg" type="file" accept="image/jpeg,image/png,image/webp" name="variants[${i}][image]" data-variant-image><div class="note">ارفع صورة مستقلة لهذا الشكل.</div></div><div class="form-group"><label>اسم الشكل / الوحدة</label><input required name="variants[${i}][name]"></div><div class="form-group"><label>الباركود</label><input name="variants[${i}][barcode]"></div><div class="form-group"><label>SKU</label><input name="variants[${i}][sku]"></div><div class="form-group"><label>وحدة البيع</label><select name="variants[${i}][unit]"><option value="piece">قطعة</option><option value="kg">كيلو</option><option value="gram">جرام</option><option value="liter">لتر</option><option value="pack">عبوة</option><option value="box">كرتونة</option></select></div><div class="form-group"><label>سعر الشراء</label><input required type="number" min="0" step="0.01" name="variants[${i}][purchase_price]"></div><div class="form-group"><label>سعر البيع</label><input required type="number" min="0.01" step="0.01" name="variants[${i}][selling_price]"></div><div class="form-group"><label>الرصيد الافتتاحي</label><input type="number" min="0" step="0.001" value="0" name="variants[${i}][stock_quantity]"></div><div class="form-group"><label>حد التنبيه</label><input required type="number" min="0" step="0.001" value="0" name="variants[${i}][minimum_stock]"></div><button type="button" class="btn btn-outline-danger" data-remove-new-variant>حذف النوع</button>`;
                box.appendChild(card);sync();
            });
            box.addEventListener('click',e=>{
                const del=e.target.closest('[data-delete-existing-variant]');
                if(del){const card=del.closest('[data-variant-card]');const id=card?.dataset.variantId;if(id){const input=document.createElement('input');input.type='hidden';input.name='deleted_variants[]';input.value=id;deleted.appendChild(input);card.remove();}return;}
                const remove=e.target.closest('[data-remove-new-variant]');if(remove)remove.closest('[data-variant-card]')?.remove();
            });
            box.addEventListener('change',e=>{
                const input=e.target.closest('[data-variant-image]');if(!input||!input.files?.[0])return;
                const preview=input.closest('.form-group').querySelector('[data-variant-preview]');if(!preview)return;
                const reader=new FileReader();reader.onload=()=>{preview.src=reader.result;preview.style.display='block';};reader.readAsDataURL(input.files[0]);
            });
            mode.addEventListener('change',sync);sync();
        })();
        </script>

        <div class="actions">
            <button type="submit">حفظ التعديلات</button>

            <a href="{{ route('products.show', $product) }}" class="back">
                إلغاء
            </a>
        </div>

    </form>

</div>
</div>
@endsection
