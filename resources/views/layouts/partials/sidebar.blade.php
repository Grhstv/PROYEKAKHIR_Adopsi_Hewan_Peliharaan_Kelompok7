<div x-cloak x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-[#263a2f]/50 lg:hidden"></div>

<aside id="dashboard-sidebar" x-cloak :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-[#e5e8df] bg-[#fbfaf7] text-[#263a2f] shadow-xl transition-transform duration-300 lg:translate-x-0">
    <div class="flex h-20 shrink-0 items-center gap-3 border-b border-[#e5e8df] px-5">
        <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#365b45] text-white">
            <x-paw-mark class="h-6 w-6" />
        </span>
        <span class="min-w-0">
            <span class="block truncate text-base font-bold tracking-wide">{{ config('app.name', 'PetHaven') }}</span>
            <span class="block text-xs text-[#788176]">Sistem Adopsi Hewan</span>
        </span>
        <button type="button" @click="sidebarOpen = false" class="ml-auto grid h-9 w-9 shrink-0 place-items-center rounded-lg text-[#68766b] hover:bg-[#f0f3ed] lg:hidden" aria-label="Tutup menu">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 6-12 12M6 6l12 12"/></svg>
        </button>
    </div>

    <div class="mx-4 my-4 flex min-w-0 items-center gap-3 rounded-xl bg-[#edf3e9] p-3">
        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#dce9d7] text-sm font-bold text-[#365b45]">{{ $userInitial }}</span>
        <span class="min-w-0 flex-1">
            <span class="block truncate text-sm font-semibold text-[#33483a]">{{ auth()->user()->name }}</span>
            <span class="mt-1 inline-block rounded-full bg-amber-400 px-2.5 py-0.5 text-[11px] font-bold text-slate-900">{{ $userRoleLabel }}</span>
        </span>
    </div>
    <div class="mx-4 border-b border-[#e5e8df]"></div>

    <nav aria-label="Navigasi dashboard" class="flex-1 space-y-1 overflow-y-auto px-3 pb-4">
        @if (auth()->user()->hasRole('admin'))
            <p class="mb-2 mt-4 px-4 text-[11px] font-semibold uppercase tracking-wider text-[#899389]">Menu Utama</p>
            <a href="{{ route('admin.dashboard') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                Dashboard Admin
            </a>

            <p class="mb-2 mt-6 px-4 text-[11px] font-semibold uppercase tracking-wider text-[#899389]">Manajemen Data</p>
            @can('kelola pengajuan adopsi')
                <a href="{{ route('admin.adopsi.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.adopsi.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    Pengajuan Adopsi
                    <span aria-label="{{ $pendingAdoptionCount }} pengajuan menunggu verifikasi" class="ml-auto min-w-6 rounded-full bg-rose-500 px-2 py-0.5 text-center text-xs font-bold text-white">{{ $pendingAdoptionCount }}</span>
                </a>
                <a href="{{ route('admin.adoption-disputes.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.adoption-disputes.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Sengketa Biaya</a>
            @endcan
            @can('kelola pengajuan penjual')
                <a href="{{ route('admin.pengajuan-penjual.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.pengajuan-penjual.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    Pendaftaran Penjual
                    <span aria-label="{{ $pendingSellerCount }} pendaftaran menunggu verifikasi" class="ml-auto min-w-6 rounded-full bg-rose-500 px-2 py-0.5 text-center text-xs font-bold text-white">{{ $pendingSellerCount }}</span>
                </a>
            @endcan
            @can('kelola hewan')
                <a href="{{ route('admin.hewan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.hewan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Kelola Hewan</a>
            @endcan
            @can('kelola kategori')
                <a href="{{ route('admin.kategori.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.kategori.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Kategori</a>
            @endcan
            @can('kelola pengguna')
                <a href="{{ route('admin.pengguna.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.pengguna.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Pengguna</a>
            @endcan
            @can('kelola petugas')
                <a href="{{ route('admin.petugas.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.petugas.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Petugas</a>
            @endcan
            @can('lihat detail adopter')
                <a href="{{ route('admin.adopter.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.adopter.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Adopter</a>
            @endcan
            @can('kelola penitipan')
                <a href="{{ route('admin.penitipan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.penitipan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Penitipan</a>
            @endcan
            @can('kelola evaluasi')
                <a href="{{ route('admin.evaluasi.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.evaluasi.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Evaluasi</a>
            @endcan
            @can('kelola pengumuman')
                <a href="{{ route('admin.announcements.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.announcements.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Pengumuman</a>
            @endcan
            @can('lihat laporan')
                <a href="{{ route('admin.laporan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.laporan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Laporan</a>
            @endcan
            @can('lihat aktivitas')
                <a href="{{ route('admin.aktivitas.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('admin.aktivitas.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Aktivitas</a>
            @endcan
        @elseif (auth()->user()->hasRole('petugas'))
            <p class="mb-2 mt-4 px-4 text-[11px] font-semibold uppercase tracking-wider text-[#899389]">Menu Petugas</p>
            <a href="{{ route('petugas.dashboard') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('petugas.dashboard') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Dashboard</a>
            <a href="{{ route('petugas.pengajuan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('petugas.pengajuan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Pengajuan Adopsi</a>
            <a href="{{ route('petugas.hewan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('petugas.hewan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Hewan</a>
            @can('lihat detail adopter')
                <a href="{{ route('petugas.adopter.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('petugas.adopter.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Adopter</a>
            @endcan
            @can('kelola penitipan')
                <a href="{{ route('petugas.penitipan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('petugas.penitipan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Penitipan</a>
            @endcan
            @can('kelola evaluasi')
                <a href="{{ route('petugas.evaluasi.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('petugas.evaluasi.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Evaluasi</a>
            @endcan
            @can('lihat laporan')
                <a href="{{ route('petugas.laporan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('petugas.laporan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Laporan</a>
            @endcan
            <a href="{{ route('petugas.riwayat.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('petugas.riwayat.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Riwayat</a>
        @else
            <p class="mb-2 mt-4 px-4 text-[11px] font-semibold uppercase tracking-wider text-[#899389]">Menu Penjual</p>
            <a href="{{ route('penjual.dashboard') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('penjual.dashboard') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Dashboard</a>
            <a href="{{ route('penjual.hewan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('penjual.hewan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Iklan Hewan</a>
            <a href="{{ route('pemilik.pengajuan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('pemilik.pengajuan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Pengajuan Adopsi</a>
            <a href="{{ route('penjual.permohonan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('penjual.permohonan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Status Penjual</a>
            @can('mengajukan adopsi')
                <a href="{{ route('hewan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm text-[#68766b] transition hover:bg-[#f0f3ed] hover:text-[#365b45]">Cari Sahabat</a>
            @endcan
        @endif
    </nav>

    <div class="mt-auto border-t border-[#e5e8df] p-4">
        <a href="{{ auth()->user()->hasAnyRole(['admin', 'petugas']) ? route('profile.edit') : route('adopter.profile.show') }}" @click="sidebarOpen = false" class="mb-2 flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm text-[#68766b] transition hover:bg-[#f0f3ed] hover:text-[#365b45]">Profil Saya</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium text-[#68766b] transition hover:bg-[#f0f3ed] hover:text-[#365b45]">
                <svg class="h-5 w-5 text-[#d77d55]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/></svg>
                Keluar
            </button>
        </form>
    </div>
</aside>
