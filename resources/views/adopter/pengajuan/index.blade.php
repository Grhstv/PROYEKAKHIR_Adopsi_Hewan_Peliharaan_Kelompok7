<x-app-layout>
    <main class="mx-auto max-w-6xl px-5 py-8 sm:px-8 sm:py-12">
        <p class="text-xs font-bold uppercase tracking-[.16em] text-[#d77d55]">Untuk pemilik</p>
        <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="font-serif text-3xl font-semibold text-[#263a2f] sm:text-4xl">Pengajuan Adopsi</h1>
                <p class="mt-2 text-sm leading-6 text-[#788176]">Tinjau dan kelola pengajuan yang masuk untuk hewan milik Anda.</p>
            </div>
            <form method="GET" action="{{ route('pemilik.pengajuan.index') }}" class="flex items-center gap-2">
                <label for="status" class="sr-only">Filter status</label>
                <select id="status" name="status" class="rounded-xl border-[#e3e7df] text-sm text-[#526055] focus:border-[#78977a] focus:ring-[#78977a]">
                    <option value="">Semua status</option>
                    <option value="menunggu" @selected($status === 'menunggu')>Menunggu</option>
                    <option value="disetujui" @selected($status === 'disetujui')>Diterima</option>
                    <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
                </select>
                <button class="rounded-xl bg-[#365b45] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#294936]">Filter</button>
            </form>
        </div>

        <div class="mt-6 grid gap-4">
            @forelse ($adopsis as $adopsi)
                <a href="{{ route('pemilik.pengajuan.show', $adopsi) }}" class="group rounded-2xl border border-[#e6e8df] bg-white p-5 shadow-sm transition hover:border-[#c7d4c3] hover:shadow-md sm:flex sm:items-center sm:justify-between sm:gap-6">
                    <div class="flex min-w-0 items-center gap-4">
                        <img src="{{ $adopsi->hewan->foto_src }}" alt="Foto {{ $adopsi->hewan->nama }}" class="h-20 w-20 shrink-0 rounded-xl object-cover">
                        <div class="min-w-0">
                            <p class="font-semibold text-[#314638] group-hover:text-[#52735c]">{{ $adopsi->nama_lengkap ?: $adopsi->user->name }}</p>
                            <p class="mt-1 text-sm text-[#68766b]">{{ $adopsi->hewan->nama }} · {{ $adopsi->hewan->tipe_iklan === \App\Models\Hewan::BERBAYAR ? 'Pembelian' : 'Adopsi gratis' }}</p>
                            <p class="mt-1 text-xs text-[#899389]">Diajukan {{ $adopsi->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center justify-between gap-3 sm:mt-0">
                        <span class="rounded-full px-3 py-1.5 text-xs font-bold {{ $adopsi->status === \App\Models\Adopsi::MENUNGGU ? 'bg-amber-50 text-amber-800' : ($adopsi->status === \App\Models\Adopsi::DISETUJUI ? 'bg-emerald-50 text-emerald-800' : 'bg-rose-50 text-rose-800') }}">
                            {{ $adopsi->status === \App\Models\Adopsi::MENUNGGU ? 'Menunggu' : ($adopsi->status === \App\Models\Adopsi::DISETUJUI ? 'Diterima' : 'Ditolak') }}
                        </span>
                        <span class="text-sm font-semibold text-[#52735c]">Lihat detail →</span>
                    </div>
                </a>
            @empty
                <div class="rounded-2xl border border-dashed border-[#d8dfd4] bg-white px-6 py-14 text-center">
                    <h2 class="font-serif text-2xl font-semibold text-[#314638]">Belum ada pengajuan masuk</h2>
                    <p class="mt-2 text-sm text-[#788176]">Pengajuan dari calon adopter atau pembeli akan muncul di halaman ini.</p>
                </div>
            @endforelse
        </div>

        @if ($adopsis->hasPages())
            <div class="mt-6">{{ $adopsis->links() }}</div>
        @endif
    </main>
</x-app-layout>
