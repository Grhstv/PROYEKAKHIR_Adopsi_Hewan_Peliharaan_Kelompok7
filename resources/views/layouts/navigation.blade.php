<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-[#e7e9e1] bg-[#fbfaf7]/95 backdrop-blur">
    <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
        <div class="flex h-[4.5rem] items-center justify-between">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5" aria-label="PetHaven, beranda">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#365b45] text-white"><x-paw-mark class="h-6 w-6" /></span>
                <span class="font-serif text-2xl font-semibold tracking-tight text-[#2d4937]">{{ config('app.name', 'PetHaven') }}</span>
            </a>

            <div class="hidden items-center gap-8 md:flex">
                <a href="{{ route('home') }}" class="text-sm font-semibold {{ request()->routeIs('home') ? 'text-[#365b45]' : 'text-[#778176] hover:text-[#365b45]' }}">Beranda</a>
                <a href="{{ route('hewan.index') }}" class="text-sm font-semibold {{ request()->routeIs('hewan.*') ? 'text-[#365b45]' : 'text-[#778176] hover:text-[#365b45]' }}">Cari sahabat</a>
                @auth
                    @can('melihat riwayat adopsi sendiri')
                        @if ($hasAdoptionApplications)
                            <a href="{{ route('adopsi.index') }}" class="text-sm font-semibold {{ request()->routeIs('adopsi.*') ? 'text-[#365b45]' : 'text-[#778176] hover:text-[#365b45]' }}">Riwayat beli/adopsi</a>
                        @endif
                    @endcan
                    @can('mengajukan jadi penjual')
                        @unless (Auth::user()->hasRole('penjual'))
                            <a href="{{ route('penjual.permohonan.index') }}" class="text-sm font-semibold {{ request()->routeIs('penjual.permohonan.*') ? 'text-[#365b45]' : 'text-[#778176] hover:text-[#365b45]' }}">Daftar jadi penjual</a>
                        @endunless
                    @endcan
                    @can('menjual hewan')
                        <a href="{{ route('penjual.hewan.index') }}" class="text-sm font-semibold {{ request()->routeIs('penjual.hewan.*') ? 'text-[#365b45]' : 'text-[#778176] hover:text-[#365b45]' }}">Iklan saya</a>
                    @endcan
                    @can('melihat pengajuan masuk')
                        <a href="{{ route('pemilik.pengajuan.index') }}" class="text-sm font-semibold {{ request()->routeIs('pemilik.pengajuan.*') ? 'text-[#365b45]' : 'text-[#778176] hover:text-[#365b45]' }}">Pengajuan masuk</a>
                    @endcan
                    @can('kelola profil sendiri')
                        <a href="{{ route('adopter.profile.show') }}" class="text-sm font-semibold {{ request()->routeIs('adopter.profile.*') ? 'text-[#365b45]' : 'text-[#778176] hover:text-[#365b45]' }}">Profil adopter</a>
                    @endcan
                    @role('admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'text-[#365b45]' : 'text-[#778176] hover:text-[#365b45]' }}">Dashboard</a>
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center gap-1 text-sm font-semibold {{ request()->routeIs('admin.*') && ! request()->routeIs('admin.dashboard') ? 'text-[#365b45]' : 'text-[#778176] hover:text-[#365b45]' }}">Kelola
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('admin.hewan.index')">Hewan</x-dropdown-link>
                                <x-dropdown-link :href="route('admin.kategori.index')">Kategori</x-dropdown-link>
                                <x-dropdown-link :href="route('admin.adopter.index')">Adopter</x-dropdown-link>
                                <x-dropdown-link :href="route('admin.pengajuan.index')">Pengajuan adopsi</x-dropdown-link>
                                <x-dropdown-link :href="route('admin.pengajuan-penjual.index')">Verifikasi penjual</x-dropdown-link>
                                <x-dropdown-link :href="route('admin.penitipan.index')">Penitipan hewan</x-dropdown-link>
                                <x-dropdown-link :href="route('admin.evaluasi.index')">Evaluasi pascaadopsi</x-dropdown-link>
                                <x-dropdown-link :href="route('admin.syarat-ketentuan.edit')">Syarat &amp; ketentuan</x-dropdown-link>
                                <x-dropdown-link :href="route('admin.laporan.index')">Laporan</x-dropdown-link>
                                <x-dropdown-link :href="route('admin.aktivitas.index')">Riwayat aktivitas</x-dropdown-link>
                                <x-dropdown-link :href="route('admin.pengaturan.index')">Pengaturan sistem</x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    @endrole
                    <a href="{{ route('syarat-ketentuan.show') }}" class="text-sm font-semibold {{ request()->routeIs('syarat-ketentuan.*') ? 'text-[#365b45]' : 'text-[#778176] hover:text-[#365b45]' }}">Syarat &amp; Ketentuan</a>
                @endauth
                @guest
                    <a href="{{ route('syarat-ketentuan.show') }}" class="text-sm font-semibold {{ request()->routeIs('syarat-ketentuan.*') ? 'text-[#365b45]' : 'text-[#778176] hover:text-[#365b45]' }}">Syarat &amp; Ketentuan</a>
                @endguest
            </div>

            <div class="hidden items-center gap-3 md:flex">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2 rounded-xl border border-[#e3e7df] bg-white px-4 py-2.5 text-sm font-semibold text-[#405447] transition hover:border-[#b8c9b6] focus:outline-none focus:ring-2 focus:ring-[#52735c]">
                                <span class="grid h-6 w-6 place-items-center rounded-full bg-[#edf3e9] text-xs text-[#365b45]">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                                <span class="max-w-28 truncate">{{ Auth::user()->name }}</span>
                                <svg class="h-4 w-4 text-[#899389]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('dashboard')">Dashboard</x-dropdown-link>
                            <x-dropdown-link :href="route('notifikasi.index')">Notifikasi @if (Auth::user()->unreadNotifications()->count()) ({{ Auth::user()->unreadNotifications()->count() }}) @endif</x-dropdown-link>
                            <x-dropdown-link :href="route('profile.edit')">Akun</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Keluar</x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-[#607065] transition hover:text-[#2f4d3a]">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-[#365b45] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#294936] focus:outline-none focus:ring-2 focus:ring-[#365b45] focus:ring-offset-2">Mulai adopsi</a>
                @endauth
            </div>

            <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-controls="mobile-menu" class="grid h-10 w-10 place-items-center rounded-xl border border-[#e3e7df] text-[#365b45] md:hidden">
                <span class="sr-only">Buka menu</span>
                <svg x-show="!open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-show="open" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" x-show="open" x-cloak x-transition class="border-t border-[#e7e9e1] bg-[#fbfaf7] px-5 pb-5 pt-3 md:hidden">
        <div class="space-y-1">
            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#365b45]">Beranda</a>
            <a href="{{ route('hewan.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Cari sahabat</a>
            @auth
                @can('melihat riwayat adopsi sendiri')
                    @if ($hasAdoptionApplications)
                        <a href="{{ route('adopsi.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Riwayat beli/adopsi</a>
                    @endif
                @endcan
                @can('mengajukan jadi penjual')
                    @unless (Auth::user()->hasRole('penjual'))
                        <a href="{{ route('penjual.permohonan.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Daftar jadi penjual</a>
                    @endunless
                @endcan
                @can('menjual hewan')
                    <a href="{{ route('penjual.hewan.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Iklan saya</a>
                @endcan
                @can('melihat pengajuan masuk')
                    <a href="{{ route('pemilik.pengajuan.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Pengajuan masuk</a>
                @endcan
                @can('kelola profil sendiri')
                    <a href="{{ route('adopter.profile.show') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Profil adopter</a>
                @endcan
                @role('admin')
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Dashboard admin</a>
                    <a href="{{ route('admin.hewan.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Manajemen hewan</a>
                    <a href="{{ route('admin.kategori.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Manajemen kategori</a>
                    <a href="{{ route('admin.adopter.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Manajemen adopter</a>
                    <a href="{{ route('admin.pengajuan.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Pengajuan adopsi</a>
                    <a href="{{ route('admin.pengajuan-penjual.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Verifikasi penjual</a>
                    <a href="{{ route('admin.penitipan.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Penitipan hewan</a>
                    <a href="{{ route('admin.evaluasi.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Evaluasi pascaadopsi</a>
                    <a href="{{ route('admin.syarat-ketentuan.edit') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Syarat &amp; ketentuan (kelola)</a>
                    <a href="{{ route('admin.laporan.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Laporan keseluruhan</a>
                    <a href="{{ route('admin.aktivitas.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Riwayat aktivitas</a>
                    <a href="{{ route('admin.pengaturan.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Pengaturan sistem</a>
                @endrole
                <a href="{{ route('syarat-ketentuan.show') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Syarat &amp; Ketentuan</a>
                <div class="mt-3 border-t border-[#e7e9e1] pt-3">
                    <p class="px-3 text-sm font-semibold text-[#33483a]">{{ Auth::user()->name }}</p>
                    <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2.5 text-sm text-[#68766b] hover:bg-[#f0f3ed]">Dashboard</a>
                    <a href="{{ route('notifikasi.index') }}" class="block rounded-lg px-3 py-2.5 text-sm text-[#68766b] hover:bg-[#f0f3ed]">Notifikasi</a>
                    <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2.5 text-sm text-[#68766b] hover:bg-[#f0f3ed]">Akun</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-lg px-3 py-2.5 text-left text-sm text-[#68766b] hover:bg-[#f0f3ed]">Keluar</button>
                    </form>
                </div>
            @else
                <a href="{{ route('syarat-ketentuan.show') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-[#68766b] hover:bg-[#f0f3ed]">Syarat &amp; Ketentuan</a>
                <div class="mt-3 grid grid-cols-2 gap-3 border-t border-[#e7e9e1] pt-4">
                    <a href="{{ route('login') }}" class="rounded-xl border border-[#dfe5dc] px-4 py-2.5 text-center text-sm font-semibold text-[#365b45]">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-[#365b45] px-4 py-2.5 text-center text-sm font-semibold text-white">Daftar</a>
                </div>
            @endauth
        </div>
    </div>
</nav>
