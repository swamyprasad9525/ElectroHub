@extends('admin.layouts.app')

@section('title', 'New Banner')
@section('page-title', 'New Banner')
@section('page-subtitle', 'Create a promotional banner')

@section('content')
<div class="max-w-4xl mx-auto">
    <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        
        <div class="bg-white rounded-[3rem] border border-gray-100 p-10 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="md:col-span-2 space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Banner Title</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. Summer Collection 2024"
                           class="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-blue-500 transition-all">
                </div>

                <div class="md:col-span-2 space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Subtitle / Description</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle') }}" placeholder="e.g. Get up to 50% off on all items"
                           class="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-blue-500 transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Position</label>
                    <select name="position" required class="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-blue-500 transition-all">
                        <option value="home_hero">Home Hero Slider</option>
                        <option value="home_middle">Middle Section</option>
                        <option value="sidebar">Sidebar Banner</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}"
                           class="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-blue-500 transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Redirect Link</label>
                    <input type="url" name="link" value="{{ old('link') }}" placeholder="https://..."
                           class="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-blue-500 transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Button Text</label>
                    <input type="text" name="button_text" value="{{ old('button_text') }}" placeholder="e.g. Shop Now"
                           class="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-blue-500 transition-all">
                </div>
            </div>

            <div class="mt-8 space-y-2">
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Banner Image</label>
                <div class="relative group h-64 bg-gray-50 rounded-[2.5rem] border-2 border-dashed border-gray-200 flex items-center justify-center overflow-hidden transition-all hover:border-blue-300">
                    <input type="file" name="image" required class="absolute inset-0 opacity-0 cursor-pointer z-10" onchange="previewImage(event)">
                    <div id="image-preview-container" class="text-center">
                        <svg class="w-12 h-12 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Click to upload image</p>
                    </div>
                    <img id="image-preview" class="absolute inset-0 w-full h-full object-cover hidden">
                </div>
            </div>

            <div class="mt-8 flex items-center gap-3 bg-gray-50 p-6 rounded-3xl">
                <input type="checkbox" name="is_active" id="is_active" checked value="1" class="w-5 h-5 rounded-lg text-blue-600 focus:ring-blue-500 border-none bg-white">
                <label for="is_active" class="text-sm font-black text-gray-700 uppercase tracking-tight">Show this banner on the store</label>
            </div>
        </div>

        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('admin.banners.index') }}" class="text-xs font-black text-gray-400 uppercase tracking-widest hover:text-gray-600 transition-colors">Cancel</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-black text-xs uppercase tracking-widest py-5 px-12 rounded-2xl shadow-xl shadow-blue-100 transition-all hover:scale-105">
                Create Banner
            </button>
        </div>
    </form>
</div>

<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('image-preview');
    const container = document.getElementById('image-preview-container');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            container.classList.add('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
