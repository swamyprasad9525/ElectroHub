@extends('admin.layouts.app')

@section('title', isset($category) ? 'Edit Category' : 'Create Category')
@section('page-title', isset($category) ? 'Edit Category' : 'New Category')

@section('content')
<div class="max-w-3xl">
    <form action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}" 
          method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($category)) @method('PUT') @endif

        <div class="bg-white rounded-3xl border border-gray-100 p-8 space-y-6 shadow-sm">
            <div class="grid sm:grid-cols-2 gap-6">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Category Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required
                           class="input-field" placeholder="e.g. Smartphones">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Parent Category</label>
                    <select name="parent_id" class="input-field">
                        <option value="">None (Primary)</option>
                        @foreach($parentCategories as $p)
                            <option value="{{ $p->id }}" {{ (old('parent_id', $category->parent_id ?? '') == $p->id) ? 'selected' : '' }}>
                                {{ $p->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Visibility</label>
                    <select name="is_active" class="input-field">
                        <option value="1" {{ old('is_active', $category->is_active ?? '1') == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active', $category->is_active ?? '1') == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Category Image</label>
                <div class="flex items-center gap-6">
                    @if(isset($category) && $category->image)
                    <img src="{{ $category->image_url }}" class="w-20 h-20 object-contain bg-gray-50 rounded-2xl border border-gray-100">
                    @endif
                    <div class="flex-1">
                        <input type="file" name="image" accept="image/*" class="input-field py-2">
                        <p class="text-[10px] text-gray-400 mt-2 font-medium">Clear background PNG recommended. Max 2MB.</p>
                    </div>
                </div>
            </div>

            <div class="pt-4 flex gap-3">
                <button type="submit" class="btn-primary flex-1 py-4 text-sm font-black uppercase tracking-widest">
                    {{ isset($category) ? 'Update' : 'Create' }} Category
                </button>
                <a href="{{ route('admin.categories.index') }}" class="flex-1 text-center py-4 text-sm font-black uppercase tracking-widest text-gray-400 hover:text-gray-600 transition-colors">
                    Cancel
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
