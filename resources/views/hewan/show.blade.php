<x-app-layout>
    <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8 sm:py-12 lg:px-10">
        <a href="{{ route('hewan.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#718074] transition hover:text-[#365b45]">
            <span aria-hidden="true">←</span> Kembali ke katalog
        </a>

        <div class="mt-6 overflow-hidden rounded-[1.75rem] border border-[#e6e8df] bg-white shadow-sm lg:grid lg:grid-cols-[1.05fr_.95fr]">
            <div class="relative min-h-[300px] overflow-hidden bg-gradient-to-br from-[#eef2e9] via-[#f5f2e7] to-[#f6e8dd] sm:min-h-[420px]">
                @if ($hewan->foto_asli)
                    <img src="{{ $hewan->foto_asli }}" alt="Foto {{ $hewan->nama }}" class="absolute inset-0 h-full w-full object-cover">
                @else
                    <div class="absolute inset-0 grid place-items-center">
                        <span class="grid h-36 w-36 place-items-center rounded-full bg-white/70 text-[#52735c] shadow-sm">
                            <x-paw-mark class="h-20 w-20" />
                        </span>
                    </div>
                @endif
                <span class="absolute left-5 top-5 inline-flex items-center gap-2 rounded-full bg-white/95 px-4 py-2 text-sm font-semibold {{ $hewan->status === \App\Models\Hewan::TERSEDIA ? 'text-[#42654a]' : 'text-[#777f77]' }}">
                    <span class="h-2 w-2 rounded-full {{ $hewan->status === \App\Models\Hewan::TERSEDIA ? 'bg-[#6d9a70]' : 'bg-[#a0a69e]' }}"></span>
                    {{ $hewan->status === \App\Models\Hewan::TERSEDIA ? 'Siap diadopsi' : 'Sudah diadopsi' }}
                </span>
                @if ($hewan->fotos->isNotEmpty())
                    <div class="absolute inset-x-0 bottom-0 flex gap-2 overflow-x-auto bg-gradient-to-t from-black/50 to-transparent p-3">
                        @foreach ($hewan->fotos as $foto)
                            <a href="{{ $foto->url }}" target="_blank" rel="noopener"><img src="{{ $foto->url }}" alt="Galeri foto {{ $hewan->nama }}" loading="lazy" class="h-16 w-20 shrink-0 rounded-lg border-2 border-white/80 object-cover"></a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="p-6 sm:p-9 lg:p-10">
                <p class="text-xs font-bold uppercase tracking-[.16em] text-[#d77d55]">{{ $hewan->kategori->nama }}<span class="mx-1.5 text-[#c2c8bd]">·</span>{{ $hewan->ras ?? 'Campuran' }}</p>
                <h1 class="mt-2 font-serif text-4xl font-semibold tracking-tight text-[#263a2f] sm:text-5xl">{{ $hewan->nama }}</h1>
                <p class="mt-3 text-sm leading-6 text-[#788176]">Setiap hewan punya cerita dan kebutuhan yang berbeda. Periksa informasi, lokasi, dan harga dengan saksama, lalu kirim pengajuan untuk menyampaikan minatmu. Jika disetujui, pemilik akan menghubungimu melalui WhatsApp untuk membahas proses serah terima.</p>
                <div class="mt-5 flex flex-wrap items-end justify-between gap-4 rounded-2xl bg-[#f7f8f4] p-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-[#899389]">{{ $hewan->tipe_iklan === \App\Models\Hewan::BERBAYAR ? 'Harga dari penjual' : 'Jenis adopsi' }}</p>
                        <p class="mt-1 text-2xl font-bold {{ $hewan->tipe_iklan === \App\Models\Hewan::BERBAYAR ? 'text-[#bc7856]' : 'text-[#42654a]' }}">
                            {{ $hewan->tipe_iklan === \App\Models\Hewan::BERBAYAR ? 'Rp '.number_format((int) $hewan->harga, 0, ',', '.') : 'Gratis' }}
                        </p>
                    </div>
                    <p class="inline-flex items-center gap-1.5 text-sm font-medium text-[#68766b]">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.2"/></svg>
                        {{ $hewan->lokasi }}
                    </p>
                </div>
                <div class="mt-3 flex items-center justify-between gap-3">
                    <p class="inline-flex items-center gap-1.5 text-sm text-[#738075]">
                        <svg class="h-4 w-4 text-rose-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.8 8.7c0 5.4-8.8 11-8.8 11s-8.8-5.6-8.8-11A4.7 4.7 0 0 1 12 6.1a4.7 4.7 0 0 1 8.8 2.6Z"/></svg>
                        <span class="font-semibold text-rose-600">{{ $hewan->likes_count }}</span> orang menyukai
                    </p>
                    @auth
                        @if ($sudahMenyukai)
                            <form method="POST" action="{{ route('hewan.suka.destroy', $hewan) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100">
                                    <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-8.5-5.3-8.5-12A4.5 4.5 0 0 1 12 6.2 4.5 4.5 0 0 1 20.5 9c0 6.7-8.5 12-8.5 12Z"/></svg> Disukai
                                </button>
                            </form>
                        @elseif ($hewan->status === \App\Models\Hewan::TERSEDIA)
                            <form method="POST" action="{{ route('hewan.suka.store', $hewan) }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-[#e3e7df] bg-white px-3 py-2 text-sm font-semibold text-[#526055] hover:border-rose-200 hover:text-rose-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.8 8.7c0 5.4-8.8 11-8.8 11s-8.8-5.6-8.8-11A4.7 4.7 0 0 1 12 6.1a4.7 4.7 0 0 1 8.8 2.6Z"/></svg> Suka
                                </button>
                            </form>
                        @endif
                    @else
                        @if ($hewan->status === \App\Models\Hewan::TERSEDIA)
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl border border-[#e3e7df] bg-white px-3 py-2 text-sm font-semibold text-[#526055] hover:text-rose-700">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.8 8.7c0 5.4-8.8 11-8.8 11s-8.8-5.6-8.8-11A4.7 4.7 0 0 1 12 6.1a4.7 4.7 0 0 1 8.8 2.6Z"/></svg> Masuk untuk suka
                            </a>
                        @endif
                    @endauth
                </div>

                <dl class="mt-7 grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-[#f7f8f4] p-4"><dt class="text-xs font-medium text-[#899389]">Umur</dt><dd class="mt-1 text-sm font-semibold text-[#3d5143]">{{ $hewan->umur_label }}</dd></div>
                    <div class="rounded-xl bg-[#f7f8f4] p-4"><dt class="text-xs font-medium text-[#899389]">Jenis kelamin</dt><dd class="mt-1 text-sm font-semibold text-[#3d5143]">{{ ucfirst($hewan->jenis_kelamin) }}</dd></div>
                    <div class="rounded-xl bg-[#f7f8f4] p-4"><dt class="text-xs font-medium text-[#899389]">Warna</dt><dd class="mt-1 text-sm font-semibold text-[#3d5143]">{{ $hewan->warna ?? 'Belum diketahui' }}</dd></div>
                    <div class="rounded-xl bg-[#f7f8f4] p-4"><dt class="text-xs font-medium text-[#899389]">Vaksinasi</dt><dd class="mt-1 text-sm font-semibold text-[#3d5143]">{{ $hewan->sudah_vaksin ? 'Sudah vaksin' : 'Belum vaksin' }}</dd></div>
                    <div class="col-span-2 rounded-xl bg-[#f7f8f4] p-4"><dt class="text-xs font-medium text-[#899389]">Kesehatan</dt><dd class="mt-1 text-sm font-semibold text-[#3d5143]">{{ $hewan->kesehatan ?? 'Informasi belum tersedia' }}</dd></div>
                    <div class="col-span-2 flex items-center justify-between rounded-xl border border-[#e9ede5] px-4 py-3">
                        <span class="text-sm text-[#68766b]">Sterilisasi</span>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $hewan->sudah_steril ? 'bg-[#edf4eb] text-[#4c7552]' : 'bg-[#f5f1e7] text-[#8b7854]' }}">{{ $hewan->sudah_steril ? 'Sudah steril' : 'Belum steril' }}</span>
                    </div>
                </dl>

                <div class="mt-6 border-t border-[#edf0e9] pt-6">
                    <h2 class="text-sm font-bold text-[#3a4d3e]">Tentang {{ $hewan->nama }}</h2>
                    <p class="mt-2 whitespace-pre-line text-sm leading-7 text-[#68766b]">{{ $hewan->deskripsi }}</p>
                </div>

                <div class="mt-6">
                    @if ($hewan->status !== \App\Models\Hewan::TERSEDIA)
                        <p class="rounded-xl bg-[#f3f5ef] p-4 text-sm leading-6 text-[#68766b]">Kabar baik, {{ $hewan->nama }} sudah menemukan rumah baru. Terima kasih sudah ikut peduli.</p>
                    @else
                        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                            @auth
                                @if ((int) $hewan->pemilik_id === Auth::id())
                                    <p class="rounded-xl bg-[#f3f5ef] p-4 text-sm leading-6 text-[#68766b]">Ini hewan yang kamu tawarkan. Pengajuan dari calon adopter dapat dilihat di menu Pengajuan masuk.</p>
                                @elseif ($sudahMengajukan)
                                    <p class="rounded-xl border border-[#f1dfb6] bg-[#fcf8ed] p-4 text-sm leading-6 text-[#806b3e]">Pengajuanmu untuk {{ $hewan->nama }} sedang menunggu persetujuan pemilik. Pemilik dapat menghubungimu melalui WhatsApp setelah menerima pengajuan.</p>
                                @elseif (Auth::user()->can('mengajukan adopsi'))
                                    <a href="{{ route('adopsi.create', $hewan) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#365b45] px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-[#294936] focus:outline-none focus:ring-2 focus:ring-[#365b45] focus:ring-offset-2">
                                        Ajukan adopsi/beli <span aria-hidden="true">→</span>
                                    </a>
                                @else
                                    <p class="rounded-xl bg-[#f3f5ef] p-4 text-sm leading-6 text-[#68766b]">Pengajuan hanya dapat dikirim melalui akun calon adopter.</p>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#365b45] px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-[#294936] focus:outline-none focus:ring-2 focus:ring-[#365b45] focus:ring-offset-2">
                                    Masuk untuk mengajukan <span aria-hidden="true">→</span>
                                </a>
                            @endauth
                        </div>
                        <p class="mt-3 rounded-xl border border-[#f1dfb6] bg-[#fcf8ed] p-3 text-xs leading-5 text-[#806b3e]">
                            Kirim pengajuan melalui PetHaven terlebih dahulu. Setelah disetujui, sepakati harga dan proses penyerahan langsung dengan pemilik melalui WhatsApp. PetHaven tidak memproses pembayaran.
                        </p>
                    @endif
                    <p class="mt-3 text-xs leading-5 text-[#8b9388]">Pastikan kamu siap memenuhi kebutuhan perawatan dan komitmen jangka panjangnya.</p>
                </div>
            </div>
        </div>

        @if ($serupa->isNotEmpty())
            <section class="mt-16">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[.16em] text-[#d77d55]">Mungkin cocok juga</p>
                        <h2 class="mt-2 font-serif text-3xl font-semibold text-[#263a2f]">Teman lain untuk dikenali</h2>
                    </div>
                    <a href="{{ route('hewan.index', ['kategori' => $hewan->kategori_id]) }}" class="hidden text-sm font-semibold text-[#52735c] hover:text-[#d77d55] sm:inline">Lihat kategori →</a>
                </div>
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($serupa as $hewanSerupa)
                        @include('hewan._card', ['hewan' => $hewanSerupa])
                    @endforeach
                </div>
            </section>
        @endif
    </main>
</x-app-layout>
