<article class="group overflow-hidden rounded-2xl border border-[#e7e9e1] bg-white transition duration-300 hover:-translate-y-1 hover:border-[#c7d4c3] hover:shadow-[0_20px_45px_-28px_rgba(35,55,45,.38)]">
    <div class="relative overflow-hidden bg-[#edf1e9]">
        <a href="{{ route('hewan.show', $hewan) }}" aria-label="Lihat detail {{ $hewan->nama }}">
            @if ($hewan->foto_asli)
                <img src="{{ $hewan->foto_asli }}" alt="Foto {{ $hewan->nama }}" class="h-56 w-full object-cover transition duration-500 group-hover:scale-[1.03]" loading="lazy">
            @else
                <div class="grid h-56 w-full place-items-center bg-gradient-to-br from-[#eef2e9] via-[#f5f2e7] to-[#f6e8dd]" aria-label="Foto {{ $hewan->nama }} belum tersedia">
                    <span class="grid h-28 w-28 place-items-center rounded-full bg-white/70 text-[#52735c] shadow-sm">
                        <x-paw-mark class="h-14 w-14" />
                    </span>
                </div>
            @endif
        </a>
        <span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full border border-white/80 bg-white/95 px-3 py-1.5 text-xs font-semibold {{ $hewan->status === \App\Models\Hewan::TERSEDIA ? 'text-[#42654a]' : 'text-[#777f77]' }}">
            <span class="h-1.5 w-1.5 rounded-full {{ $hewan->status === \App\Models\Hewan::TERSEDIA ? 'bg-[#6d9a70]' : 'bg-[#a0a69e]' }}"></span>
            {{ $hewan->status === \App\Models\Hewan::TERSEDIA ? 'Tersedia' : 'Sudah diadopsi' }}
        </span>
        <div class="absolute bottom-4 left-1/2 flex -translate-x-1/2 items-center gap-2">
            @auth
                @if ($hewan->disukai_oleh_saya ?? false)
                    <form method="POST" action="{{ route('hewan.suka.destroy', $hewan) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" aria-label="Hapus {{ $hewan->nama }} dari favorit" class="grid h-11 w-11 place-items-center rounded-full bg-white text-rose-600 shadow-md transition hover:scale-105">
                            <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-8.5-5.3-8.5-12A4.5 4.5 0 0 1 12 6.2 4.5 4.5 0 0 1 20.5 9c0 6.7-8.5 12-8.5 12Z"/></svg>
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('hewan.suka.store', $hewan) }}">
                        @csrf
                        <button type="submit" aria-label="Sukai {{ $hewan->nama }}" class="grid h-11 w-11 place-items-center rounded-full bg-white text-[#526055] shadow-md transition hover:scale-105 hover:text-rose-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.8 8.7c0 5.4-8.8 11-8.8 11s-8.8-5.6-8.8-11A4.7 4.7 0 0 1 12 6.1a4.7 4.7 0 0 1 8.8 2.6Z"/></svg>
                        </button>
                    </form>
                @endif
            @elseif ($hewan->status === \App\Models\Hewan::TERSEDIA)
                <a href="{{ route('login') }}" aria-label="Masuk untuk menyukai {{ $hewan->nama }}" class="grid h-11 w-11 place-items-center rounded-full bg-white text-[#526055] shadow-md transition hover:scale-105 hover:text-rose-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.8 8.7c0 5.4-8.8 11-8.8 11s-8.8-5.6-8.8-11A4.7 4.7 0 0 1 12 6.1a4.7 4.7 0 0 1 8.8 2.6Z"/></svg>
                </a>
            @endauth
            <a href="{{ route('hewan.show', $hewan) }}" aria-label="Lihat {{ $hewan->nama }}" class="grid h-11 w-11 place-items-center rounded-full bg-white text-[#526055] shadow-md transition hover:scale-105 hover:text-[#365b45]">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m16 16 4 4"/></svg>
            </a>
        </div>
    </div>
    <div class="p-5">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-[.12em] text-[#899389]">{{ $hewan->kategori->nama }}<span class="mx-1.5 text-[#c2c8bd]">·</span>{{ $hewan->ras ?? 'Campuran' }}</p>
                <h3 class="mt-1.5 truncate font-serif text-2xl font-semibold text-[#2c4033] group-hover:text-[#52735c]">
                    <a href="{{ route('hewan.show', $hewan) }}">{{ $hewan->nama }}</a>
                </h3>
            </div>
            <span class="shrink-0 rounded-lg bg-[#f3f5ef] px-2.5 py-1.5 text-xs font-medium text-[#6e7c70]">{{ $hewan->umur_label }}</span>
        </div>
        <div class="mt-3 flex items-center justify-between gap-3">
            <span class="inline-flex min-w-0 items-center gap-1.5 truncate text-sm text-[#738075]">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.2"/></svg>
                {{ $hewan->lokasi }}
            </span>
            <span class="shrink-0 text-sm font-bold {{ $hewan->tipe_iklan === \App\Models\Hewan::BERBAYAR ? 'text-[#bc7856]' : 'text-[#42654a]' }}">
                {{ $hewan->tipe_iklan === \App\Models\Hewan::BERBAYAR ? 'Rp '.number_format((int) $hewan->harga, 0, ',', '.') : 'Gratis' }}
            </span>
        </div>
        <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 border-t border-[#edf0e9] pt-4 text-sm text-[#738075]">
            <span class="inline-flex items-center gap-1.5">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="12" cy="7" r="3.5"/><path stroke-linecap="round" d="M5 21v-2a7 7 0 0 1 14 0v2"/></svg>
                {{ ucfirst($hewan->jenis_kelamin) }}
            </span>
            <span class="inline-flex items-center gap-1.5">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m12 21 7-4V7l-7-4-7 4v10l7 4Z"/><path stroke-linecap="round" d="m9 12 2 2 4-4"/></svg>
                {{ $hewan->sudah_vaksin ? 'Sudah vaksin' : 'Belum vaksin' }}
            </span>
            <span class="inline-flex items-center gap-1.5 text-rose-600">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.8 8.7c0 5.4-8.8 11-8.8 11s-8.8-5.6-8.8-11A4.7 4.7 0 0 1 12 6.1a4.7 4.7 0 0 1 8.8 2.6Z"/></svg>
                {{ $hewan->likes_count ?? 0 }}
            </span>
        </div>
    </div>
</article>
