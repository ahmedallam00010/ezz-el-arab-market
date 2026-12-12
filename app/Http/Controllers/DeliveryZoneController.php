<?php

namespace App\Http\Controllers;

use App\Models\DeliveryZone;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DeliveryZoneController extends Controller
{
    public function index()
    {
        $groups = DeliveryZone::whereNull('parent_id')->with('children')->orderBy('name')->get();
        return view('delivery-zones.index', compact('groups'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['group', 'zone'])],
            'name' => ['required', 'string', 'max:255', 'unique:delivery_zones,name'],
            'parent_id' => ['nullable', 'required_if:type,zone', 'exists:delivery_zones,id'],
            'delivery_fee' => ['nullable', 'required_if:type,zone', 'numeric', 'min:0'],
        ]);
        if ($data['type'] === 'group') {
            DeliveryZone::create(['name' => $data['name'], 'delivery_fee' => 0, 'is_active' => true]);
        } else {
            $parent = DeliveryZone::whereNull('parent_id')->findOrFail($data['parent_id']);
            DeliveryZone::create([
                'name' => $data['name'], 'parent_id' => $parent->id,
                'delivery_fee' => $data['delivery_fee'], 'is_active' => true,
            ]);
        }
        return back()->with('success', 'تمت الإضافة بنجاح.');
    }

    public function update(Request $request, DeliveryZone $deliveryZone)
    {
        abort_if($deliveryZone->parent_id === null, 422, 'عدّل اسم القسم الرئيسي من بياناته.');
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('delivery_zones', 'name')->ignore($deliveryZone->id)],
            'delivery_fee' => ['required', 'numeric', 'min:0'],
            'parent_id' => ['required', 'exists:delivery_zones,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        if ((int)$data['parent_id'] === (int)$deliveryZone->id || DeliveryZone::whereKey($data['parent_id'])->whereNotNull('parent_id')->exists()) {
            return back()->with('error', 'اختر قسماً رئيسياً صحيحاً.');
        }
        $data['is_active'] = $request->boolean('is_active');
        $deliveryZone->update($data);
        return back()->with('success', 'تم تحديث المنطقة.');
    }

    public function destroy(DeliveryZone $deliveryZone)
    {
        if ($deliveryZone->children()->exists()) {
            return back()->with('error', 'لا يمكن حذف القسم قبل نقل أو حذف المناطق التابعة له.');
        }
        $deliveryZone->delete();
        return back()->with('success', 'تم الحذف.');
    }
}
