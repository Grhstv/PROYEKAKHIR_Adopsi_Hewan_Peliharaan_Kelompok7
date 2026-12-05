<div x-cloak x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-[#263a2f]/50 md:hidden"></div>

<aside id="dashboard-sidebar" x-cloak :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 flex h-screen min-h-0 w-72 max-w-[85vw] shrink-0 flex-col border-r border-[#e5e8df] bg-[#fbfaf7] text-[#263a2f] shadow-xl transition-transform duration-300 md:w-56 md:translate-x-0 md:shadow-none lg:w-64">
    <div class="flex h-20 shrink-0 items-center gap-3 border-b border-[#e5e8df] px-5">
        <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#365b45] text-white">
            @if (auth()->user()->hasRole('admin'))
                <x-application-logo class="h-6 w-6 fill-white" />
            @else
                <x-paw-mark class="h-6 w-6" />
            @endif
        </span>
        <span class="min-w-0">
            <span class="block truncate text-base font-bold tracking-wide">{{ config('app.name', 'PetHaven') }}</span>
            <span class="block text-xs text-[#788176]">Sistem Adopsi Hewan</span>
        </span>
        <button type="button" @click="sidebarOpen = false" class="ml-auto grid h-9 w-9 shrink-0 place-items-center rounded-lg text-[#68766b] hover:bg-[#f0f3ed] md:hidden" aria-label="Tutup menu">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 6-12 12M6 6l12 12"/></svg>
        </button>
    </div>

    <div class="mx-4 my-4 flex min-w-0 shrink-0 items-center gap-3 rounded-xl bg-[#edf3e9] p-3">
        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#dce9d7] text-sm font-bold text-[#365b45]">{{ $userInitial }}</span>
        <span class="min-w-0 flex-1">
            <span class="block truncate text-sm font-semibold text-[#33483a]">{{ auth()->user()->name }}</span>
            <span class="mt-1 inline-block rounded-full bg-amber-400 px-2.5 py-0.5 text-[11px] font-bold text-slate-900">{{ $userRoleLabel }}</span>
        </span>
    </div>
    <div class="mx-4 shrink-0 border-b border-[#e5e8df]"></div>

    <nav aria-label="Navigasi dashboard" class="{{ auth()->user()->hasRole('admin') ? 'sidebar-nav-scroll' : '' }} min-h-0 flex-1 {{ auth()->user()->hasRole('admin') ? 'space-y-0.5' : 'space-y-1' }} overflow-y-auto overscroll-contain px-3 pb-4">
        @if (auth()->user()->hasRole('admin'))
            <p class="mb-1 mt-4 px-4 text-[11px] font-semibold uppercase tracking-wider text-[#899389]">Menu Utama</p>
            <a href="{{ route('admin.dashboard') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                <x-admin-menu-icon name="dashboard" />
                <span>Dashboard Admin</span>
            </a>

            <p class="mb-1 mt-5 px-4 text-[11px] font-semibold uppercase tracking-wider text-[#899389]">Manajemen Adopsi</p>
            @can('kelola pengajuan adopsi')
                <a href="{{ route('admin.adopsi.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.adopsi.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <x-admin-menu-icon name="adoptions" />
                    <span>Pengajuan Adopsi</span>
                    <span aria-label="{{ $pendingAdoptionCount }} pengajuan menunggu verifikasi" class="ml-auto min-w-6 rounded-full bg-rose-500 px-2 py-0.5 text-center text-xs font-bold text-white">{{ $pendingAdoptionCount }}</span>
                </a>
                <a href="{{ route('admin.adoption-disputes.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.adoption-disputes.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <x-admin-menu-icon name="disputes" />
                    <span>Sengketa Biaya</span>
                </a>
            @endcan
            @can('lihat laporan')
                <a href="{{ route('admin.laporan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.laporan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <x-admin-menu-icon name="reports" />
                    <span>Laporan Adopsi</span>
                </a>
            @endcan

            <p class="mb-1 mt-5 px-4 text-[11px] font-semibold uppercase tracking-wider text-[#899389]">Manajemen Hewan</p>
            @can('kelola hewan')
                <a href="{{ route('admin.hewan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.hewan.*') && request('moderasi') !== 'pending_review' ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <x-admin-menu-icon name="animals" />
                    <span>Kelola Hewan</span>
                </a>
            @endcan
            @can('kelola kategori')
                <a href="{{ route('admin.kategori.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.kategori.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <x-admin-menu-icon name="categories" />
                    <span>Kategori Hewan</span>
                </a>
            @endcan

            <p class="mb-1 mt-5 px-4 text-[11px] font-semibold uppercase tracking-wider text-[#899389]">Manajemen Pengguna</p>
            @can('kelola pengguna')
                <a href="{{ route('admin.pengguna.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.pengguna.*') && request('role') !== 'rescuer' ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <x-admin-menu-icon name="users" />
                    <span>Pengguna</span>
                </a>
            @endcan
            @can('kelola petugas')
                <a href="{{ route('admin.petugas.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.petugas.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <x-admin-menu-icon name="staff" />
                    <span>Petugas</span>
                </a>
            @endcan
            @can('lihat detail adopter')
                <a href="{{ route('admin.adopter.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.adopter.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <x-admin-menu-icon name="adopters" />
                    <span>Adopter</span>
                </a>
            @endcan

            <p class="mb-1 mt-5 px-4 text-[11px] font-semibold uppercase tracking-wider text-[#899389]">Manajemen Rescuer</p>
            @can('verifikasi rescuer')
                <a href="{{ route('admin.rescuers.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.rescuers.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <x-admin-menu-icon name="rescuers" />
                    <span>Verifikasi Pendaftaran Rescuer</span>
                </a>
            @endcan
            @can('kelola hewan')
                <a href="{{ route('admin.hewan.index', ['moderasi' => 'pending_review']) }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.hewan.index') && request('moderasi') === 'pending_review' ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <x-admin-menu-icon name="animals" />
                    <span>Verifikasi Hewan Rescuer</span>
                </a>
            @endcan
            @can('kelola pengguna')
                <a href="{{ route('admin.pengguna.index', ['role' => 'rescuer']) }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.pengguna.*') && request('role') === 'rescuer' ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <x-admin-menu-icon name="users" />
                    <span>Data Rescuer</span>
                </a>
            @endcan

            <p class="mb-1 mt-5 px-4 text-[11px] font-semibold uppercase tracking-wider text-[#899389]">Manajemen Sistem</p>
            @can('kelola syarat dan ketentuan')
                <a href="{{ route('admin.syarat-ketentuan.edit') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.syarat-ketentuan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <x-admin-menu-icon name="terms" />
                    <span>Syarat dan Ketentuan</span>
                </a>
            @endcan
            @can('kelola penitipan')
                <a href="{{ route('admin.penitipan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.penitipan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <x-admin-menu-icon name="boarding" />
                    <span>Manajemen Penitipan</span>
                </a>
            @endcan
            @can('kelola evaluasi')
                <a href="{{ route('admin.evaluasi.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.evaluasi.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <x-admin-menu-icon name="evaluations" />
                    <span>Evaluasi</span>
                </a>
            @endcan
            @can('kelola pengumuman')
                <a href="{{ route('admin.announcements.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.announcements.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <x-admin-menu-icon name="announcements" />
                    <span>Pengumuman</span>
                </a>
            @endcan
            @can('lihat aktivitas')
                <a href="{{ route('admin.aktivitas.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.aktivitas.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                    <x-admin-menu-icon name="activity" />
                    <span>Aktivitas</span>
                </a>
            @endcan
            <a href="{{ route('admin.pengaturan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2 text-sm transition {{ request()->routeIs('admin.pengaturan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">
                <x-admin-menu-icon name="settings" />
                <span>Pengaturan Sistem</span>
            </a>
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
        @elseif (auth()->user()->hasRole('rescuer'))
            <p class="mb-2 mt-4 px-4 text-[11px] font-semibold uppercase tracking-wider text-[#899389]">Menu Adopter</p>
            <a href="{{ route('dashboard') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('dashboard') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Dashboard</a>
            @can('mengajukan adopsi')
                <a href="{{ route('hewan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('hewan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Cari Sahabat</a>
                <a href="{{ route('favorites.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('favorites.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Hewan Favorit</a>
                <a href="{{ route('penitipan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('penitipan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Penitipan</a>
                <a href="{{ route('rescuer.apply') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('rescuer.apply') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Status Pendaftaran Rescuer</a>
            @endcan
            @can('melihat riwayat adopsi sendiri')
                <a href="{{ route('adopsi.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('adopsi.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Pengajuan Saya</a>
                <a href="{{ route('laporan.customer') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('laporan.customer') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Laporan Adopsi</a>
                <a href="{{ route('adopter.profile.show') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('adopter.profile.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Profil Adopter</a>
            @endcan
            <p class="mb-2 mt-5 px-4 text-[11px] font-semibold uppercase tracking-wider text-[#899389]">Ruang Rescuer</p>
            <a href="{{ route('rescuer.pets.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('rescuer.pets.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Hewan Saya</a>
            <a href="{{ route('rescuer.adoptions.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('rescuer.adoptions.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Pengajuan terhadap Hewan Saya</a>
        @elseif (auth()->user()->can('mengajukan adopsi'))
            <p class="mb-2 mt-4 px-4 text-[11px] font-semibold uppercase tracking-wider text-[#899389]">Menu Adopter</p>
            <a href="{{ route('dashboard') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('dashboard') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Dashboard</a>
            @can('mengajukan adopsi')
                <a href="{{ route('hewan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('hewan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Cari Sahabat</a>
                <a href="{{ route('favorites.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('favorites.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Hewan Favorit</a>
                <a href="{{ route('penitipan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('penitipan.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Penitipan</a>
                <a href="{{ route('rescuer.apply') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('rescuer.apply') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Daftar Rescuer</a>
            @endcan
            @can('melihat riwayat adopsi sendiri')
                <a href="{{ route('adopsi.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('adopsi.*') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Pengajuan Saya</a>
                <a href="{{ route('laporan.customer') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm transition {{ request()->routeIs('laporan.customer') ? 'bg-[#eaf0e7] font-semibold text-[#365b45]' : 'text-[#68766b] hover:bg-[#f0f3ed] hover:text-[#365b45]' }}">Laporan Adopsi</a>
            @endcan
        @endif
    </nav>

    <div class="mt-auto shrink-0 border-t border-[#e5e8df] p-4">
        <a href="{{ auth()->user()->hasAnyRole(['admin', 'petugas', 'rescuer']) ? route('profile.edit') : route('adopter.profile.show') }}" @click="sidebarOpen = false" class="mb-2 flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm text-[#68766b] transition hover:bg-[#f0f3ed] hover:text-[#365b45]">Profil Saya</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium text-[#68766b] transition hover:bg-[#f0f3ed] hover:text-[#365b45]">
                <svg class="h-5 w-5 text-[#d77d55]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/></svg>
                Keluar
            </button>
        </form>
    </div>
</aside>
