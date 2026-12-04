@php
    $profileUrl = auth()->user()->hasAnyRole(['admin', 'petugas', 'rescuer'])
        ? route('profile.edit')
        : route('adopter.profile.show');
@endphp

<header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-[#e5e8df] bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
    <div class="flex min-w-0 items-center gap-3">
        <button type="button" @click="sidebarOpen = true" :aria-expanded="sidebarOpen.toString()" aria-controls="dashboard-sidebar" aria-label="Buka menu" class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-[#e5e8df] text-[#365b45] transition hover:bg-[#f0f3ed] md:hidden">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <div class="min-w-0">
            <h1 class="truncate text-lg font-bold text-[#33483a] sm:text-xl">@yield('page_title', 'Dashboard')</h1>
            <p class="hidden truncate text-xs text-[#899389] sm:block">@yield('page_subtitle', 'Kelola aktivitas PetHaven')</p>
        </div>
    </div>

    <div class="flex items-center gap-3 sm:gap-6">
        <div x-data="{ now: new Date(), tick() { this.now = new Date(); setTimeout(() => this.tick(), 1000); }, time() { return new Intl.DateTimeFormat('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23', timeZone: 'Asia/Jakarta' }).format(this.now).replace(/:/g, '.'); }, date() { return new Intl.DateTimeFormat('id-ID', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric', timeZone: 'Asia/Jakarta' }).format(this.now); } }" x-init="tick()" class="hidden text-right sm:block">
            <p x-text="time()" class="text-xs font-semibold tabular-nums text-[#526157]"></p>
            <p x-text="date()" class="text-xs capitalize text-[#899389]"></p>
        </div>

        <div x-data="{ open: false }" class="relative">
            <button type="button" @click="open = !open" @click.away="open = false" :aria-expanded="open.toString()" class="flex items-center gap-2 rounded-xl p-1.5 transition hover:bg-[#f4f6f1] focus:outline-none focus:ring-2 focus:ring-[#52735c]/40">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#365b45] text-sm font-bold text-white">{{ $userInitial }}</span>
                <span class="hidden max-w-36 text-left sm:block">
                    <span class="block truncate text-sm font-semibold text-[#405447]">{{ auth()->user()->name }}</span>
                    <span class="block truncate text-xs text-[#899389]">{{ $userRoleLabel }}</span>
                </span>
                <svg class="hidden h-4 w-4 text-[#899389] sm:block" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
            </button>

            <div x-cloak x-show="open" x-transition.origin.top.right class="absolute right-0 mt-2 w-52 rounded-xl border border-[#e5e8df] bg-white py-2 shadow-lg">
                <a href="{{ $profileUrl }}" class="block px-4 py-2.5 text-sm text-[#526157] transition hover:bg-[#f4f6f1]">Profil Saya</a>
                <div class="my-1 border-t border-[#edf0e9]"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2 px-4 py-2.5 text-left text-sm text-rose-500 transition hover:bg-[#f8f9f6]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
