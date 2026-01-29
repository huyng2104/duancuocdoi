<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProductVariantController extends Controller
{
    /**
     * Display a listing of the variants for a product
     */
    public function index(Product $product)
    {
        $variants = $product->variants()->paginate(15);
        return view('admin.variants.index', compact('product', 'variants'));
    }

    /**
     * Show the form for creating a new variant
     */
    public function create(Product $product)
    {
        return view('admin.variants.create', compact('product'));
    }

    /**
     * Store a newly created variant in storage
     */
    public function store(Request $request, Product $product)
    {
        Log::info('ProductVariant store called', ['product_id' => $product->id]);

        $rules = [
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:product_variants,sku',
            'color' => 'nullable|string|max:100',
            'color_name' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:100',
            'material' => 'nullable|string|max:100',
            'price_difference' => 'required|numeric',
            'stock' => 'required|integer|min:0',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image_url_text' => 'nullable|url|max:2048',
            'is_active' => 'nullable',
        ];

        $data = $request->validate($rules);
        $data['product_id'] = $product->id;
        $data['is_active'] = $request->has('is_active');

        // prefer uploaded file over pasted URL
        if ($request->hasFile('image_url')) {
            $file = $request->file('image_url');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $file->getClientOriginalName());
            $path = $file->storeAs('product-variants', $filename, 'public');
            $data['image_url'] = $path;
        } elseif (!empty($data['image_url_text'])) {
            $data['image_url'] = $data['image_url_text'];
        } else {
            $data['image_url'] = null;
        }

        DB::beginTransaction();
        try {
            $created = ProductVariant::create($data);
            DB::commit();
            Log::info('ProductVariant created', ['id' => $created->id]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create ProductVariant', ['error' => $e->getMessage(), 'data' => $data]);
            return redirect()->back()->withErrors('Tạo biến thể thất bại: ' . $e->getMessage());
        }

        return redirect()->route('admin.products.variants.index', $product)
            ->with('success', 'Biến thể sản phẩm đã được thêm thành công!');
    }

    /**
     * Display the specified variant
     */
    public function show(Product $product, ProductVariant $variant)
    {
        if ($variant->product_id !== $product->id) {
            abort(404);
        }
        return view('admin.variants.show', compact('product', 'variant'));
    }

    /**
     * Show the form for editing the variant
     */
    public function edit(Product $product, ProductVariant $variant)
    {
        if ($variant->product_id !== $product->id) {
            abort(404);
        }
        return view('admin.variants.edit', compact('product', 'variant'));
    }

    /**
     * Update the specified variant in storage
     */
    public function update(Request $request, Product $product, ProductVariant $variant)
    {
        Log::info('ProductVariant update called', ['product_id' => $product->id, 'variant_id' => $variant->id]);
        if ($variant->product_id !== $product->id) {
            abort(404);
        }
        $rules = [
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:product_variants,sku,' . $variant->id,
            'color' => 'nullable|string|max:100',
            'color_name' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:100',
            'material' => 'nullable|string|max:100',
            'price_difference' => 'required|numeric',
            'stock' => 'required|integer|min:0',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image_url_text' => 'nullable|url|max:2048',
            'is_active' => 'nullable',
        ];

        $data = $request->validate($rules);
        $data['is_active'] = $request->has('is_active');

        // Image handling: prefer uploaded file; if switching to URL, remove previous local file
        if ($request->hasFile('image_url')) {
            $file = $request->file('image_url');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $file->getClientOriginalName());
            $path = $file->storeAs('product-variants', $filename, 'public');

            if ($variant->image_url && strpos($variant->image_url, 'http') !== 0 && Storage::disk('public')->exists($variant->image_url)) {
                Storage::disk('public')->delete($variant->image_url);
            }

            $data['image_url'] = $path;
        } elseif (!empty($data['image_url_text'])) {
            if ($variant->image_url && strpos($variant->image_url, 'http') !== 0 && Storage::disk('public')->exists($variant->image_url)) {
                Storage::disk('public')->delete($variant->image_url);
            }
            $data['image_url'] = $data['image_url_text'];
        }

        DB::beginTransaction();
        try {
            $variant->update($data);
            DB::commit();
            Log::info('ProductVariant updated', ['variant_id' => $variant->id]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update ProductVariant', ['error' => $e->getMessage(), 'data' => $data]);
            return redirect()->back()->withErrors('Cập nhật thất bại: ' . $e->getMessage());
        }

        return redirect()->route('admin.products.variants.index', $product)
            ->with('success', 'Biến thể sản phẩm đã được cập nhật thành công!');
    }

    /**
     * Remove the specified variant from storage
     */
    public function destroy(Product $product, ProductVariant $variant)
    {
        if ($variant->product_id !== $product->id) {
            abort(404);
        }

        // Delete local image file if exists
        if ($variant->image_url && strpos($variant->image_url, 'http') !== 0) {
            if (\Storage::disk('public')->exists($variant->image_url)) {
                \Storage::disk('public')->delete($variant->image_url);
            }
        }

        $variant->delete();

        return redirect()->route('admin.products.variants.index', $product)
            ->with('success', 'Biến thể sản phẩm đã được xóa thành công!');
    }
}
