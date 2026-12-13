@php
    $user = Auth::user();
    $links = [['Dashboard', 'dashboard', 'dashboard']];
    if ($user->role === 'admin') {
        $links[] = ['Ruangan', 'ruangan.index', 'ruangan.*'];
        $links[] = ['Kategori', 'kategori.index', 'kategori.*'];
        $links[] = ['Persetujuan', 'persetujuan.index', 'persetujuan.*'];
    } else {
        $links[] = ['Katalog', 'katalog', 'katalog'];
        $links[] = ['Riwayat', 'peminjaman.index', 'peminjaman.*'];
    }
@endphp

<nav x-data="{ open: false }" class="topbar">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-10">
                <a href="{{ route('dashboard') }}" class="font-display wordmark">Peminjaman Ruang</a>

                <div class="hidden sm:flex items-center gap-1">
                    @foreach ($links as [$label, $route, $pattern])
                        <a href="{{ route($route) }}" class="nav-link {{ request()->routeIs($pattern) ? 'nav-link-active' : '' }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>

            <div class="hidden sm:block">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2 text-sm font-medium" style="color: var(--ink)">
                            <span>{{ $user->name }}</span>
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profil</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Keluar</x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <button @click="open = ! open" class="sm:hidden p-2 rounded-md" aria-label="Buka menu" style="color: var(--slate)">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{ 'hidden': open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path :class="{ 'hidden': ! open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak class="sm:hidden" style="border-top: 1px solid var(--line)">
        <div class="px-4 py-3 space-y-1">
            @foreach ($links as [$label, $route, $pattern])
                <a href="{{ route($route) }}" class="nav-link-mobile {{ request()->routeIs($pattern) ? 'on' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
        <div class="px-4 py-3 space-y-1" style="border-top: 1px solid var(--line)">
            <p class="px-3 text-sm font-semibold">{{ $user->name }}</p>
            <p class="px-3 pb-2 text-xs muted">{{ $user->email }}</p>
            <a href="{{ route('profile.edit') }}" class="nav-link-mobile">Profil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="nav-link-mobile w-full text-left">Keluar</button>
            </form>
        </div>
    </div>
</nav>