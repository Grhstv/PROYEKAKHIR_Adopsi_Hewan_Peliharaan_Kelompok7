<x-app-layout>
    <main class="mx-auto max-w-4xl px-5 py-8 sm:px-8 sm:py-12">
        <a href="{{ route('pemilik.pengajuan.index') }}" class="text-sm font-semibold text-[#52735c] hover:underline">← Kembali ke pengajuan masuk</a>

        <section class="mt-5 overflow-hidden rounded-2xl border border-[#e6e8df] bg-white shadow-sm">
            <div class="flex flex-col gap-5 bg-[#f7f8f4] p-5 sm:flex-row sm:items-center sm:p-7">
                <img src="{{ $adopsi->hewan->foto_src }}" alt="Foto {{ $adopsi->hewan->nama }}" class="h-28 w-28 rounded-xl object-cover">
                <div class="min-w-0">
                    <p class="text-xs font-bold uppercase tracking-[.16em] text-[#d77d55]">Detail pengajuan</p>
                    <h1 class="mt-1 font-serif text-3xl font-semibold text-[#263a2f]">{{ $adopsi->hewan->nama }}</h1>
                    <p class="mt-1 text-sm text-[#68766b]">{{ $adopsi->hewan->tipe_iklan === \App\Models\Hewan::BERBAYAR ? 'Pengajuan pembelian' : 'Pengajuan adopsi gratis' }} · {{ $adopsi->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <span class="rounded-full px-3 py-1.5 text-xs font-bold {{ $adopsi->status === \App\Models\Adopsi::MENUNGGU ? 'bg-amber-50 text-amber-800' : ($adopsi->status === \App\Models\Adopsi::DISETUJUI ? 'bg-emerald-50 text-emerald-800' : 'bg-rose-50 text-rose-800') }}">
                    {{ $adopsi->status === \App\Models\Adopsi::MENUNGGU ? 'Menunggu' : ($adopsi->status === \App\Models\Adopsi::DISETUJUI ? 'Diterima' : 'Ditolak') }}
                </span>
            </div>

            <div class="grid gap-6 p-5 sm:grid-cols-2 sm:p-7">
                <div class="sm:col-span-2">
                    <h2 class="text-sm font-bold text-[#3a4d3e]">Informasi calon adopter/pembeli</h2>
                    <dl class="mt-3 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-xl bg-[#f7f8f4] p-4"><dt class="text-xs text-[#899389]">Nama lengkap</dt><dd class="mt-1 text-sm font-semibold text-[#3d5143]">{{ $adopsi->nama_lengkap ?: $adopsi->user->name }}</dd></div>
                        <div class="rounded-xl bg-[#f7f8f4] p-4"><dt class="text-xs text-[#899389]">Nomor WhatsApp</dt><dd class="mt-1 text-sm font-semibold text-[#3d5143]">{{ $adopsi->no_telepon }}</dd></div>
                        <div class="rounded-xl bg-[#f7f8f4] p-4 sm:col-span-2"><dt class="text-xs text-[#899389]">Alamat</dt><dd class="mt-1 text-sm font-semibold text-[#3d5143]">{{ $adopsi->alamat ?: 'Tidak tersedia' }}</dd></div>
                        <div class="rounded-xl bg-[#f7f8f4] p-4"><dt class="text-xs text-[#899389]">Tempat tinggal</dt><dd class="mt-1 text-sm font-semibold text-[#3d5143]">{{ str_replace('_', ' ', ucfirst($adopsi->tempat_tinggal)) }}</dd></div>
                        <div class="rounded-xl bg-[#f7f8f4] p-4"><dt class="text-xs text-[#899389]">Pengalaman</dt><dd class="mt-1 text-sm font-semibold text-[#3d5143]">{{ str_replace('_', ' ', ucfirst($adopsi->pengalaman)) }}</dd></div>
                        <div class="rounded-xl bg-[#f7f8f4] p-4"><dt class="text-xs text-[#899389]">Penghuni rumah</dt><dd class="mt-1 text-sm font-semibold text-[#3d5143]">{{ $adopsi->jumlah_anggota_keluarga ?? 'Tidak tersedia' }}</dd></div>
                        <div class="rounded-xl bg-[#f7f8f4] p-4"><dt class="text-xs text-[#899389]">Hewan yang dipelihara</dt><dd class="mt-1 text-sm font-semibold text-[#3d5143]">{{ $adopsi->jumlah_hewan_dipelihara ?? 'Tidak tersedia' }}</dd></div>
                        <div class="rounded-xl bg-[#f7f8f4] p-4 sm:col-span-2"><dt class="text-xs text-[#899389]">Persetujuan penghuni</dt><dd class="mt-1 text-sm font-semibold text-[#3d5143]">{{ $adopsi->persetujuan_keluarga ? 'Disetujui' : 'Belum disetujui' }}</dd></div>
                        <div class="rounded-xl bg-[#f7f8f4] p-4 sm:col-span-2"><dt class="text-xs text-[#899389]">Alasan</dt><dd class="mt-1 whitespace-pre-line text-sm leading-6 text-[#3d5143]">{{ $adopsi->alasan }}</dd></div>
                        <div class="rounded-xl bg-[#f7f8f4] p-4 sm:col-span-2"><dt class="text-xs text-[#899389]">Rencana perawatan</dt><dd class="mt-1 whitespace-pre-line text-sm leading-6 text-[#3d5143]">{{ $adopsi->kesiapan_kebutuhan }}</dd></div>
                    </dl>
                </div>

                @if ($adopsi->status === \App\Models\Adopsi::MENUNGGU)
                    <form method="POST" action="{{ route('pemilik.pengajuan.setujui', $adopsi) }}" class="rounded-xl border border-emerald-100 bg-emerald-50/50 p-4">
                        @csrf
                        <label for="catatan-terima" class="block text-sm font-semibold text-[#405447]">Catatan (opsional)</label>
                        <textarea id="catatan-terima" name="catatan" rows="2" maxlength="500" class="mt-2 w-full rounded-lg border-[#dbe7d7] text-sm focus:border-[#78977a] focus:ring-[#78977a]">{{ old('catatan') }}</textarea>
                        <x-input-error :messages="$errors->get('catatan')" class="mt-2" />
                        <button class="mt-3 w-full rounded-xl bg-[#238b5c] px-4 py-3 text-sm font-semibold text-white hover:bg-[#1b7049]">Terima Pengajuan</button>
                    </form>

                    <form method="POST" action="{{ route('pemilik.pengajuan.tolak', $adopsi) }}" class="rounded-xl border border-rose-100 bg-rose-50/50 p-4">
                        @csrf
                        <label for="catatan-tolak" class="block text-sm font-semibold text-[#6b4141]">Alasan penolakan</label>
                        <textarea id="catatan-tolak" name="catatan" rows="2" required maxlength="500" class="mt-2 w-full rounded-lg border-rose-200 text-sm focus:border-rose-300 focus:ring-rose-200">{{ old('catatan') }}</textarea>
                        <x-input-error :messages="$errors->get('catatan')" class="mt-2" />
                        <button class="mt-3 w-full rounded-xl bg-rose-700 px-4 py-3 text-sm font-semibold text-white hover:bg-rose-800">Tolak Pengajuan</button>
                    </form>
                @elseif ($adopsi->status === \App\Models\Adopsi::DISETUJUI)
                    @php
                        $nomorWhatsapp = preg_replace('/\D+/', '', $adopsi->no_telepon);

                        if (str_starts_with($nomorWhatsapp, '0')) {
                            $nomorWhatsapp = '62'.substr($nomorWhatsapp, 1);
                        } elseif (str_starts_with($nomorWhatsapp, '8')) {
                            $nomorWhatsapp = '62'.$nomorWhatsapp;
                        }
                    @endphp
                    <div class="sm:col-span-2 rounded-xl border border-emerald-100 bg-emerald-50 p-4">
                        <p class="text-sm leading-6 text-emerald-900">Pengajuan diterima. Lanjutkan komunikasi dan sepakati proses penyerahan serta harga (jika berbayar) secara langsung.</p>
                        <a href="https://wa.me/{{ $nomorWhatsapp }}?text={{ rawurlencode('Halo '.$adopsi->nama_lengkap.', saya pemilik '.$adopsi->hewan->nama.'. Pengajuan adopsi/pembelian Anda melalui PetHaven telah saya terima. Saya ingin berdiskusi lebih lanjut mengenai proses penyerahan hewan.') }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-[#238b5c] px-5 py-3 text-sm font-semibold text-white hover:bg-[#1b7049] sm:w-auto">
                            Hubungi calon adopter via WhatsApp
                        </a>
                    </div>
                @else
                    <p class="sm:col-span-2 rounded-xl bg-rose-50 p-4 text-sm leading-6 text-rose-900">
                        Pengajuan ini ditolak{{ $adopsi->catatan_admin ? ': '.$adopsi->catatan_admin : '.' }}
                    </p>
                @endif
            </div>
        </section>
    </main>
</x-app-layout>
