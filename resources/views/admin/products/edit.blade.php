@extends('admin.layouts.app')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')
@section('page-subtitle', 'Modify product details')

@section('content')
<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <div class="grid xl:grid-cols-3 gap-6">
        {{-- Main Info --}}
        <div class="xl:col-span-2 space-y-5">

            {{-- Basic Info --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="font-bold text-gray-900 mb-5">Product Information</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Product Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 @error('name') border-red-500 @enderror"
                               placeholder="e.g. iPhone 15 Pro Max 256GB">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Description</label>
                        <textarea name="description" id="description" rows="6"
                                  class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 resize-none"
                                  placeholder="Detailed product description...">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Pricing & Stock --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="font-bold text-gray-900 mb-5">Pricing & Inventory</h3>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Regular Price (₹) <span class="text-red-500">*</span></label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" required min="0" step="0.01"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 @error('price') border-red-500 @enderror"
                               placeholder="0.00">
                        @error('price')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Sale Price (₹) <span class="text-gray-400 text-xs font-normal">Optional</span></label>
                        <input type="number" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" min="0" step="0.01"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500"
                               placeholder="0.00">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Stock Quantity <span class="text-red-500">*</span></label>
                        <input type="number" name="stock_qty" value="{{ old('stock_qty', $product->stock_qty) }}" required min="0"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">SKU <span class="text-gray-400 text-xs font-normal">Auto-generated if empty</span></label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 @error('sku') border-red-500 @enderror"
                               placeholder="e.g. CZ-IPHONE15">
                        @error('sku')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Graphics & Assets --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6" 
                 x-data="{
                    existingImages: @js($product->images->map(fn($img) => ['id' => $img->id, 'url' => $img->url, 'is_primary' => $img->is_primary])),
                    images: [],
                    uploadFile(file) {
                        const id = Date.now() + Math.random().toString(36).substr(2, 9);
                        const image = { id, file, status: 'uploading', progress: 0, path: '', url: URL.createObjectURL(file) };
                        this.images.push(image);

                        const formData = new FormData();
                        formData.append('image', file);

                        const xhr = new XMLHttpRequest();
                        xhr.open('POST', '{{ route('admin.images.upload') }}');
                        xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
                        xhr.setRequestHeader('Accept', 'application/json');

                        xhr.upload.onprogress = (e) => {
                            if (e.lengthComputable) {
                                let img = this.images.find(i => i.id === id);
                                if (img) img.progress = Math.round((e.loaded / e.total) * 100);
                            }
                        };

                        xhr.onload = () => {
                            let img = this.images.find(i => i.id === id);
                            if (!img) return;
                            if (xhr.status === 200) {
                                const res = JSON.parse(xhr.responseText);
                                img.status = 'done';
                                img.path = res.path;
                                img.url = res.url;
                            } else {
                                img.status = 'error';
                            }
                        };

                        xhr.onerror = () => {
                            let img = this.images.find(i => i.id === id);
                            if (img) img.status = 'error';
                        };
                        xhr.send(formData);
                    },
                    removeNewImage(id) {
                        this.images = this.images.filter(img => img.id !== id);
                    },
                    removeExistingImage(id) {
                        this.existingImages = this.existingImages.filter(img => img.id !== id);
                        let input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'delete_images[]';
                        input.value = id;
                        $el.appendChild(input);
                    }
                 }">
                <h3 class="font-bold text-gray-900 mb-5">Product Graphics</h3>
                
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 mb-6">
                    {{-- Existing Images --}}
                    <template x-for="img in existingImages" :key="img.id">
                        <div class="relative group flex flex-col bg-gray-50 rounded-2xl border border-gray-100 overflow-hidden shadow-sm">
                            <div class="relative aspect-square">
                                <img :src="img.url" class="w-full h-full object-contain p-2">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                                    <button type="button" @click="removeExistingImage(img.id)" class="w-8 h-8 bg-white/90 rounded-lg flex items-center justify-center text-red-500 hover:bg-white">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                    <label class="w-8 h-8 bg-white/90 rounded-lg flex items-center justify-center text-indigo-600 hover:bg-white cursor-pointer" title="Set as Primary">
                                        <input type="radio" name="set_primary_image" :value="img.id" :checked="img.is_primary" class="hidden">
                                        <svg class="w-4 h-4" :fill="img.is_primary ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    </label>
                                </div>
                                <div x-show="img.is_primary" class="absolute bottom-1 left-1 bg-indigo-600 text-white text-[7px] font-black px-1.5 py-0.5 rounded uppercase tracking-widest">Primary</div>
                            </div>
                            <div class="p-1.5 bg-white border-t border-gray-50">
                                <input type="text" :name="'existing_image_urls[' + img.id + ']'" x-model="img.url" 
                                       class="w-full text-[9px] font-medium text-gray-500 border-none p-1 focus:ring-0 placeholder-gray-300 bg-transparent" placeholder="Image URL">
                            </div>
                        </div>
                    </template>

                    {{-- New Uploaded Images --}}
                    <template x-for="img in images" :key="img.id">
                        <div class="relative group aspect-square bg-indigo-50/50 rounded-2xl border border-indigo-100 overflow-hidden shadow-sm">
                            <img :src="img.url" class="w-full h-full object-contain p-2">
                            <div x-show="img.status === 'uploading'" class="absolute inset-0 bg-white/80 backdrop-blur-sm flex flex-col items-center justify-center p-2">
                                <div class="w-full h-1 bg-gray-100 rounded-full overflow-hidden mb-1">
                                    <div class="h-full bg-indigo-600 transition-all duration-300" :style="'width: ' + img.progress + '%'"></div>
                                </div>
                                <span class="text-[8px] font-black text-indigo-600 uppercase" x-text="img.progress + '%'"></span>
                            </div>
                            <button type="button" @click="removeNewImage(img.id)" class="absolute top-1 right-1 w-6 h-6 bg-white shadow-sm rounded-md flex items-center justify-center text-gray-400 hover:text-red-500">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                            <input type="hidden" name="uploaded_images[]" :value="img.path" x-show="img.status === 'done'">
                        </div>
                    </template>

                    {{-- Add More Button --}}
                    <div class="aspect-square border-2 border-dashed border-gray-100 hover:border-indigo-300 hover:bg-indigo-50 transition-all rounded-2xl flex flex-col items-center justify-center cursor-pointer group" @click="$refs.imageInput.click()">
                        <svg class="w-8 h-8 text-gray-200 group-hover:text-indigo-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span class="text-[10px] font-black text-gray-300 group-hover:text-indigo-400 uppercase tracking-widest">Add More</span>
                        <input type="file" x-ref="imageInput" class="hidden" multiple accept="image/*" @change="Array.from($event.target.files).forEach(f => uploadFile(f))">
                    </div>
                </div>

                {{-- Add by URL Section --}}
                <div class="bg-gray-50/50 rounded-xl p-4 border border-gray-100" x-data="{ newUrls: [''] }">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Add Graphics by URL</h4>
                        <button type="button" @click="newUrls.push('')" class="text-[10px] font-bold text-indigo-600 hover:text-indigo-700 uppercase tracking-tighter">Add URL Row</button>
                    </div>
                    <div class="space-y-2">
                        <template x-for="(url, i) in newUrls" :key="i">
                            <div class="flex gap-2">
                                <input type="url" name="image_urls[]" x-model="newUrls[i]" placeholder="https://example.com/image.jpg"
                                       class="flex-1 text-xs border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-indigo-500">
                                <button type="button" @click="newUrls.splice(i, 1)" class="text-gray-400 hover:text-red-500 px-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Specifications --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6" x-data="{ specs: @js($product->specifications->map(fn($s) => ['key' => $s->key, 'value' => $s->value])) }">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-bold text-gray-900">Specifications</h3>
                    <button type="button" @click="specs.push({ key: '', value: '' })"
                            class="text-sm text-blue-600 hover:text-blue-700 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Row
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(spec, i) in specs" :key="i">
                        <div class="flex gap-3 items-center">
                            <input type="text" :name="'spec_keys[' + i + ']'" x-model="spec.key" placeholder="e.g. Display"
                                   class="flex-1 border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                            <input type="text" :name="'spec_values[' + i + ']'" x-model="spec.value" placeholder="e.g. 6.1 inches"
                                   class="flex-1 border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                            <button type="button" @click="specs.splice(i, 1)" class="text-red-400 hover:text-red-600 p-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </template>
                </div>
                <div x-show="specs.length === 0" class="text-center py-8 text-gray-400 text-sm italic">No specifications added yet</div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="xl:col-span-1 space-y-5">

            {{-- Status --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="font-bold text-gray-900 mb-5">Status & Publishing</h3>
                <div class="space-y-4">
                    <label class="flex items-center justify-between cursor-pointer">
                        <div>
                            <span class="font-medium text-gray-700 text-sm">Active Status</span>
                            <p class="text-xs text-gray-500">Visible to customers in store</p>
                        </div>
                        <div class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-100 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </div>
                    </label>
                    <label class="flex items-center justify-between cursor-pointer">
                        <div>
                            <span class="font-medium text-gray-700 text-sm">Featured Product</span>
                            <p class="text-xs text-gray-500">Promote on homepage sections</p>
                        </div>
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-gray-300 text-blue-600 cursor-pointer">
                    </label>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-100 space-y-3">
                    <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold shadow-lg shadow-blue-100 transition-all uppercase tracking-widest">Update Product</button>
                    <a href="{{ route('admin.products.index') }}" class="block w-full text-center py-3 border border-gray-200 text-gray-500 rounded-xl text-sm font-bold hover:bg-gray-50 transition-colors uppercase tracking-widest">Discard Changes</a>
                </div>
            </div>

            {{-- Organization --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="font-bold text-gray-900 mb-5">Product Categorization</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Category <span class="text-red-500">*</span></label>
                        <select name="category_id" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500 @error('category_id') border-red-500 @enderror">
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @foreach($cat->children as $child)
                            <option value="{{ $child->id }}" {{ old('category_id', $product->category_id) == $child->id ? 'selected' : '' }}>&nbsp;&nbsp;&nbsp;↳ {{ $child->name }}</option>
                            @endforeach
                            @endforeach
                        </select>
                        @error('category_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Brand</label>
                        <select name="brand_id" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                            <option value="">No Brand</option>
                            @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Info Stats --}}
            <div class="bg-gray-50/50 rounded-2xl border border-gray-100 p-6">
                <div class="flex items-center gap-4 text-sm text-gray-500">
                    <div class="flex-1">
                        <p class="text-[10px] font-black uppercase tracking-tighter text-gray-400">Total Views</p>
                        <p class="font-bold text-gray-900">{{ number_format($product->views ?? 0) }}</p>
                    </div>
                    <div class="flex-1">
                        <p class="text-[10px] font-black uppercase tracking-tighter text-gray-400">Last Updated</p>
                        <p class="font-bold text-gray-900">{{ $product->updated_at?->format('M d, Y H:i') ?? 'Never' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
