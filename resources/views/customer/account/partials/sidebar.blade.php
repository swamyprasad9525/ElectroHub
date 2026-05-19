<style>
    .nav-link { display:flex;align-items:center;gap:12px;padding:12px 16px;border-radius:14px;font-size:11px;font-weight:900;letter-spacing:.1em;text-transform:uppercase;transition:all .25s;text-decoration:none; }
    .nav-link.active { background:#111;color:#fff;box-shadow:0 8px 20px rgba(0,0,0,.15); }
    .nav-link:not(.active) { color:#9ca3af; }
    .nav-link:not(.active):hover { background:#f3f4f6;color:#111; }
    .nav-icon { width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:all .25s; }
    .nav-link.active .nav-icon { background:rgba(255,255,255,.15); }
    .nav-link:not(.active) .nav-icon { background:#f3f4f6; }
    .nav-link:not(.active):hover .nav-icon { background:#e5e7eb; }
</style>

<div class="bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-sm">
    {{-- Profile Header --}}
    <div class="p-8 text-center border-b border-gray-50 bg-gradient-to-b from-gray-50 to-white">
        <div class="w-20 h-20 bg-gray-900 rounded-3xl flex items-center justify-center mx-auto mb-4 text-white font-black text-2xl overflow-hidden shadow-lg">
            @if(auth()->user()->avatar)
            <img src="{{ auth()->user()->avatar_url }}" class="w-full h-full object-cover">
            @else
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            @endif
        </div>
        <p class="font-black text-gray-900 text-base tracking-tight">{{ auth()->user()->name }}</p>
        <p class="text-[9px] font-black text-gray-300 uppercase tracking-[.2em] mt-1">ElectroHub Member</p>
    </div>

    {{-- Navigation --}}
    <nav class="p-4 space-y-1">
        @php
        $nav = [
            ['route' => 'account.dashboard', 'label' => 'Dashboard', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
            ['route' => 'account.orders', 'label' => 'My Orders', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>'],
            ['route' => 'account.addresses', 'label' => 'Addresses', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>'],
            ['route' => 'account.wishlist', 'label' => 'Wishlist', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>'],
            ['route' => 'account.profile', 'label' => 'Profile', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>'],
        ];
        @endphp

        @foreach($nav as $item)
        <a href="{{ route($item['route']) }}"
           class="nav-link {{ request()->routeIs($item['route'].'*') ? 'active' : '' }}">
            <div class="nav-icon">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $item['svg'] !!}</svg>
            </div>
            {{ $item['label'] }}
        </a>
        @endforeach

        <div class="pt-3 mt-3 border-t border-gray-50">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="nav-link w-full text-left" style="color:#ef4444;">
                    <div class="nav-icon" style="background:#fef2f2;">
                        <svg class="w-4 h-4" style="color:#ef4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </div>
                    Sign Out
                </button>
            </form>
        </div>
    </nav>
</div>
