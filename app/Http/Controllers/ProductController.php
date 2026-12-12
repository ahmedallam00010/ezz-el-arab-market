<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $products = Product::with([
            'category',
            'variants',
        ])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhereHas('variants', function ($variantQuery) use ($search) {
                            $variantQuery->where('barcode', 'like', "%{$search}%")
                                ->orWhere('sku', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('products.index', compact(
            'products',
            'categories',
            'search'
        ));
    }


    public function lowStock()
    {
        $variants = \App\Models\ProductVariant::with('product')->where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'minimum_stock')->orderBy('stock_quantity')->paginate(30);
        return view('products.low-stock', compact('variants'));
    }

    public function create()
{
    $categories = Category::where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    return view('products.create', compact('categories'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'category_id' => ['required', 'exists:categories,id'],
        'description' => ['nullable', 'string'],
        'sales_mode' => ['required', 'in:shape,weight,piece'],
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        'discount_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
        'variants' => ['required', 'array', 'min:1'],
        'variants.*.name' => ['required', 'string', 'max:255'],
        'variants.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        'variants.*.barcode' => ['nullable', 'string', 'max:255', 'unique:product_variants,barcode'],
        'variants.*.sku' => ['nullable', 'string', 'max:255', 'unique:product_variants,sku'],
        'variants.*.unit' => ['required', 'in:piece,kg,gram,liter,pack,box'],
        'variants.*.purchase_price' => ['required', 'numeric', 'min:0'],
        'variants.*.selling_price' => ['required', 'numeric', 'gt:0'],
        'variants.*.stock_quantity' => ['required', 'numeric', 'min:0'],
        'variants.*.minimum_stock' => ['required', 'numeric', 'min:0'],
    ], [
        'variants.required' => 'أضف وحدة أو نوعًا واحدًا على الأقل للمنتج.',
        'variants.*.selling_price.gt' => 'سعر البيع يجب أن يكون أكبر من صفر.',
    ]);

    if (in_array($validated['sales_mode'], ['piece','weight'], true) && count($validated['variants']) !== 1) {
        throw \Illuminate\Validation\ValidationException::withMessages(['variants' => 'طريقة البيع بالقطعة أو الوزن تحتاج وحدة بيع واحدة فقط.']);
    }
    if ($validated['sales_mode'] === 'piece' && ($validated['variants'][0]['unit'] ?? null) !== 'piece') {
        throw \Illuminate\Validation\ValidationException::withMessages(['variants' => 'اختر وحدة قطعة عند تحديد البيع بالقطعة.']);
    }
    if ($validated['sales_mode'] === 'shape' && count($validated['variants']) < 2) {
        throw \Illuminate\Validation\ValidationException::withMessages(['variants' => 'أضف شكلين أو نوعين على الأقل عند اختيار البيع بالأشكال.']);
    }
    foreach ($validated['variants'] as $variant) {
        if ((float)$variant['selling_price'] <= (float)$variant['purchase_price']) {
            throw \Illuminate\Validation\ValidationException::withMessages(['variants' => 'سعر البيع يجب أن يكون أكبر من سعر الشراء.']);
        }
    }
    if ($validated['sales_mode'] === 'weight') {
        foreach ($validated['variants'] as $variant) {
            if (!in_array($variant['unit'], ['kg', 'gram'], true)) {
                throw \Illuminate\Validation\ValidationException::withMessages(['variants' => 'وحدة المنتج المباع بالوزن يجب أن تكون كيلو أو جرام.']);
            }
        }
    }

    DB::transaction(function () use ($validated, $request) {
        $product = Product::create([
            'name' => $validated['name'], 'category_id' => $validated['category_id'],
            'description' => $validated['description'] ?? null,
            'sales_mode' => $validated['sales_mode'],
            'image' => $request->hasFile('image') ? $request->file('image')->store('products', 'public') : null,
            'discount_percentage' => $validated['discount_percentage'] ?? 0, 'is_active' => true,
        ]);
        foreach ($validated['variants'] as $key => $data) {
            $variantImage = $request->file("variants.{$key}.image")?->store('product-variants', 'public');
            $variant = $product->variants()->create([
                'name' => $data['name'], 'image' => $variantImage, 'barcode' => $data['barcode'] ?: null, 'sku' => $data['sku'] ?: null,
                'unit' => $data['unit'], 'purchase_price' => $data['purchase_price'],
                'selling_price' => $data['selling_price'], 'stock_quantity' => $data['stock_quantity'],
                'minimum_stock' => $data['minimum_stock'], 'is_active' => true,
            ]);
            if ((float)$data['stock_quantity'] > 0) {
                $variant->stockMovements()->create([
                    'product_id' => $product->id, 'user_id' => Auth::id(), 'movement_type' => 'in',
                    'quantity' => $data['stock_quantity'], 'unit_cost' => $data['purchase_price'],
                    'stock_before' => 0, 'stock_after' => $data['stock_quantity'],
                    'reference_type' => 'initial_stock', 'reference_id' => $variant->id,
                    'notes' => 'رصيد افتتاحي عند إضافة المنتج', 'movement_at' => now(),
                ]);
            }
        }
    });
    return redirect()->route('products.index')->with('success', 'تم إضافة المنتج بنجاح.');
}

public function show(Product $product)
{
    $product->load([
        'category',
        'variants',
    ]);

    return view('products.show', compact('product'));
}

public function edit(Product $product)
{
    $product->load(['variants' => fn ($query) => $query->where('is_active', true)]);

    $categories = Category::where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    return view('products.edit', compact(
        'product',
        'categories'
    ));
}

public function update(Request $request, Product $product)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'], 'category_id' => ['required', 'exists:categories,id'],
        'description' => ['nullable', 'string'], 'sales_mode' => ['required', 'in:shape,weight,piece'],
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        'remove_image' => ['nullable', 'boolean'], 'discount_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
        'variants' => ['required', 'array', 'min:1'], 'variants.*.id' => ['nullable', 'integer'],
        'deleted_variants' => ['nullable', 'array'], 'deleted_variants.*' => ['integer'],
        'variants.*.name' => ['required', 'string', 'max:255'],
        'variants.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        'variants.*.barcode' => ['nullable', 'string', 'max:255'], 'variants.*.sku' => ['nullable', 'string', 'max:255'],
        'variants.*.unit' => ['required', 'in:piece,kg,gram,liter,pack,box'],
        'variants.*.purchase_price' => ['required', 'numeric', 'min:0'], 'variants.*.selling_price' => ['required', 'numeric', 'gt:0'],
        'variants.*.stock_quantity' => ['nullable', 'numeric', 'min:0'], 'variants.*.minimum_stock' => ['required', 'numeric', 'min:0'],
    ]);
    if (in_array($validated['sales_mode'], ['piece','weight'], true) && count($validated['variants']) !== 1) {
        throw \Illuminate\Validation\ValidationException::withMessages(['variants' => 'طريقة البيع بالقطعة أو الوزن تحتاج وحدة بيع واحدة فقط.']);
    }
    if ($validated['sales_mode'] === 'piece' && (array_values($validated['variants'])[0]['unit'] ?? null) !== 'piece') {
        throw \Illuminate\Validation\ValidationException::withMessages(['variants' => 'اختر وحدة قطعة عند تحديد البيع بالقطعة.']);
    }
    if ($validated['sales_mode'] === 'shape' && count($validated['variants']) < 2) {
        throw \Illuminate\Validation\ValidationException::withMessages(['variants' => 'يجب أن يتبقى شكلان أو نوعان على الأقل عند اختيار البيع بالأشكال.']);
    }
    foreach ($validated['variants'] as $data) {
        if ((float)$data['selling_price'] <= (float)$data['purchase_price']) {
            throw \Illuminate\Validation\ValidationException::withMessages(['variants' => 'سعر البيع يجب أن يكون أكبر من سعر الشراء لكل شكل.']);
        }
    }
    if ($validated['sales_mode'] === 'weight') foreach ($validated['variants'] as $data) {
        if (!in_array($data['unit'], ['kg','gram'], true)) throw \Illuminate\Validation\ValidationException::withMessages(['variants' => 'وحدة المنتج المباع بالوزن يجب أن تكون كيلو أو جرام.']);
    }

    DB::transaction(function () use ($validated, $product, $request) {
        foreach (($validated['deleted_variants'] ?? []) as $variantId) {
            $variantToDelete = $product->variants()->whereKey($variantId)->first();
            if (!$variantToDelete) continue;
            $hasHistory = $variantToDelete->saleItems()->exists()
                || $variantToDelete->purchaseItems()->exists()
                || $variantToDelete->stockMovements()->exists();
            if ($hasHistory) {
                $variantToDelete->update(['is_active' => false]);
            } else {
                if ($variantToDelete->image) Storage::disk('public')->delete($variantToDelete->image);
                $variantToDelete->delete();
            }
        }
        $product->update(['name'=>$validated['name'], 'category_id'=>$validated['category_id'],
            'description'=>$validated['description'] ?? null, 'sales_mode'=>$validated['sales_mode'],
            'discount_percentage'=>$validated['discount_percentage'] ?? 0]);
        if ($request->boolean('remove_image') && $product->image) { Storage::disk('public')->delete($product->image); $product->image = null; }
        if ($request->hasFile('image')) { if ($product->image) Storage::disk('public')->delete($product->image); $product->image = $request->file('image')->store('products', 'public'); }
        $product->save();
        foreach ($validated['variants'] as $key => $data) {
            $variantImage = $request->file("variants.{$key}.image")?->store('product-variants', 'public');
            if (!empty($data['id'])) {
                $variant = $product->variants()->whereKey($data['id'])->firstOrFail();
                
                if ($variantImage && $variant->image) Storage::disk('public')->delete($variant->image);
                $variant->update(['name'=>$data['name'], 'barcode'=>$data['barcode'] ?: null, 'sku'=>$data['sku'] ?: null,
                    'unit'=>$data['unit'], 'purchase_price'=>$data['purchase_price'], 'selling_price'=>$data['selling_price'],
                    'minimum_stock'=>$data['minimum_stock']] + ($variantImage ? ['image'=>$variantImage] : []));
            } else {
                $variant = $product->variants()->create(['name'=>$data['name'], 'image'=>$variantImage, 'barcode'=>$data['barcode'] ?: null,
                    'sku'=>$data['sku'] ?: null, 'unit'=>$data['unit'], 'purchase_price'=>$data['purchase_price'],
                    'selling_price'=>$data['selling_price'], 'stock_quantity'=>$data['stock_quantity'] ?? 0,
                    'minimum_stock'=>$data['minimum_stock'], 'is_active'=>true]);
                if ((float)$variant->stock_quantity > 0) $variant->stockMovements()->create([
                    'product_id'=>$product->id, 'user_id'=>Auth::id(), 'movement_type'=>'in', 'quantity'=>$variant->stock_quantity,
                    'unit_cost'=>$variant->purchase_price, 'stock_before'=>0, 'stock_after'=>$variant->stock_quantity,
                    'reference_type'=>'initial_stock', 'reference_id'=>$variant->id, 'notes'=>'رصيد افتتاحي عند إضافة نوع جديد', 'movement_at'=>now()]);
            }
        }
    });
    return redirect()->route('products.show', $product)->with('success', 'تم تحديث المنتج وأنواعه بنجاح.');
}

