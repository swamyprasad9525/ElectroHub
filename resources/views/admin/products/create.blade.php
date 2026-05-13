@extends('admin.layouts.app')

@section('title', 'Add Product')
@section('page-title', 'Add New Product')
@section('page-subtitle', 'Fill in the details to create a new product')

@section('content')
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="grid xl:grid-cols-3 gap-6">
        {{-- Main Info --}}
        <div class="xl:col-span-2 space-y-5">

            {{-- Basic Info --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="font-bold text-gray-900 mb-5">Product Information</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Product Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 @error('name') border-red-500 @enderror"
                               placeholder="e.g. iPhone 15 Pro Max 256GB">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Description</label>
                        <textarea name="description" id="description" rows="6"
                                  class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 resize-none"
                                  placeholder="Detailed product description...">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Pricing & Stock --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="font-bold text-gray-900 mb-5">Pricing & Inventory</h3>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Regular Price (₹) <span class="text-red-500">*</span></label>
                        <input type="number" name="price" value="{{ old('price') }}" required min="0" step="0.01"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 @error('price') border-red-500 @enderror"
                               placeholder="0.00">
                        @error('price')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Sale Price (₹) <span class="text-gray-400 text-xs font-normal">Optional</span></label>
                        <input type="number" name="sale_price" value="{{ old('sale_price') }}" min="0" step="0.01"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500"
                               placeholder="0.00">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Stock Quantity <span class="text-red-500">*</span></label>
                        <input type="number" name="stock_qty" value="{{ old('stock_qty', 0) }}" required min="0"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">SKU <span class="text-gray-400 text-xs font-normal">Auto-generated if empty</span></label>
                        <input type="text" name="sku" value="{{ old('sku') }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 @error('sku') border-red-500 @enderror"
                               placeholder="e.g. CZ-IPHONE15">
                        @error('sku')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Images --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6" 
                 x-data="{
                    images: [],
                    isUploading: false,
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
                    removeImage(id) {
                        this.images = this.images.filter(img => img.id !== id);
                    },
                    retry(img) {
                        img.status = 'uploading';
                        img.progress = 0;
                        this.uploadFile(img.file);
                    }
                 }">
                <h3 class="font-bold text-gray-900 mb-5">Product Graphics</h3>
                
                <div class="border-4 border-dashed border-gray-50 hover:border-indigo-400 hover:bg-indigo-50/30 rounded-[2rem] p-12 text-center transition-all cursor-pointer group mb-6" 
                     @click="$refs.imageInput.click()">
                    <div class="w-20 h-20 bg-white rounded-2xl shadow-xl shadow-indigo-100 flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-10 h-10 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <p class="text-gray-900 font-black text-lg mb-1 uppercase tracking-tight">Drop images here</p>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">or click to browse your workstation</p>
                    <input type="file" x-ref="imageInput" class="hidden" multiple accept="image/*" 
                           @change="Array.from($event.target.files).forEach(f => uploadFile(f))">
                </div>

                {{-- Preview Grid --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4" x-show="images.length > 0">
                    <template x-for="(img, i) in images" :key="img.id">
                        <div class="relative group aspect-square bg-gray-50 rounded-3xl border border-gray-100 overflow-hidden shadow-sm">
                            <img :src="img.url" class="w-full h-full object-contain p-2 transition-transform duration-500 group-hover:scale-110">
                            
                            {{-- Uploading Overlay --}}
                            <div x-show="img.status === 'uploading'" class="absolute inset-0 bg-white/80 backdrop-blur-sm flex flex-col items-center justify-center p-4">
                                <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden mb-2">
                                    <div class="h-full bg-indigo-600 transition-all duration-300" :style="'width: ' + img.progress + '%'"></div>
                                </div>
                                <span class="text-[10px] font-black text-indigo-600 uppercase tracking-tighter" x-text="img.progress + '%'"></span>
                            </div>

                            {{-- Error Overlay --}}
                            <div x-show="img.status === 'error'" class="absolute inset-0 bg-red-50/90 backdrop-blur-sm flex flex-col items-center justify-center p-4">
                                <svg class="w-8 h-8 text-red-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <button type="button" @click="retry(img)" class="text-[10px] font-black text-red-600 underline uppercase">Retry</button>
                            </div>

                            {{-- Actions --}}
                            <div class="absolute top-2 right-2 flex gap-2">
                                <button type="button" @click="removeImage(img.id)" 
                                        class="w-7 h-7 bg-white/90 backdrop-blur shadow-sm rounded-lg flex items-center justify-center text-gray-400 hover:text-red-500 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>

                            {{-- Primary Label --}}
                            <template x-if="i === 0">
                                <div class="absolute bottom-2 left-2 bg-indigo-600 text-white text-[8px] font-black px-2 py-1 rounded-lg uppercase tracking-widest shadow-lg">Primary</div>
                            </template>

                            {{-- Hidden Input for Path --}}
                            <input type="hidden" name="uploaded_images[]" :value="img.path" x-show="img.status === 'done'">
                        </div>
                    </template>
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
                                       class="flex-1 text-xs border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:border-indigo-500">
                                <button type="button" @click="newUrls.splice(i, 1)" class="text-gray-400 hover:text-red-500 px-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Specifications --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6" x-data="{ specs: [{ key: '', value: '' }] }">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-bold text-gray-900">Specifications</h3>
                    <button type="button" @click="specs.push({ key: '', value: '' })"
                            class="text-sm text-blue-600 hover:text-blue-700 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Row
                    </button>
                </div>

                <template x-for="(spec, i) in specs" :key="i">
                    <div class="flex gap-3 mb-3 items-center">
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
        </div>

        {{-- Sidebar --}}
        <div class="xl:col-span-1 space-y-5">

            {{-- Status --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="font-bold text-gray-900 mb-5">Status</h3>
                <div class="space-y-4">
                    <label class="flex items-center justify-between cursor-pointer">
                        <div>
                            <span class="font-medium text-gray-700 text-sm">Active</span>
                            <p class="text-xs text-gray-500">Product visible in store</p>
                        </div>
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}
                               class="w-10 h-6 rounded-full cursor-pointer" style="appearance:none;background:#e5e7eb;position:relative;transition:background 0.3s"
                               onclick="this.style.background=this.checked?'#2563eb':'#e5e7eb'">
                    </label>
                    <label class="flex items-center justify-between cursor-pointer">
                        <div>
                            <span class="font-medium text-gray-700 text-sm">Featured</span>
                            <p class="text-xs text-gray-500">Show in Featured section</p>
                        </div>
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-gray-300 text-blue-600 cursor-pointer">
                    </label>
                </div>

                <div class="mt-6 pt-5 border-t border-gray-100 flex gap-3">
                    <a href="{{ route('admin.products.index') }}" class="flex-1 text-center py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-medium hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="flex-1 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-medium transition-colors">Save Product</button>
                </div>
            </div>

            {{-- Category & Brand --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="font-bold text-gray-900 mb-5">Organization</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Category <span class="text-red-500">*</span></label>
                        <select name="category_id" required class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-blue-500 @error('category_id') border-red-500 @enderror">
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @foreach($cat->children as $child)
                            <option value="{{ $child->id }}" {{ old('category_id') == $child->id ? 'selected' : '' }}>&nbsp;&nbsp;&nbsp;↳ {{ $child->name }}</option>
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
                            <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
function previewImages(input) {
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    preview.classList.remove('hidden');

    Array.from(input.files).forEach((file, i) => {
        const reader = new FileReader();
        reader.onload = (e) => {
            const div = document.createElement('div');
            div.className = 'relative group';
            div.innerHTML = `
                <img src="${e.target.result}" class="w-full aspect-square object-contain bg-gray-50 rounded-xl border-2 ${i===0?'border-blue-500':'border-gray-200'}">
                ${i===0?'<span class="absolute top-1 left-1 text-xs bg-blue-600 text-white px-1.5 py-0.5 rounded">Primary</span>':''}
            `;
            preview.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}
</script>
@endpush
@endsection
