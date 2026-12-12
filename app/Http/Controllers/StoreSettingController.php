<?php

namespace App\Http\Controllers;

use App\Models\StoreSetting;
use Illuminate\Http\Request;

class StoreSettingController extends Controller
{
    public function edit()
    {
        $settings = StoreSetting::firstOrCreate([], ['store_name' => 'عز العرب ماركت']);
        return view('settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $isClosed = $request->boolean('storefront_is_closed');
        $reopenRules = $isClosed
            ? ['required', 'date', 'after:now']
            : ['nullable', 'date'];

        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:1000'],
            'invoice_header' => ['nullable', 'string', 'max:255'],
            'invoice_footer' => ['nullable', 'string', 'max:255'],
            'currency' => ['required', 'string', 'max:10'],
            'default_tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'show_logo_on_invoice' => ['nullable', 'boolean'],
            'allow_negative_stock' => ['nullable', 'boolean'],
            'storefront_is_closed' => ['nullable', 'boolean'],
            'storefront_reopens_at' => $reopenRules,
            'storefront_closure_message' => ['nullable', 'string', 'max:1000'],
            'storefront_opens_at' => ['nullable', 'date_format:H:i', 'required_with:storefront_closes_at'],
            'storefront_closes_at' => ['nullable', 'date_format:H:i', 'required_with:storefront_opens_at'],
        ], [
            'storefront_reopens_at.required' => 'حدد موعد إعادة فتح الموقع عند تفعيل الإغلاق المؤقت.',
            'storefront_reopens_at.after' => 'موعد إعادة الفتح يجب أن يكون في المستقبل.',
            'storefront_closes_at.required_with' => 'أدخل موعد الإغلاق مع موعد الفتح أو اترك الاثنين فارغين.',
            'storefront_opens_at.required_with' => 'أدخل موعد الفتح مع موعد الإغلاق أو اترك الاثنين فارغين.',
        ]);

        $validated['show_logo_on_invoice'] = $request->boolean('show_logo_on_invoice');
        $validated['allow_negative_stock'] = $request->boolean('allow_negative_stock');
        $validated['storefront_is_closed'] = $isClosed;
        if (empty($validated['storefront_opens_at']) || empty($validated['storefront_closes_at'])) {
            $validated['storefront_opens_at'] = null;
            $validated['storefront_closes_at'] = null;
        }
        if (!$isClosed) {
            $validated['storefront_reopens_at'] = null;
        }

        StoreSetting::updateOrCreate(['id' => 1], $validated);
        return back()->with('success', 'تم حفظ إعدادات المتجر.');
    }
}
