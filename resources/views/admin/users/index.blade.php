@extends('admin.layouts.app')

@section('title', 'User Management')
@section('page-title', 'Users')
@section('page-subtitle', 'Manage customer accounts and access')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email..."
                   class="input-field py-2 w-64">
            <button type="submit" class="btn-primary py-2 px-6">Search</button>
        </form>
    </div>
</div>

<div class="bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-4 text-left font-bold text-gray-500 uppercase tracking-widest">User</th>
                <th class="px-6 py-4 text-left font-bold text-gray-500 uppercase tracking-widest">Join Date</th>
                <th class="px-6 py-4 text-left font-bold text-gray-500 uppercase tracking-widest">Verified</th>
                <th class="px-6 py-4 text-left font-bold text-gray-500 uppercase tracking-widest">Status</th>
                <th class="px-6 py-4 text-right font-bold text-gray-500 uppercase tracking-widest">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($users as $user)
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ $user->avatar_url }}" class="w-10 h-10 rounded-full border border-gray-100">
                        <div>
                            <p class="font-bold text-gray-900">{{ $user->name }}</p>
                            <p class="text-[10px] text-gray-400 font-medium">{{ $user->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-gray-600">
                    {{ $user->created_at->format('M d, Y') }}
                </td>
                <td class="px-6 py-4">
                    @if($user->email_verified_at)
                    <span class="text-green-500 font-bold flex items-center gap-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        Yes
                    </span>
                    @else
                    <span class="text-orange-400 font-bold">No</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <span class="px-2.5 py-1 text-[10px] font-black uppercase tracking-widest rounded-full {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $user->is_active ? 'Active' : 'Blocked' }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <form action="{{ route('admin.users.toggle-block', $user) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="text-xs font-bold uppercase tracking-widest {{ $user->is_active ? 'text-red-500 hover:text-red-700' : 'text-green-500 hover:text-green-700' }}">
                                {{ $user->is_active ? 'Block' : 'Unblock' }}
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-20 text-gray-500">
                    No users found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($users->hasPages())
    <div class="p-6 border-t border-gray-50">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
