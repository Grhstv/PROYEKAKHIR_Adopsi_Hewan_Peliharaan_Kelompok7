<x-app-layout>
    <main class="mx-auto max-w-3xl px-5 py-8 sm:px-8 sm:py-12">
        <a href="{{ route('hewan.show', $hewan) }}" class="text-sm font-semibold text-[#52735c] hover:underline">← Kembali ke detail hewan</a>

        <section class="mt-6 rounded-2xl border border-[#e6e8df] bg-white p-5 shadow-sm sm:p-8">
            <p class="text-xs font-bold uppercase tracking-[.16em] text-[#d77d55]">Formulir pengajuan</p>
            <h1 class="mt-2 font-serif text-3xl font-semibold text-[#263a2f]">
                Ajukan adopsi/beli
            </h1>
            <div class="mt-5 flex items-center gap-4 rounded-xl bg-[#f7f8f4] p-4">
                <img src="{{ $hewan->foto_src }}" alt="Foto {{ $hewan->nama }}" class="h-20 w-20 rounded-lg object-cover">
                <div>
                    <p class="font-semibold text-[#314638]">{{ $hewan->nama }}</p>
                    <p class="text-sm text-[#68766b]">{{ $hewan->kategori->nama }} · {{ $hewan->lokasi }}</p>
                    <p class="mt-1 text-sm font-bold text-[#42654a]">
                        {{ $hewan->tipe_iklan === \App\Models\Hewan::BERBAYAR ? 'Rp '.number_format((int) $hewan->harga, 0, ',', '.') : 'Gratis' }}
                    </p>
                </div>
            </div>

            <p class="mt-5 rounded-xl border border-[#f1dfb6] bg-[#fcf8ed] p-4 text-sm leading-6 text-[#806b3e]">
                Isi data dengan benar. Pemilik akan meninjau pengajuan ini dan dapat menghubungi Anda melalui WhatsApp setelah menyetujuinya. Pembayaran atau kesepakatan harga dilakukan langsung antar pengguna, bukan melalui PetHaven.
            </p>

            <form method="POST" action="{{ route('adopsi.store', $hewan) }}" class="mt-6 space-y-5"
                  x-data="{ syarat: {{ old('setuju_syarat') ? 'true' : 'false' }}, rawat: {{ old('setuju') ? 'true' : 'false' }} }">
                @csrf

                <div>
                    <label for="nama_lengkap" class="block text-sm font-semibold text-[#405447]">Nama lengkap</label>
                    <input id="nama_lengkap" name="nama_lengkap" type="text" value="{{ old('nama_lengkap', $profile?->nama_lengkap ?? Auth::user()->name) }}" required maxlength="150" class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                    <x-input-error :messages="$errors->get('nama_lengkap')" class="mt-2" />
                </div>

                <div>
                    <label for="no_telepon" class="block text-sm font-semibold text-[#405447]">Nomor WhatsApp</label>
                    <input id="no_telepon" name="no_telepon" type="tel" value="{{ old('no_telepon', $profile?->no_telepon) }}" required maxlength="20" placeholder="08xxxxxxxxxx" class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                    <x-input-error :messages="$errors->get('no_telepon')" class="mt-2" />
                </div>

                <div>
                    <label for="alamat" class="block text-sm font-semibold text-[#405447]">Alamat lengkap</label>
                    <textarea id="alamat" name="alamat" rows="3" required maxlength="1000" class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">{{ old('alamat', $profile?->alamat) }}</textarea>
                    <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="tempat_tinggal" class="block text-sm font-semibold text-[#405447]">Jenis tempat tinggal</label>
                        <select id="tempat_tinggal" name="tempat_tinggal" required class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                            @foreach (['rumah_sendiri' => 'Rumah sendiri', 'kontrakan' => 'Kontrakan', 'kos' => 'Kos', 'apartemen' => 'Apartemen'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('tempat_tinggal', $profile?->jenis_tempat_tinggal) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('tempat_tinggal')" class="mt-2" />
                    </div>
                    <div>
                        <label for="pengalaman" class="block text-sm font-semibold text-[#405447]">Pengalaman memelihara hewan</label>
                        <select id="pengalaman" name="pengalaman" required class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                            @foreach (['belum_pernah' => 'Belum pernah', 'pernah' => 'Pernah', 'berpengalaman' => 'Berpengalaman'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('pengalaman', $profile?->pengalaman) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('pengalaman')" class="mt-2" />
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="jumlah_anggota_keluarga" class="block text-sm font-semibold text-[#405447]">Jumlah penghuni rumah</label>
                        <input id="jumlah_anggota_keluarga" name="jumlah_anggota_keluarga" type="number" min="1" max="30" value="{{ old('jumlah_anggota_keluarga', $profile?->jumlah_anggota_keluarga) }}" required class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                        <x-input-error :messages="$errors->get('jumlah_anggota_keluarga')" class="mt-2" />
                    </div>
                    <div>
                        <label for="jumlah_hewan_dipelihara" class="block text-sm font-semibold text-[#405447]">Hewan yang saat ini dipelihara</label>
                        <input id="jumlah_hewan_dipelihara" name="jumlah_hewan_dipelihara" type="number" min="0" max="50" value="{{ old('jumlah_hewan_dipelihara', $profile?->jumlah_hewan_dipelihara ?? 0) }}" required class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                        <x-input-error :messages="$errors->get('jumlah_hewan_dipelihara')" class="mt-2" />
                    </div>
                </div>

                <label class="flex items-start gap-2 text-sm leading-6 text-[#526055]">
                    <input type="checkbox" name="persetujuan_keluarga" value="1" @checked(old('persetujuan_keluarga', $profile?->persetujuan_keluarga)) required class="mt-1 rounded border-[#cbd4c8] text-[#365b45] focus:ring-[#78977a]">
                    Saya tinggal sendiri atau sudah mendapat persetujuan semua penghuni dewasa di rumah.
                </label>
                <x-input-error :messages="$errors->get('persetujuan_keluarga')" />

                <div>
                    <label for="kesiapan_kebutuhan" class="block text-sm font-semibold text-[#405447]">Rencana perawatan dan pemenuhan kebutuhan</label>
                    <textarea id="kesiapan_kebutuhan" name="kesiapan_kebutuhan" rows="4" minlength="60" maxlength="2000" required placeholder="Jelaskan tempat tinggal hewan, waktu untuk merawat, biaya rutin, dan rencana pemeriksaan kesehatan." class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">{{ old('kesiapan_kebutuhan', $profile?->kesiapan_kebutuhan) }}</textarea>
                    <x-input-error :messages="$errors->get('kesiapan_kebutuhan')" class="mt-2" />
                </div>

                <div>
                    <label for="alasan" class="block text-sm font-semibold text-[#405447]">Alasan ingin mengadopsi atau membeli</label>
                    <textarea id="alasan" name="alasan" rows="4" required minlength="20" maxlength="2000" class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">{{ old('alasan', $profile?->alasan_adopsi) }}</textarea>
                    <x-input-error :messages="$errors->get('alasan')" class="mt-2" />
                </div>

                <div class="rounded-xl border border-[#e6e8df] bg-[#f7f8f4] p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-sm font-bold text-[#3a4d3e]">Syarat dan ketentuan</h2>
                        <span class="text-xs text-[#899389]">Versi {{ $terms['version'] }}</span>
                    </div>
                    <div class="mt-3 max-h-48 overflow-y-auto whitespace-pre-line rounded-lg bg-white p-3 text-sm leading-6 text-[#68766b]" tabindex="0">{{ $terms['content'] }}</div>
                </div>

                <div class="space-y-3">
                    <label class="flex items-start gap-2 text-sm leading-6 text-[#526055]">
                        <input type="checkbox" name="setuju_syarat" value="1" x-model="syarat" @checked(old('setuju_syarat')) class="mt-1 rounded border-[#cbd4c8] text-[#365b45] focus:ring-[#78977a]">
                        Saya telah membaca dan menyetujui syarat dan ketentuan pengajuan PetHaven.
                    </label>
                    <x-input-error :messages="$errors->get('setuju_syarat')" />
                    <label class="flex items-start gap-2 text-sm leading-6 text-[#526055]">
                        <input type="checkbox" name="setuju" value="1" x-model="rawat" @checked(old('setuju')) class="mt-1 rounded border-[#cbd4c8] text-[#365b45] focus:ring-[#78977a]">
                        Saya bertanggung jawab atas kebenaran data dan kesiapan merawat hewan ini.
                    </label>
                    <x-input-error :messages="$errors->get('setuju')" />
                </div>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <a href="{{ route('hewan.show', $hewan) }}" class="rounded-xl border border-[#e3e7df] px-5 py-3 text-center text-sm font-semibold text-[#526055]">Batal</a>
                    <button type="submit" x-bind:disabled="!(syarat && rawat)" x-bind:class="!(syarat && rawat) ? 'cursor-not-allowed opacity-50' : 'hover:bg-[#294936]'" class="rounded-xl bg-[#365b45] px-5 py-3 text-sm font-semibold text-white focus:outline-none focus:ring-2 focus:ring-[#365b45] focus:ring-offset-2">
                        Kirim Pengajuan
                    </button>
                </div>
            </form>
        </section>
    </main>
</x-app-layout>
