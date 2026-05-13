@extends('admin.layouts.app')

@section('title', isset($brand) ? 'Edit Brand' : 'Create Brand')
@section('page-title', isset($brand) ? 'Edit Brand' : 'New Brand')

@section('content')
<div class="max-w-3xl">
    <form action="{{ isset($brand) ? route('admin.brands.update', $brand) : route('admin.brands.store') }}" 
          method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($brand)) @method('PUT') @endif

        <div class="bg-white rounded-3xl border border-gray-100 p-8 space-y-6 shadow-sm">
            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Brand Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $brand->name ?? '') }}" required
                           class="input-field" placeholder="e.g. Apple">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Status</label>
                    <select name="is_active" class="input-field">
                        <option value="1" {{ old('is_active', $brand->is_active ?? '1') == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active', $brand->is_active ?? '1') == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Brand Logo</label>
                <div class="flex items-center gap-6">
                    @if(isset($brand) && $brand->logo)
                    <img src="{{ $brand->logo_url }}" class="w-32 h-16 object-contain bg-gray-50 rounded-2xl border border-gray-100">
                    @endif
                    <div class="flex-1">
                        <input type="file" name="logo" accept="image/*" class="input-field py-2">
                        <p class="text-[10px] text-gray-400 mt-2 font-medium">Horizontal logo with transparent background (PNG) is best. Max 2MB.</p>
                    </div>
                </div>
            </div>

            <div class="pt-4 flex gap-3">
                <button type="submit" class="btn-primary flex-1 py-4 text-sm font-black uppercase tracking-widest">
                    {{ isset($brand) ? 'Update' : 'Create' }} Brand
                </button>
                <a href="{{ route('admin.brands.index') }}" class="flex-1 text-center py-4 text-sm font-black uppercase tracking-widest text-gray-400 hover:text-gray-600 transition-colors">
                    Cancel
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
