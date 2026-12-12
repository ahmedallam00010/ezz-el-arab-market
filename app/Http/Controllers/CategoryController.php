<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15);

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'discount_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'اسم التصنيف مطلوب.',
            'name.unique' => 'هذا التصنيف موجود بالفعل.',
            'sort_order.integer' => 'ترتيب التصنيف يجب أن يكون رقمًا صحيحًا.',
            'sort_order.min' => 'ترتيب التصنيف لا يمكن أن يكون سالبًا.',
        ]);

        $imagePath = $request->file('image')?->store('categories', 'public');

        Category::create([
            'image' => $imagePath,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'discount_percentage' => $validated['discount_percentage'] ?? 0,
            'is_active' => true,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'تم إضافة التصنيف بنجاح.');
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:categories,name,' . $category->id,
            ],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'discount_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'اسم التصنيف مطلوب.',
            'name.unique' => 'هذا التصنيف موجود بالفعل.',
            'sort_order.integer' => 'ترتيب التصنيف يجب أن يكون رقمًا صحيحًا.',
            'sort_order.min' => 'ترتيب التصنيف لا يمكن أن يكون سالبًا.',
        ]);

        $data = [
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'discount_percentage' => $validated['discount_percentage'] ?? 0,
        ];

        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()->route('categories.index')
            ->with('success', 'تم تحديث التصنيف بنجاح.');
    }

    public function toggleStatus(Category $category)
    {
        $category->update([
            'is_active' => ! $category->is_active,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'تم تغيير حالة التصنيف بنجاح.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'لا يمكن حذف تصنيف مرتبط بمنتجات.');
        }

        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'تم حذف التصنيف بنجاح.');
    }
}
