@php
    $currentUser = auth()->user();
    $navLinks = [];

    if (!$currentUser) {
        $navLinks = [
            ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
            ['label' => 'Cari sahabat', 'url' => route('hewan.index'), 'active' => request()->routeIs('hewan.*')],
            ['label' => 'Syarat & Ketentuan', 'url' => route('syarat-ketentuan.show'), 'active' => request()->routeIs('syarat-ketentuan.*')],
        ];
    } elseif ($currentUser->hasRole('admin')) {
        $navLinks = [
            ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard')],
        ];
    } elseif ($currentUser->hasRole('petugas')) {
        $navLinks = [
            ['label' => 'Dashboard Petugas', 'url' => route('petugas.dashboard'), 'active' => request()->routeIs('petugas.dashboard')],
            ['label' => 'Pengajuan', 'url' => route('petugas.pengajuan.index'), 'active' => request()->routeIs('petugas.pengajuan.*')],
        ];
        if ($currentUser->can('lihat laporan')) {
            $navLinks[] = ['label' => 'Laporan', 'url' => route('petugas.laporan.index'), 'active' => request()->routeIs('petugas.laporan.*')];
        }
    } elseif ($currentUser->hasRole('penjual')) {
        $navLinks = [
            ['label' => 'Dashboard Penjual', 'url' => route('penjual.dashboard'), 'active' => request()->routeIs('penjual.dashboard')],
            ['label' => 'Iklan Hewan', 'url' => route('penjual.hewan.index'), 'active' => request()->routeIs('penjual.hewan.*')],
            ['label' => 'Pengajuan Adopsi', 'url' => route('pemilik.pengajuan.index'), 'active' => request()->routeIs('pemilik.pengajuan.*')],
            ['label' => 'Cari sahabat', 'url' => route('hewan.index'), 'active' => request()->routeIs('hewan.*')],
        ];
    } else {
        $navLinks = [
            ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
            ['label' => 'Cari sahabat', 'url' => route('hewan.index'), 'active' => request()->routeIs('hewan.*')],
        ];
        if ($currentUser->can('mengajukan adopsi')) {
            $navLinks[] = ['label' => 'Adopsi Saya', 'url' => route('adopsi.index'), 'active' => request()->routeIs('adopsi.*')];
            $navLinks[] = ['label' => 'Favorit', 'url' => route('favorites.index'), 'active' => request()->routeIs('favorites.*')];
        }
        $navLinks[] = ['label' => 'Syarat & Ketentuan', 'url' => route('syarat-ketentuan.show'), 'active' => request()->routeIs('syarat-ketentuan.*')];
    }

    $profileUrl = $currentUser && $currentUser->hasAnyRole(['admin', 'petugas'])
        ? route('profile.edit')
        : ($currentUser ? route('adopter.profile.show') : route('login'));
    $dashboardUrl = !$currentUser
        ? route('login')
        : ($currentUser->hasRole('admin')
            ? route('admin.dashboard')
            : ($currentUser->hasRole('petugas')
                ? route('petugas.dashboard')
                : ($currentUser->hasRole('penjual') ? route('penjual.dashboard') : route('home'))));
    $userRoleName = $currentUser
        ? (collect(['admin', 'petugas', 'penjual'])->first(fn (string $role): bool => $currentUser->hasRole($role)) ?? $currentUser->getRoleNames()->first())
        : null;
    $userRoleLabel = $userRoleName ? \Illuminate\Support\Str::headline($userRoleName) : null;
@endphp

