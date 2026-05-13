<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'name'        => 'required|string|max:191',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'sale_price'  => 'nullable|numeric|min:0|lt:price',
            'stock_qty'   => 'required|integer|min:0',
            'sku'         => ['nullable', 'string', 'max:100', function ($attribute, $value, $fail) use ($productId) {
                if (!$value) return;
                $query = \App\Models\Product::where('sku', $value);
                if ($productId) {
                    $query->where('_id', '!=', $productId);
                }
                if ($query->exists()) {
                    $fail('This SKU is already used by another product.');
                }
            }],
            'category_id' => ['required', function ($attribute, $value, $fail) {
                if (!\App\Models\Category::where('_id', $value)->exists()) {
                    $fail('The selected category is invalid.');
                }
            }],
            'brand_id'    => ['nullable', function ($attribute, $value, $fail) {
                if ($value && !\App\Models\Brand::where('_id', $value)->exists()) {
                    $fail('The selected brand is invalid.');
                }
            }],
            'is_active'   => 'nullable',
            'is_featured' => 'nullable',
            'images'      => 'nullable|array',
            'images.*'    => 'image|max:4096',
            'uploaded_images'   => 'nullable|array',
            'uploaded_images.*' => 'string',
            'image_urls'        => 'nullable|array',
            'image_urls.*'      => 'nullable|url',
            'existing_image_urls' => 'nullable|array',
            'existing_image_urls.*' => 'nullable|url',
            'set_primary_image' => 'nullable|string',
            'delete_images'     => 'nullable|array',
            'delete_images.*'   => 'string',
            'spec_keys'   => 'nullable|array',
            'spec_keys.*' => 'nullable|string|max:100',
            'spec_values' => 'nullable|array',
            'spec_values.*' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'sale_price.lt' => 'Sale price must be less than the regular price.',
        ];
    }
}
