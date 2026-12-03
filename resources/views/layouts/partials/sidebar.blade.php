<div x-cloak x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-[#263a2f]/40 lg:hidden"></div>

<aside id="dashboard-sidebar" x-cloak :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-[#e5e8df] bg-[#fbfaf7] text-[#263a2f] shadow-sm transition-transform duration-300 lg:translate-x-0">
    <div class="flex h-20 shrink-0 items-center gap-3 border-b border-[#e5e8df] px-5">
        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#365b45] text-white">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="7.5" cy="8" r="1.75"/><circle cx="16.5" cy="8" r="1.75"/><circle cx="5" cy="13" r="1.75"/><circle cx="19" cy="13" r="1.75"/><path d="M12 12.5c-2.7 0-5.5 3.2-5.5 5.4 0 1.4 1.1 2.3 2.5 2.3.9 0 1.9-.5 3-.5s2.1.5 3 .5c1.4 0 2.5-.9 2.5-2.3 0-2.2-2.8-5.4-5.5-5.4Z"/>
            </svg>
        </span>
        <span class="min-w-0">
            <span class="block truncate text-base font-bold tracking-wide">{{ config('app.name', 'PetHaven') }}</span>
            <span class="block text-xs text-[#788176]">Sistem Adopsi Hewan</span>
        </span>
        <button type="button" @click="sidebarOpen = false" class="ml-auto grid h-9 w-9 shrink-0 place-items-center rounded-lg text-[#68766b] hover:bg-[#f0f3ed] lg:hidden" aria-label="Tutup menu">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 6-12 12M6 6l12 12"/></svg>
        </button>
    </div>

    <div class="mx-4 my-4 flex min-w-0 items-center gap-3 rounded-xl bg-[#f0f3ed] p-3">
        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#edf3e9] text-sm font-bold text-[#365b45]">{{ $userInitial }}</span>
        <span class="min-w-0 flex-1">
            <span class="block truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</span>
            <span class="mt-1 inline-block rounded-full bg-amber-400 px-2.5 py-0.5 text-[11px] font-bold text-slate-900">{{ $userRoleLabel }}</span>
        </span>
    </div>
    <div class="mx-4 border-b border-[#e5e8df]"></div>

    <nav aria-label="Navigasi dashboard" class="flex-1 space-y-1 overflow-y-auto px-3 pb-4">
        <p class="mb-2 mt-4 px-4 text-[11px] font-semibold uppercase tracking-wider text-[#899389]">Menu Utama</p>
        <a href="{{ route('dashboard') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('dashboard') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
            Dashboard
        </a>
        <a href="{{ route('home') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('home') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 10 9-7 9 7"/><path d="M5 9v11h14V9M9 20v-6h6v6"/></svg>
            Beranda
        </a>
        <a href="{{ route('chat.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('chat.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/></svg>
            Pesan
        </a>
        <a href="{{ route('syarat-ketentuan.show') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('syarat-ketentuan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
            Syarat &amp; Ketentuan
        </a>

        @can('mengajukan adopsi')
            @cannot('lihat dashboard admin')
                <a href="{{ route('hewan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('hewan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/></svg>
                    Cari Sahabat
                </a>
            @endcannot
            <a href="{{ route('adopsi.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('adopsi.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                Adopsi Saya
            </a>
            <a href="{{ route('favorites.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('favorites.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/></svg>
                Favorit
            </a>
            @unless (auth()->user()->hasRole('rescuer'))
                <a href="{{ route('rescuer.apply') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('rescuer.apply') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    Daftar jadi Rescuer
                </a>
            @endunless
        @endcan

        @if (auth()->user()->hasRole('rescuer'))
            <a href="{{ route('rescuer.pets.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('rescuer.pets.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v18M3 12h18"/><circle cx="12" cy="12" r="9"/></svg>
                Ruang Rescuer
            </a>
            <a href="{{ route('rescuer.adoptions.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('rescuer.adoptions.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                Pengajuan
            </a>
        @endif

        @can('mendaftar program ambassador')
            @if (auth()->user()->hasRole('pet_ambassador'))
                <a href="{{ route('ambassador.show') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('ambassador.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3l-5.6 2.9 1.1-6.2L3 9.6l6.2-.9L12 3Z"/></svg>
                    Pet Ambassador
                </a>
            @else
                <a href="{{ route('ambassador.apply') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('ambassador.apply') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    Jadi Ambassador
                </a>
            @endif
        @endcan

        @canany(['kelola hewan', 'kelola kategori', 'kelola pengajuan adopsi', 'kelola pengguna', 'verifikasi rescuer', 'kelola pengumuman', 'kelola syarat dan ketentuan'])
            <p class="mb-2 mt-6 px-4 text-[11px] font-semibold uppercase tracking-wider text-[#899389]">Manajemen Data</p>
        @endcanany

        @can('kelola hewan')
            <a href="{{ route('admin.hewan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.hewan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20c4 0 7-2.3 7-5.5 0-1.9-1.3-3.5-3.3-4.6a3.5 3.5 0 1 0-7.4 0C6.3 11 5 12.6 5 14.5 5 17.7 8 20 12 20Z"/><circle cx="5" cy="7" r="1.5"/><circle cx="19" cy="7" r="1.5"/></svg>
                Kelola Hewan
            </a>
        @endcan
        @can('kelola kategori')
            <a href="{{ route('admin.kategori.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.kategori.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.6 13.4 11 3.8H4v7l9.6 9.6a2 2 0 0 0 2.8 0l4.2-4.2a2 2 0 0 0 0-2.8Z"/><circle cx="7.5" cy="7.5" r=".5"/></svg>
                Kategori
            </a>
        @endcan
        @can('kelola pengajuan adopsi')
            <a href="{{ route('admin.adopsi.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.adopsi.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                Pengajuan Adopsi
                <span aria-label="{{ $pendingAdoptionCount }} pengajuan menunggu verifikasi" class="ml-auto min-w-6 rounded-full bg-rose-500 px-2 py-0.5 text-center text-xs font-bold text-white">{{ $pendingAdoptionCount }}</span>
            </a>
            <a href="{{ route('admin.adoption-disputes.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.adoption-disputes.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                Sengketa Biaya
            </a>
        @endcan
        @can('kelola pengguna')
            <a href="{{ route('admin.pengguna.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.pengguna.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></svg>
                Pengguna
            </a>
        @endcan
        @can('verifikasi rescuer')
            <a href="{{ route('admin.rescuers.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.rescuers.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                Verifikasi Rescuer
            </a>
        @endcan
        @can('kelola pengumuman')
            <a href="{{ route('admin.announcements.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.announcements.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                Pengumuman
            </a>
        @endcan
        @can('kelola syarat dan ketentuan')
            <a href="{{ route('admin.syarat-ketentuan.edit') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.syarat-ketentuan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                Syarat &amp; Ketentuan
            </a>
        @endcan

        @canany(['kelola pengajuan adopsi', 'melihat riwayat adopsi sendiri'])
            <p class="mb-2 mt-6 px-4 text-[11px] font-semibold uppercase tracking-wider text-[#899389]">Laporan</p>
        @endcanany
        @can('kelola pengajuan adopsi')
            <a href="{{ route('admin.laporan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.laporan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                Laporan Admin
            </a>
        @endcan
        @can('melihat riwayat adopsi sendiri')
            <a href="{{ route('laporan.customer') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('laporan.customer') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                Laporan Saya
            </a>
        @endcan
    </nav>

    <div class="mt-auto border-t border-[#e5e8df] p-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium text-[#68766b] transition hover:bg-[#f0f3ed] hover:text-[#365b45]">
                <svg class="h-5 w-5 text-[#d77d55]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/></svg>
                Keluar
            </button>
        </form>
    </div>
</aside>