public function destroy(Product $product)
{
    // Keep historical product records intact; remove the product from the public storefront.
    $product->update(['is_active' => false]);

    return redirect()
        ->route('products.index', request()->only('search', 'page'))
        ->with('success', 'تم إيقاف المنتج وإخفاؤه من المتجر. يمكنك تنشيطه مرة أخرى من زر التنشيط.');
}

public function toggleStatus(Product $product)
{
    DB::transaction(function () use ($product) {
        $activate = !$product->is_active;

        $product->update(['is_active' => $activate]);

        // Variant availability is managed independently. Do not reactivate
        // variants intentionally archived by the administrator.
    });

    return redirect()
        ->route('products.index', request()->only('search', 'page'))
        ->with('success', $product->is_active
            ? 'تم تنشيط المنتج ووحداته/عبواته وظهوره في المتجر.'
            : 'تم إيقاف المنتج وإخفاؤه من المتجر.');
}

public function createVariant(Product $product)
{
    return view('products.variants-create', compact('product'));
}

public function storeVariant(Request $request, Product $product)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        'barcode' => ['nullable', 'string', 'max:255', 'unique:product_variants,barcode'],
        'sku' => ['nullable', 'string', 'max:255', 'unique:product_variants,sku'],
        'unit' => ['required', 'in:piece,kg,gram,liter,pack,box'],
        'purchase_price' => ['required', 'numeric', 'min:0'],
        'selling_price' => ['required', 'numeric', 'gt:purchase_price'],
        'stock_quantity' => ['required', 'numeric', 'min:0'],
        'minimum_stock' => ['nullable', 'numeric', 'min:0'],
    ], [
        'name.required' => 'اسم العبوة مطلوب.',
        'barcode.unique' => 'الباركود مستخدم بالفعل.',
        'sku.unique' => 'كود المنتج مستخدم بالفعل.',
        'selling_price.gt' => 'سعر البيع يجب أن يكون أكبر من سعر الشراء.',
    ]);

    DB::transaction(function () use ($validated, $product, $request) {
        $quantity = $validated['stock_quantity'];

        $variant = $product->variants()->create([
            'name' => $validated['name'],
            'image' => $request->hasFile('image')
                ? $request->file('image')->store('product-variants', 'public')
                : null,
            'barcode' => $validated['barcode'] ?? null,
            'sku' => $validated['sku'] ?? null,
            'unit' => $validated['unit'],
            'purchase_price' => $validated['purchase_price'],
            'selling_price' => $validated['selling_price'],
            'stock_quantity' => $quantity,
            'minimum_stock' => $validated['minimum_stock'] ?? 0,
            'is_active' => true,
        ]);

        if ($quantity > 0) {
            $variant->stockMovements()->create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'movement_type' => 'in',
                'quantity' => $quantity,
                'unit_cost' => $validated['purchase_price'],
                'stock_before' => 0,
                'stock_after' => $quantity,
                'reference_type' => 'initial_stock',
                'reference_id' => $variant->id,
                'notes' => 'رصيد افتتاحي لعبوة جديدة',
                'movement_at' => now(),
            ]);
        }
    });

    return redirect()
        ->route('products.show', $product)
        ->with('success', 'تم إضافة العبوة بنجاح.');
}
}

