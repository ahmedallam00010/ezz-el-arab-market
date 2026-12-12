<?php

namespace App\Http\Controllers;

use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AppearanceController extends Controller
{
    public function edit()
    {
        $settings = StoreSetting::firstOrCreate([], ['store_name' => 'عز العرب ماركت']);
        $users = auth()->user()->isSuperAdmin() ? User::whereKeyNot(auth()->id())->orderBy('name')->get() : collect();
        return view('appearance.edit', compact('settings', 'users'));
    }

    public function update(Request $request)
    {
        $settings = StoreSetting::firstOrCreate(['id' => 1], ['store_name' => 'عز العرب ماركت']);
        $data = $request->validate([
            'storefront_theme' => ['required', 'in:green,red'],
            'storefront_hero_title' => ['nullable', 'string', 'max:120'],
            'storefront_hero_subtitle' => ['nullable', 'string', 'max:180'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:3072'],
            'hero_green' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:6144'],
            'hero_red' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:6144'],
        ]);
        $settings->storefront_theme = $data['storefront_theme'];
        $settings->storefront_hero_title = $data['storefront_hero_title'] ?? $settings->storefront_hero_title;
        $settings->storefront_hero_subtitle = $data['storefront_hero_subtitle'] ?? $settings->storefront_hero_subtitle;
        foreach (['logo' => 'logo', 'hero_green' => 'storefront_hero_green', 'hero_red' => 'storefront_hero_red'] as $input => $column) {
            if ($request->hasFile($input)) {
                if ($settings->{$column}) Storage::disk('public')->delete($settings->{$column});
                $settings->{$column} = $request->file($input)->store('storefront', 'public');
            }
        }
        $settings->save();
        return back()->with('success', 'تم حفظ مظهر المتجر والصور بنجاح.');
    }

    public function toggleUser(Request $request, User $user)
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        abort_if($user->isSuperAdmin(), 422, 'لا يمكن تغيير صلاحية المدير الأساسي.');
        $user->can_manage_appearance = !$user->can_manage_appearance;
        $user->save();
        return back()->with('success', $user->can_manage_appearance ? 'تم منح صلاحية إدارة المظهر.' : 'تم سحب صلاحية إدارة المظهر.');
    }
}
