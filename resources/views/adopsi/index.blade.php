<x-app-layout>
    <main class="mx-auto max-w-6xl px-5 py-8 sm:px-8 sm:py-12">
        <p class="text-xs font-bold uppercase tracking-[.16em] text-[#d77d55]">Aktivitas akun</p>
        <h1 class="mt-2 font-serif text-3xl font-semibold text-[#263a2f] sm:text-4xl">Pengajuan saya</h1>
        <p class="mt-2 text-sm leading-6 text-[#788176]">Lihat status pengajuan adopsi gratis atau pembelian hewan.</p>

        <div class="mt-6 grid gap-4">
            @forelse ($adopsis as $adopsi)
                <article class="rounded-2xl border border-[#e6e8df] bg-white p-5 shadow-sm sm:flex sm:items-center sm:justify-between sm:gap-6">
                    <div class="flex min-w-0 items-center gap-4">
                        <img src="{{ $adopsi->hewan->foto_src }}" alt="Foto {{ $adopsi->hewan->nama }}" class="h-20 w-20 shrink-0 rounded-xl object-cover">
                        <div class="min-w-0">
                            <a href="{{ route('hewan.show', $adopsi->hewan) }}" class="font-semibold text-[#314638] hover:underline">{{ $adopsi->hewan->nama }}</a>
                            <p class="mt-1 text-sm text-[#788176]">{{ $adopsi->hewan->tipe_iklan === \App\Models\Hewan::BERBAYAR ? 'Pengajuan pembelian' : 'Pengajuan adopsi gratis' }}</p>
                            <p class="mt-1 text-xs text-[#899389]">Dikirim {{ $adopsi->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-wrap items-center gap-3 sm:mt-0">
                        <span class="rounded-full px-3 py-1.5 text-xs font-bold {{ $adopsi->status === \App\Models\Adopsi::MENUNGGU ? 'bg-amber-50 text-amber-800' : ($adopsi->status === \App\Models\Adopsi::DISETUJUI ? 'bg-emerald-50 text-emerald-800' : 'bg-rose-50 text-rose-800') }}">
                            {{ $adopsi->status === \App\Models\Adopsi::MENUNGGU ? 'Menunggu' : ($adopsi->status === \App\Models\Adopsi::DISETUJUI ? 'Diterima' : ($adopsi->status === \App\Models\Adopsi::DITOLAK ? 'Ditolak' : 'Dibatalkan')) }}
                        </span>
                        @if ($adopsi->status === \App\Models\Adopsi::MENUNGGU)
                            <form method="POST" action="{{ route('adopsi.destroy', $adopsi) }}" onsubmit="return confirm('Batalkan pengajuan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-[#e3e7df] px-3 py-2 text-xs font-semibold text-[#68766b] hover:bg-[#f7f8f4]">Batalkan</button>
                            </form>
                        @elseif ($adopsi->status === \App\Models\Adopsi::DISETUJUI)
                            <p class="w-full text-xs text-[#68766b] sm:w-auto">Pemilik akan menghubungi Anda melalui WhatsApp.</p>
                        @elseif ($adopsi->catatan_admin)
                            <p class="w-full text-xs text-[#68766b] sm:w-auto">{{ $adopsi->catatan_admin }}</p>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-[#d8dfd4] bg-white px-6 py-14 text-center">
                    <h2 class="font-serif text-2xl font-semibold text-[#314638]">Belum ada pengajuan</h2>
                    <p class="mt-2 text-sm text-[#788176]">Pilih hewan di katalog untuk mengirim pengajuan kepada pemiliknya.</p>
                    <a href="{{ route('hewan.index') }}" class="mt-5 inline-flex rounded-xl bg-[#365b45] px-5 py-3 text-sm font-semibold text-white hover:bg-[#294936]">Jelajahi katalog</a>
                </div>
            @endforelse
        </div>

        @if ($adopsis->hasPages())
            <div class="mt-6">{{ $adopsis->links() }}</div>
        @endif
    </main>
</x-app-layout>
