<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::paginate(20);
        
        // Manual count to avoid MongoDB driver compatibility issues with withCount/loadCount
        $brandIds = $brands->pluck('_id')->toArray();
        $counts = Product::whereIn('brand_id', $brandIds)
            ->get(['brand_id'])
            ->groupBy('brand_id')
            ->map->count();

        foreach ($brands as $brand) {
            $brand->products_count = $counts[(string)$brand->_id] ?? 0;
        }

        return view('admin.brands.index', compact('brands'));
    }

    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:191', function ($attribute, $value, $fail) {
                if (Brand::where('name', $value)->exists()) {
                    $fail('The brand name has already been taken.');
                }
            }],
            'logo'      => 'nullable|image|max:2048',
            'is_active' => 'nullable',
        ]);

        $data = [
            'name'      => $request->name,
            'slug'      => Str::slug($request->name),
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('brands', 'public');
        }

        Brand::create($data);

        return redirect()->route('admin.brands.index')
            ->with('success', 'Brand created successfully.');
    }

    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:191', function ($attribute, $value, $fail) use ($brand) {
                if (Brand::where('name', $value)->where('_id', '!=', $brand->id)->exists()) {
                    $fail('The brand name has already been taken.');
                }
            }],
            'logo'      => 'nullable|image|max:2048',
        ]);

        $data = [
            'name'      => $request->name,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('logo')) {
            if ($brand->logo) {
                Storage::disk('public')->delete($brand->logo);
            }
            $data['logo'] = $request->file('logo')->store('brands', 'public');
        }

        $brand->update($data);

        return redirect()->route('admin.brands.index')
            ->with('success', 'Brand updated.');
    }

    public function destroy(Brand $brand)
    {
        if ($brand->products()->count() > 0) {
            return redirect()->route('admin.brands.index')
                ->with('error', 'Cannot delete brand with associated products.');
        }

        if ($brand->logo) {
            Storage::disk('public')->delete($brand->logo);
        }

        $brand->delete();

        return redirect()->route('admin.brands.index')->with('success', 'Brand deleted.');
    }
}
