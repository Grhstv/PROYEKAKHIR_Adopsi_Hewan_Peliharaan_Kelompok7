<x-app-layout>
    <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8 sm:py-12">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.16em] text-[#d77d55]">Ruang penjual</p>
                <h1 class="mt-2 font-serif text-3xl font-semibold text-[#263a2f] sm:text-4xl">Iklan hewan saya</h1>
                <p class="mt-2 text-sm text-[#68766b]">Iklan aktif tampil di katalog dan pengajuan akan dikirim langsung ke akunmu.</p>
            </div>
            <a href="{{ route('penjual.hewan.create') }}" class="inline-flex justify-center rounded-xl bg-[#365b45] px-5 py-3 text-sm font-semibold text-white hover:bg-[#294936]">Pasang iklan</a>
        </div>

        <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($hewans as $hewan)
                <article class="overflow-hidden rounded-2xl border border-[#e7e9e1] bg-white shadow-sm">
                    <a href="{{ route('hewan.show', $hewan) }}" aria-label="Lihat detail {{ $hewan->nama }}">
                        <img src="{{ $hewan->foto_src }}" alt="Foto {{ $hewan->nama }}" class="h-56 w-full object-cover" loading="lazy">
                    </a>
                    <div class="space-y-3 p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs text-[#899389]">{{ $hewan->kategori->nama }} · {{ $hewan->lokasi }}</p>
                                <h2 class="mt-1 font-serif text-2xl font-semibold text-[#2c4033]">{{ $hewan->nama }}</h2>
                            </div>
                            <span class="rounded-full bg-[#edf4eb] px-3 py-1 text-xs font-semibold text-[#42654a]">{{ $hewan->status === \App\Models\Hewan::TERSEDIA ? 'Tersedia' : 'Sudah diadopsi' }}</span>
                        </div>
                        <p class="text-sm font-bold text-[#42654a]">{{ $hewan->tipe_iklan === \App\Models\Hewan::BERBAYAR ? 'Rp '.number_format((int) $hewan->harga, 0, ',', '.') : 'Gratis' }}</p>
                        <p class="text-sm text-[#788176]">{{ $hewan->adopsis_count }} pengajuan tercatat</p>
                        <div class="flex flex-wrap gap-2 border-t border-[#edf0e9] pt-3">
                            <a href="{{ route('hewan.show', $hewan) }}" class="rounded-lg border border-[#dfe5dc] px-3 py-2 text-sm font-semibold text-[#365b45]">Lihat iklan</a>
                            @if ($hewan->status === \App\Models\Hewan::TERSEDIA && $hewan->adopsis_count === 0)
                                <a href="{{ route('penjual.hewan.edit', $hewan) }}" class="rounded-lg border border-[#dfe5dc] px-3 py-2 text-sm font-semibold text-[#365b45]">Ubah</a>
                                <form method="POST" action="{{ route('penjual.hewan.destroy', $hewan) }}" onsubmit="return confirm('Hapus iklan ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-lg border border-[#eed7d1] px-3 py-2 text-sm font-semibold text-[#a24e3d]">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-[#d8dfd4] bg-white px-6 py-14 text-center">
                    <h2 class="font-serif text-2xl font-semibold text-[#314638]">Belum ada iklan milikmu</h2>
                    <p class="mt-2 text-sm text-[#788176]">Pasang foto dan informasi hewan untuk mulai menerima pengajuan.</p>
                    <a href="{{ route('penjual.hewan.create') }}" class="mt-5 inline-flex rounded-xl bg-[#365b45] px-5 py-3 text-sm font-semibold text-white">Buat iklan pertama</a>
                </div>
            @endforelse
        </div>
        <div class="mt-6">{{ $hewans->links() }}</div>
    </main>
</x-app-layout>
