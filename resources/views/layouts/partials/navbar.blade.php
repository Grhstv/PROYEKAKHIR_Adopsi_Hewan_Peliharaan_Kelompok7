<header class="sticky top-0 z-20 flex h-20 items-center justify-between gap-4 border-b border-[#e5e8df] bg-white px-4 sm:px-6">
    <div class="flex min-w-0 items-center gap-3">
        <button type="button" @click="sidebarOpen = true" aria-controls="dashboard-sidebar" :aria-expanded="sidebarOpen.toString()" class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-[#e3e7df] text-[#365b45] transition hover:bg-[#f0f3ed] lg:hidden">
            <span class="sr-only">Buka navigasi</span>
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>

        <div class="min-w-0">
            @hasSection('page_title')
                <h1 class="truncate text-lg font-bold text-[#263a2f]">@yield('page_title', 'Dashboard Admin')</h1>
                <p class="hidden truncate text-xs text-[#788176] sm:block">@yield('page_subtitle', 'Sistem Adopsi Hewan Peliharaan')</p>
            @else
                @if ($headerSlot)
                    <div class="truncate text-lg font-bold text-[#263a2f]">{{ $headerSlot }}</div>
                @else
                    <h1 class="truncate text-lg font-bold text-[#263a2f]">Dashboard Admin</h1>
                    <p class="hidden truncate text-xs text-[#788176] sm:block">Sistem Adopsi Hewan Peliharaan</p>
                @endif
            @endif
        </div>
    </div>

    <div class="flex shrink-0 items-center gap-3 sm:gap-6">
        <div
            x-data="{
                now: new Date(),
                time() {
                    return new Intl.DateTimeFormat('id-ID', {
                        timeZone: 'Asia/Jakarta',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hourCycle: 'h23'
                    }).format(this.now).replace(/:/g, '.');
                },
                date() {
                    return new Intl.DateTimeFormat('id-ID', {
                        timeZone: 'Asia/Jakarta',
                        weekday: 'long',
                        day: '2-digit',
                        month: 'long',
                        year: 'numeric'
                    }).format(this.now);
                }
            }"
            x-init="setInterval(() => now = new Date(), 1000)"
            class="hidden text-right sm:block"
        >
            <p class="text-xs font-semibold tabular-nums text-[#405447]" x-text="time()"></p>
            <p class="text-xs capitalize text-[#788176]" x-text="date()"></p>
        </div>

        <div x-data="{ open: false }" @click.outside="open = false" class="relative">
            <button type="button" @click="open = !open" :aria-expanded="open.toString()" class="flex items-center gap-2 rounded-xl p-1.5 transition hover:bg-[#f0f3ed] sm:gap-3 sm:px-2">
                <span class="grid h-9 w-9 place-items-center rounded-full bg-[#365b45] text-sm font-bold text-white">{{ $userInitial }}</span>
                <span class="hidden min-w-0 text-left sm:block">
                    <span class="block max-w-36 truncate text-sm font-semibold text-[#405447]">{{ auth()->user()->name }}</span>
                    <span class="block text-xs text-[#788176]">{{ $userRoleLabel }}</span>
                </span>
                <svg class="hidden h-4 w-4 text-[#899389] sm:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </button>

            <div x-cloak x-show="open" x-transition class="absolute right-0 mt-2 w-44 rounded-xl border border-[#e5e8df] bg-white py-2 shadow-lg">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-[#68766b] transition hover:bg-[#f0f3ed] hover:text-[#365b45]">Profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm text-[#d77d55] transition hover:bg-[#f0f3ed]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
