<x-app-layout>
    <main class="mx-auto max-w-4xl px-5 py-8 sm:px-8 sm:py-12">
        <div class="mb-6">
            <p class="text-xs font-bold uppercase tracking-[.16em] text-[#d77d55]">Verifikasi akun</p>
            <h1 class="mt-2 font-serif text-3xl font-semibold text-[#263a2f] sm:text-4xl">Permohonan menjadi penjual</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-[#68766b]">Setelah disetujui admin, akunmu dapat menjual berbagai jenis hewan. Admin akan memeriksa identitas, kesiapan lingkungan, pengalaman, dan komitmen kesejahteraan hewan.</p>
        </div>

        @if (Auth::user()->hasRole('penjual'))
            <section class="rounded-2xl border border-[#dce8d9] bg-white p-6 shadow-sm sm:p-8">
                <h2 class="text-lg font-semibold text-[#365b45]">Akun penjual sudah aktif</h2>
                <p class="mt-2 text-sm leading-6 text-[#68766b]">Kamu dapat memasang iklan hewan dan meninjau pengajuan yang masuk ke akunmu.</p>
                <a href="{{ route('penjual.hewan.index') }}" class="mt-5 inline-flex rounded-xl bg-[#365b45] px-5 py-3 text-sm font-semibold text-white hover:bg-[#294936]">Kelola iklan saya</a>
            </section>
        @elseif ($application?->status === \App\Models\PengajuanPenjual::MENUNGGU)
            <section class="rounded-2xl border border-[#f1dfb6] bg-white p-6 shadow-sm sm:p-8">
                <span class="inline-flex rounded-full bg-[#fcf8ed] px-3 py-1 text-xs font-semibold text-[#806b3e]">Menunggu pemeriksaan</span>
                <h2 class="mt-4 text-lg font-semibold text-[#314638]">Permohonan sedang ditinjau admin</h2>
                <p class="mt-2 text-sm leading-6 text-[#68766b]">Kamu akan mendapat pemberitahuan setelah admin mengambil keputusan. Selama pemeriksaan, fitur memasang iklan dan menerima pengajuan belum tersedia.</p>
                <p class="mt-4 text-sm text-[#68766b]">Dikirim {{ $application->created_at->format('d/m/Y H:i') }} · Akses yang diajukan: semua jenis hewan.</p>
            </section>
        @else
            @if ($application?->status === \App\Models\PengajuanPenjual::DITOLAK)
                <section class="mb-6 rounded-2xl border border-[#f2d3cb] bg-white p-6 shadow-sm">
                    <span class="inline-flex rounded-full bg-[#fff1ed] px-3 py-1 text-xs font-semibold text-[#a24e3d]">Belum disetujui</span>
                    <h2 class="mt-3 font-semibold text-[#573b34]">Catatan admin</h2>
                    <p class="mt-1 whitespace-pre-line text-sm leading-6 text-[#79584f]">{{ $application->catatan_admin }}</p>
                    <p class="mt-3 text-xs text-[#8b9388]">Perbaiki data sesuai catatan sebelum mengajukan kembali.</p>
                </section>
            @endif

            @if (! $profileReady || ! $minimumAgeMet)
                <section class="mb-6 rounded-2xl border border-[#f1dfb6] bg-[#fcf8ed] p-5 text-sm leading-6 text-[#806b3e]">
                    <h2 class="font-semibold">Lengkapi persyaratan profil terlebih dahulu</h2>
                    <ul class="mt-2 list-inside list-disc">
                        @unless ($minimumAgeMet)
                            <li>Pemohon harus berusia minimal 18 tahun.</li>
                        @endunless
                        @unless ($profileReady)
                            <li>Profil adopter harus lengkap, termasuk alamat, nomor WhatsApp, dan foto lingkungan.</li>
                        @endunless
                    </ul>
                    <a href="{{ route('adopter.profile.edit') }}" class="mt-4 inline-flex rounded-lg bg-white px-4 py-2 font-semibold text-[#365b45] ring-1 ring-[#e2d7b6] hover:bg-[#f7f3e7]">Lengkapi profil</a>
                </section>
            @endif

            <section class="rounded-2xl border border-[#e6e8df] bg-white p-5 shadow-sm sm:p-8">
                <h2 class="text-lg font-semibold text-[#314638]">Informasi yang akan diverifikasi</h2>
                <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                    <div class="rounded-xl bg-[#f7f8f4] p-4"><dt class="text-[#899389]">Pemohon</dt><dd class="mt-1 font-semibold text-[#405447]">{{ $profile?->nama_lengkap ?? Auth::user()->name }}</dd></div>
                    <div class="rounded-xl bg-[#f7f8f4] p-4"><dt class="text-[#899389]">Nomor WhatsApp</dt><dd class="mt-1 font-semibold text-[#405447]">{{ $profile?->no_telepon ?? 'Belum diisi' }}</dd></div>
                    <div class="rounded-xl bg-[#f7f8f4] p-4 sm:col-span-2"><dt class="text-[#899389]">Alamat terdaftar</dt><dd class="mt-1 font-semibold text-[#405447]">{{ $profile?->alamat ?? 'Belum diisi' }}{{ $profile?->kabupaten_kota ? ', '.$profile->kabupaten_kota : '' }}</dd></div>
                </dl>

                <form method="POST" action="{{ route('penjual.permohonan.store') }}" class="mt-7 space-y-5">
                    @csrf
                    <div>
                        <label for="jumlah_hewan" class="block text-sm font-semibold text-[#405447]">Perkiraan jumlah hewan yang akan ditawarkan</label>
                        <input id="jumlah_hewan" name="jumlah_hewan" type="number" min="1" max="30" value="{{ old('jumlah_hewan', 1) }}" required class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                        <x-input-error :messages="$errors->get('jumlah_hewan')" class="mt-2" />
                    </div>
                    <div>
                        <label for="alasan" class="block text-sm font-semibold text-[#405447]">Alasan ingin menjadi penjual</label>
                        <textarea id="alasan" name="alasan" rows="3" minlength="50" maxlength="1000" required class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">{{ old('alasan') }}</textarea>
                        <x-input-error :messages="$errors->get('alasan')" class="mt-2" />
                    </div>
                    <div>
                        <label for="pengalaman" class="block text-sm font-semibold text-[#405447]">Pengalaman merawat dan menyalurkan hewan</label>
                        <textarea id="pengalaman" name="pengalaman" rows="3" minlength="50" maxlength="1000" required class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">{{ old('pengalaman') }}</textarea>
                        <x-input-error :messages="$errors->get('pengalaman')" class="mt-2" />
                    </div>
                    <div>
                        <label for="rencana_perawatan" class="block text-sm font-semibold text-[#405447]">Rencana perawatan, pemeriksaan, dan penyerahan hewan</label>
                        <textarea id="rencana_perawatan" name="rencana_perawatan" rows="4" minlength="80" maxlength="2000" required class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">{{ old('rencana_perawatan') }}</textarea>
                        <x-input-error :messages="$errors->get('rencana_perawatan')" class="mt-2" />
                    </div>

                    <div class="rounded-xl border border-[#e6e8df] bg-[#f7f8f4] p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-[#3a4d3e]">Syarat umum PetHaven</h3>
                            <span class="text-xs text-[#899389]">Versi {{ $terms['version'] }}</span>
                        </div>
                        <div class="mt-3 max-h-48 overflow-y-auto whitespace-pre-line rounded-lg bg-white p-3 text-sm leading-6 text-[#68766b]" tabindex="0">{{ $terms['content'] }}</div>
                        <h3 class="mt-4 text-sm font-bold text-[#3a4d3e]">Persyaratan khusus penjual</h3>
                        <div class="mt-2 max-h-40 overflow-y-auto whitespace-pre-line rounded-lg bg-white p-3 text-sm leading-6 text-[#68766b]" tabindex="0">{{ $sellerTerms }}</div>
                    </div>

                    <div class="space-y-3">
                        <label class="flex items-start gap-2 text-sm leading-6 text-[#526055]">
                            <input type="checkbox" name="persetujuan_pemilik" value="1" @checked(old('persetujuan_pemilik')) required class="mt-1 rounded border-[#cbd4c8] text-[#365b45] focus:ring-[#78977a]">
                            Saya adalah pemilik sah hewan atau memiliki izin dari pemilik, dan seluruh data serta foto yang saya kirim benar.
                        </label>
                        <x-input-error :messages="$errors->get('persetujuan_pemilik')" />
                        <label class="flex items-start gap-2 text-sm leading-6 text-[#526055]">
                            <input type="checkbox" name="setuju_syarat" value="1" @checked(old('setuju_syarat')) required class="mt-1 rounded border-[#cbd4c8] text-[#365b45] focus:ring-[#78977a]">
                            Saya telah membaca syarat di atas, menyetujui pemeriksaan admin, dan bertanggung jawab menjaga kesejahteraan hewan.
                        </label>
                        <x-input-error :messages="$errors->get('setuju_syarat')" />
                    </div>

                    <x-input-error :messages="$errors->get('tanggal_lahir')" />
                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                        <a href="{{ route('dashboard') }}" class="rounded-xl border border-[#e3e7df] px-5 py-3 text-center text-sm font-semibold text-[#526055]">Kembali</a>
                        <button type="submit" @disabled(! $profileReady || ! $minimumAgeMet) class="rounded-xl bg-[#365b45] px-5 py-3 text-sm font-semibold text-white hover:bg-[#294936] disabled:cursor-not-allowed disabled:opacity-50">Kirim untuk diperiksa admin</button>
                    </div>
                </form>
            </section>
        @endif
    </main>
</x-app-layout>
