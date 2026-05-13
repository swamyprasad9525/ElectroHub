@extends('admin.layouts.app')

@section('title', 'Banners')
@section('page-title', 'Banners')
@section('page-subtitle', 'Manage homepage sliders and promotional banners')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-xs font-black text-gray-400 uppercase tracking-widest">Active Advertisements</h2>
    <a href="{{ route('admin.banners.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 px-6 rounded-xl flex items-center gap-2 transition-all">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        New Banner
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
    @forelse($banners as $banner)
    <div class="bg-white rounded-[2.5rem] border border-gray-100 overflow-hidden shadow-sm group hover:shadow-xl transition-all duration-500">
        <div class="relative h-48 bg-gray-100 overflow-hidden">
            <img src="{{ asset('storage/' . $banner->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="{{ $banner->title }}">
            <div class="absolute top-4 right-4">
                <span class="px-3 py-1 text-[10px] font-black uppercase tracking-widest rounded-lg shadow-lg {{ $banner->is_active ? 'bg-emerald-500 text-white' : 'bg-gray-500 text-white' }}">
                    {{ $banner->is_active ? 'Live' : 'Hidden' }}
                </span>
            </div>
            <div class="absolute bottom-4 left-4">
                <span class="bg-white/90 backdrop-blur text-[10px] font-black px-3 py-1 rounded-lg uppercase tracking-widest text-gray-600 shadow-sm border border-white/20">
                    {{ str_replace('_', ' ', $banner->position) }}
                </span>
            </div>
        </div>
        
        <div class="p-6">
            <div class="flex items-start justify-between gap-4 mb-4">
                <div>
                    <h3 class="font-black text-gray-900 leading-tight mb-1">{{ $banner->title }}</h3>
                    <p class="text-xs text-gray-400 font-medium">{{ $banner->subtitle }}</p>
                </div>
                <span class="text-xs font-black text-gray-200">#{{ $banner->sort_order }}</span>
            </div>
            
            <div class="flex items-center justify-between border-t border-gray-50 pt-4 mt-4">
                <div class="flex gap-2">
                    <a href="{{ route('admin.banners.edit', $banner) }}" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                    <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Delete this banner?')">
                        @csrf @method('DELETE')
                        <button class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
                <a href="{{ $banner->link }}" target="_blank" class="text-[10px] font-black text-blue-600 uppercase tracking-widest hover:underline">Preview Link</a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full py-20 bg-white rounded-[3rem] border border-gray-100 text-center">
        <p class="text-gray-400 font-bold">No banners found.</p>
    </div>
    @endforelse
</div>

<div class="mt-8">
    {{ $banners->links() }}
</div>
@endsection