<nav x-data="{ open: false, profileOpen: false }" class="sticky top-0 z-40 border-b border-[#e7e9e1] bg-[#fbfaf7]/95 backdrop-blur">
    <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
        <div class="flex h-[4.5rem] items-center justify-between gap-5">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5" aria-label="PetHaven, beranda">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#365b45] text-white"><x-paw-mark class="h-6 w-6" /></span>
                <span class="font-serif text-2xl font-semibold tracking-tight text-[#2d4937]">{{ config('app.name', 'PetHaven') }}</span>
            </a>

            <div class="hidden items-center gap-6 lg:flex">
                @foreach ($navLinks as $link)
                    <a href="{{ $link['url'] }}" class="whitespace-nowrap text-sm font-semibold transition {{ $link['active'] ? 'text-[#365b45]' : 'text-[#778176] hover:text-[#365b45]' }}">{{ $link['label'] }}</a>
                @endforeach
            </div>

            <div class="hidden items-center gap-3 lg:flex">
                @auth
                    <div x-data="{ profileOpen: false }" class="relative">
                        <button type="button" @click="profileOpen = !profileOpen" @click.away="profileOpen = false" :aria-expanded="profileOpen.toString()" class="inline-flex items-center gap-2 rounded-xl border border-[#e3e7df] bg-white px-3 py-2 text-sm font-semibold text-[#405447] transition hover:border-[#b8c9b6] focus:outline-none focus:ring-2 focus:ring-[#52735c]">
                            <span class="grid h-7 w-7 place-items-center rounded-full bg-[#edf3e9] text-xs font-bold text-[#365b45]">{{ mb_strtoupper(mb_substr($currentUser->name, 0, 1)) }}</span>
                            <span class="max-w-28 truncate">{{ $currentUser->name }}</span>
                            <svg class="h-4 w-4 text-[#899389]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                        </button>
                        <div x-cloak x-show="profileOpen" x-transition.origin.top.right class="absolute right-0 mt-2 w-52 rounded-xl border border-[#e5e8df] bg-white py-2 shadow-lg">
                            <p class="px-4 pb-2 text-xs text-[#899389]">{{ $userRoleLabel }}</p>
                            <a href="{{ $dashboardUrl }}" class="block px-4 py-2 text-sm text-[#526157] hover:bg-[#f4f6f1]">Dashboard</a>
                            <a href="{{ $profileUrl }}" class="block px-4 py-2 text-sm text-[#526157] hover:bg-[#f4f6f1]">Profil Saya</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full px-4 py-2 text-left text-sm text-rose-500 hover:bg-[#f8f9f6]">Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-[#607065] transition hover:text-[#2f4d3a]">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-[#365b45] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#294936] focus:outline-none focus:ring-2 focus:ring-[#365b45] focus:ring-offset-2">Mulai adopsi</a>
                @endauth
            </div>

            <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-controls="mobile-menu" class="grid h-10 w-10 place-items-center rounded-xl border border-[#e3e7df] text-[#365b45] lg:hidden">
                <span class="sr-only">Buka menu</span>
                <svg x-show="!open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-show="open" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" x-show="open" x-cloak x-transition class="border-t border-[#e7e9e1] bg-[#fbfaf7] px-5 pb-5 pt-3 lg:hidden">
        <div class="space-y-1">
            @foreach ($navLinks as $link)
                <a href="{{ $link['url'] }}" @click="open = false" class="block rounded-lg px-3 py-2.5 text-sm font-semibold {{ $link['active'] ? 'bg-[#edf3e9] text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed]' }}">{{ $link['label'] }}</a>
            @endforeach
            @auth
                <div class="mt-3 border-t border-[#e7e9e1] pt-3">
                    <p class="px-3 text-sm font-semibold text-[#33483a]">{{ $currentUser->name }}</p>
                    <a href="{{ $dashboardUrl }}" class="block rounded-lg px-3 py-2.5 text-sm text-[#68766b] hover:bg-[#f0f3ed]">Dashboard</a>
                    <a href="{{ $profileUrl }}" class="block rounded-lg px-3 py-2.5 text-sm text-[#68766b] hover:bg-[#f0f3ed]">Profil Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-lg px-3 py-2.5 text-left text-sm text-rose-500 hover:bg-[#f0f3ed]">Keluar</button>
                    </form>
                </div>
            @else
                <div class="mt-3 grid grid-cols-2 gap-3 border-t border-[#e7e9e1] pt-4">
                    <a href="{{ route('login') }}" class="rounded-xl border border-[#dfe5dc] px-4 py-2.5 text-center text-sm font-semibold text-[#365b45]">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-[#365b45] px-4 py-2.5 text-center text-sm font-semibold text-white">Daftar</a>
                </div>
            @endauth
        </div>
    </div>
</nav>
