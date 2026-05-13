<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSpecification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'primaryImage']);

        if ($request->filled('search')) {
            $query->search($request->search);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $products   = $query->latest()->paginate(20)->withQueryString();
        $categories = Category::active()->get();
        $brands     = Brand::active()->get();

        return view('admin.products.index', compact('products', 'categories', 'brands'));
    }

    public function create()
    {
        $categories = Category::active()->with('children')->parents()->get();
        $brands     = Brand::active()->get();
        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function show(Product $product)
    {
        return redirect()->route('admin.products.edit', $product);
    }

    public function store(ProductRequest $request)
    {
        $data          = $request->validated();
        $data['slug']  = Str::slug($data['name']);
        $data['is_active']   = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');

        $product = Product::create($data);

        // Handle image uploads
        if ($request->hasFile('images')) {
            $this->handleImageUploads($product, $request->file('images'), (int) $request->input('primary_image', 0));
        }

        if ($request->filled('uploaded_images')) {
            $this->handleAjaxImageUploads($product, $request->input('uploaded_images'));
        }

        if ($request->filled('image_urls')) {
            $this->handleImageUrlInputs($product, $request->input('image_urls'), []);
        }

        // Handle specifications
        if ($request->filled('spec_keys')) {
            $this->saveSpecifications($product, $request->input('spec_keys', []), $request->input('spec_values', []));
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product "' . $product->name . '" created successfully.');
    }

    public function edit(Product $product)
    {
        $product->load(['images', 'specifications']);
        $categories = Category::active()->with('children')->parents()->get();
        $brands     = Brand::active()->get();
        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        $data                = $request->validated();
        $data['is_active']   = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');

        // Update slug only if name changed
        if ($data['name'] !== $product->name) {
            $data['slug'] = Str::slug($data['name']);
        }

        $product->update($data);

        // Handle new image uploads
        if ($request->hasFile('images')) {
            $this->handleImageUploads($product, $request->file('images'), (int) $request->input('primary_image', 0));
        }

        if ($request->filled('uploaded_images')) {
            $this->handleAjaxImageUploads($product, $request->input('uploaded_images'));
        }

        if ($request->filled('image_urls') || $request->filled('existing_image_urls')) {
            $this->handleImageUrlInputs($product, $request->input('image_urls', []), $request->input('existing_image_urls', []));
        }

        // Update primary image if specified
        if ($request->filled('set_primary_image')) {
            $product->images()->update(['is_primary' => false]);
            $product->images()->where('_id', $request->input('set_primary_image'))->update(['is_primary' => true]);
        }

        // Delete specific images
        if ($request->filled('delete_images')) {
            foreach ($request->input('delete_images', []) as $imageId) {
                $image = ProductImage::find($imageId);
                if ($image) {
                    Storage::disk('public')->delete($image->image_path);
                    $image->delete();
                }
            }
        }

        // Update specifications
        $product->specifications()->delete();
        if ($request->filled('spec_keys')) {
            $this->saveSpecifications($product, $request->input('spec_keys', []), $request->input('spec_values', []));
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        // Delete all product images from storage
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted.');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action'     => 'required|in:activate,deactivate,delete',
            'product_ids' => 'required|array',
        ]);

        $ids = $request->input('product_ids');

        switch ($request->input('action')) {
            case 'activate':
                Product::whereIn('_id', $ids)->update(['is_active' => true]);
                $msg = count($ids) . ' products activated.';
                break;
            case 'deactivate':
                Product::whereIn('_id', $ids)->update(['is_active' => false]);
                $msg = count($ids) . ' products deactivated.';
                break;
            case 'delete':
                $products = Product::whereIn('_id', $ids)->with('images')->get();
                foreach ($products as $product) {
                    foreach ($product->images as $image) {
                        Storage::disk('public')->delete($image->image_path);
                    }
                    $product->delete();
                }
                $msg = count($ids) . ' products deleted.';
                break;
        }

        return redirect()->route('admin.products.index')->with('success', $msg);
    }

    public function exportCsv()
    {
        $products = Product::with(['category', 'brand'])->get();

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="products_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($products) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Name', 'SKU', 'Category', 'Brand', 'Price', 'Sale Price', 'Stock', 'Active', 'Featured']);
            foreach ($products as $p) {
                fputcsv($handle, [
                    $p->id,
                    $p->name,
                    $p->sku,
                    optional($p->category)->name,
                    optional($p->brand)->name,
                    $p->price,
                    $p->sale_price,
                    $p->stock_qty,
                    $p->is_active ? 'Yes' : 'No',
                    $p->is_featured ? 'Yes' : 'No',
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ─── Private Helpers ──────────────────────────────────────────────────────

    private function handleImageUrlInputs(Product $product, array $newUrls, array $existingUrls): void
    {
        // Update existing image URLs
        foreach ($existingUrls as $imageId => $url) {
            if (!empty($url)) {
                ProductImage::where('_id', $imageId)->update(['image_path' => $url]);
            }
        }

        // Add new image URLs
        $existingCount = $product->images()->count();
        foreach ($newUrls as $index => $url) {
            if (!empty($url)) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $url,
                    'is_primary' => false,
                    'sort_order' => $existingCount + $index,
                ]);
            }
        }

        $this->ensurePrimaryImage($product);
    }

    private function handleAjaxImageUploads(Product $product, array $paths): void
    {
        $existingCount = $product->images()->count();

        foreach ($paths as $index => $tempPath) {
            // Ensure path doesn't already have public/ prefix if it's coming from storage/
            $cleanPath = str_replace('storage/', '', $tempPath);
            
            if (Storage::disk('public')->exists($cleanPath)) {
                $filename = basename($cleanPath);
                $newPath  = 'products/' . $product->id . '/' . $filename;
                
                // Move from temp to permanent
                Storage::disk('public')->move($cleanPath, $newPath);

                // Resize image using Intervention Image
                try {
                    $fullPath = Storage::disk('public')->path($newPath);
                    $image    = Image::read($fullPath);
                    $image->scale(width: 800);
                    $image->save($fullPath);
                } catch (\Exception $e) {
                    // Continue without resize if Intervention not available
                }

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $newPath,
                    'is_primary' => false, // Will be set by ensurePrimaryImage helper
                    'sort_order' => $existingCount + $index,
                ]);
            }
        }

        $this->ensurePrimaryImage($product);
    }

    private function ensurePrimaryImage(Product $product): void
    {
        if (!$product->images()->where('is_primary', true)->exists()) {
            $product->images()->orderBy('sort_order')->first()?->update(['is_primary' => true]);
        }
    }

    private function handleImageUploads(Product $product, array $files, int $primaryIndex = 0): void
    {
        $existingCount = $product->images()->count();

        foreach ($files as $index => $file) {
            $path = $file->store('products/' . $product->id, 'public');

            // Resize image using Intervention Image
            try {
                $fullPath = Storage::disk('public')->path($path);
                $image    = Image::read($fullPath);
                $image->scale(width: 800);
                $image->save($fullPath);
            } catch (\Exception $e) {
                // Continue without resize if Intervention not available
            }

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'is_primary' => false,
                'sort_order' => $existingCount + $index,
            ]);
        }

        $this->ensurePrimaryImage($product);
    }

    private function saveSpecifications(Product $product, array $keys, array $values): void
    {
        foreach ($keys as $index => $key) {
            if (!empty($key) && isset($values[$index]) && !empty($values[$index])) {
                ProductSpecification::create([
                    'product_id' => $product->id,
                    'key'        => trim($key),
                    'value'      => trim($values[$index]),
                    'sort_order' => $index,
                ]);
            }
        }
    }
}
