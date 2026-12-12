<!doctype html><html lang="ar" dir="rtl"><meta charset="utf-8"><title>إعدادات المتجر</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet"><link href="{{ asset('css/admin-polish.css') }}" rel="stylesheet">
<body style="font-family:Tahoma;background:#f4f6f8;padding:24px">
@include('partials.admin-navbar')
<main style="max-width:800px;margin:auto;background:white;padding:24px"><h2>إعدادات المتجر والفواتير</h2><a href="{{ route('dashboard') }}">الرئيسية</a>@if(session('success'))<p style="color:green">{{ session('success') }}</p>@endif
@if($errors->any())<div style="background:#fff0f0;color:#a22;padding:12px;border-radius:8px;margin:12px 0">يرجى مراجعة البيانات المدخلة.</div>@endif<form method="POST" action="{{ route('settings.update') }}">@csrf @method('PUT')<p>اسم المتجر<input name="store_name" value="{{ old('store_name',$settings->store_name) }}" required style="width:100%"></p><p>الهاتف<input name="phone" value="{{ $settings->phone }}" style="width:100%"></p><p>العنوان<input name="address" value="{{ $settings->address }}" style="width:100%"></p><p>عنوان الفاتورة<input name="invoice_header" value="{{ $settings->invoice_header }}" style="width:100%"></p><p>تذييل الفاتورة<input name="invoice_footer" value="{{ $settings->invoice_footer }}" style="width:100%"></p><p>العملة<input name="currency" value="{{ $settings->currency }}"></p><p>الضريبة الافتراضية %<input type="number" min="0" max="100" step=".01" name="default_tax_rate" value="{{ $settings->default_tax_rate }}"></p><p><label><input type="checkbox" name="show_logo_on_invoice" value="1" @checked($settings->show_logo_on_invoice)> إظهار الشعار على الفاتورة</label></p><p><label><input type="checkbox" name="allow_negative_stock" value="1" @checked($settings->allow_negative_stock)> السماح بالمخزون السالب</label></p>
<hr style="margin:28px 0">
<section style="background:#f7faf8;border:1px solid #dce9e1;border-radius:12px;padding:18px;margin:18px 0">
    <h3 style="color:#198754;margin-top:0">مواعيد العمل اليومية</h3>
    <p style="color:#58665e">حدد موعد الفتح والإغلاق اليومي بنفسك. اترك الخانتين فارغتين إذا كنت لا تريد تفعيل الإغلاق التلقائي. لن يتم وضع أي مواعيد افتراضية.</p>
    <p>موعد فتح الموقع يوميًا
        <input type="time" name="storefront_opens_at" value="{{ old('storefront_opens_at', $settings->storefront_opens_at) }}" style="width:100%;padding:10px;border:1px solid #ccc;border-radius:6px">
        @error('storefront_opens_at')<small style="color:#b02a37">{{ $message }}</small>@enderror
    </p>
    <p>موعد إغلاق الموقع يوميًا
        <input type="time" name="storefront_closes_at" value="{{ old('storefront_closes_at', $settings->storefront_closes_at) }}" style="width:100%;padding:10px;border:1px solid #ccc;border-radius:6px">
        @error('storefront_closes_at')<small style="color:#b02a37">{{ $message }}</small>@enderror
    </p>
</section>
<section style="background:#f7faf8;border:1px solid #dce9e1;border-radius:12px;padding:18px;margin:18px 0">
    <h3 style="color:#198754;margin-top:0">وضع الإجازة / إغلاق استثنائي</h3>
    <p style="color:#58665e">عند تفعيل وضع الإجازة، سيتم إغلاق الموقع بالكامل أمام العملاء حتى موعد العودة الذي تحدده. ستظهر لهم صفحة توضح موعد إعادة الفتح، وسيُفتح الموقع تلقائياً في الموعد المحدد.</p>
    <p><label><input type="checkbox" name="storefront_is_closed" value="1" @checked(old('storefront_is_closed', $settings->storefront_is_closed))> تفعيل إغلاق المتجر</label></p>
    <p>موعد إعادة فتح الموقع
        <input type="datetime-local" name="storefront_reopens_at"
            value="{{ old('storefront_reopens_at', $settings->storefront_reopens_at?->format('Y-m-d\\TH:i')) }}"
            style="width:100%;padding:10px;border:1px solid #ccc;border-radius:6px">
        @error('storefront_reopens_at')<small style="color:#b02a37">{{ $message }}</small>@enderror
    </p>
    <p>رسالة تظهر للزوار أثناء الإغلاق
        <textarea name="storefront_closure_message" rows="3" maxlength="1000" style="width:100%;padding:10px;border:1px solid #ccc;border-radius:6px">{{ old('storefront_closure_message', $settings->storefront_closure_message) }}</textarea>
    </p>
    @error('storefront_is_closed')<small style="color:#b02a37">{{ $message }}</small>@enderror
</section><button>حفظ الإعدادات</button></form></main><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
