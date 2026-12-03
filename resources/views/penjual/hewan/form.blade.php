<x-app-layout>
    <main class="mx-auto max-w-4xl px-5 py-8 sm:px-8 sm:py-12">
        <a href="{{ route('penjual.hewan.index') }}" class="text-sm font-semibold text-[#52735c] hover:underline">Kembali ke iklan saya</a>
        <section class="mt-5 rounded-2xl border border-[#e6e8df] bg-white p-5 shadow-sm sm:p-8">
            <p class="text-xs font-bold uppercase tracking-[.16em] text-[#d77d55]">Ruang penjual</p>
            <h1 class="mt-2 font-serif text-3xl font-semibold text-[#263a2f]">{{ $hewan->exists ? 'Ubah iklan hewan' : 'Pasang iklan hewan' }}</h1>
            <p class="mt-2 text-sm leading-6 text-[#68766b]">Gunakan foto asli dan informasi yang akurat. PetHaven tidak menerima pembayaran; kesepakatan dilakukan langsung antar pengguna.</p>

            <form method="POST" action="{{ $hewan->exists ? route('penjual.hewan.update', $hewan) : route('penjual.hewan.store') }}" enctype="multipart/form-data" class="mt-7 space-y-5">
                @csrf
                @if ($hewan->exists)
                    @method('PUT')
                @endif

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="nama" class="block text-sm font-semibold text-[#405447]">Nama hewan</label>
                        <input id="nama" name="nama" value="{{ old('nama', $hewan->nama) }}" required maxlength="100" class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                    </div>
                    <div>
                        <label for="kategori_id" class="block text-sm font-semibold text-[#405447]">Kategori</label>
                        <select id="kategori_id" name="kategori_id" required class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                            <option value="">Pilih kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" @selected((string) old('kategori_id', $hewan->kategori_id) === (string) $kategori->id)>{{ $kategori->nama }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('kategori_id')" class="mt-2" />
                    </div>
                    <div>
                        <label for="ras" class="block text-sm font-semibold text-[#405447]">Ras</label>
                        <input id="ras" name="ras" value="{{ old('ras', $hewan->ras) }}" maxlength="100" class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                        <x-input-error :messages="$errors->get('ras')" class="mt-2" />
                    </div>
                    <div>
                        <label for="jenis_kelamin" class="block text-sm font-semibold text-[#405447]">Jenis kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                            @foreach (['jantan' => 'Jantan', 'betina' => 'Betina'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('jenis_kelamin', $hewan->jenis_kelamin) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('jenis_kelamin')" class="mt-2" />
                    </div>
                    <div>
                        <label for="umur_bulan" class="block text-sm font-semibold text-[#405447]">Umur (bulan)</label>
                        <input id="umur_bulan" name="umur_bulan" type="number" min="0" max="360" value="{{ old('umur_bulan', $hewan->umur_bulan) }}" required class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                        <x-input-error :messages="$errors->get('umur_bulan')" class="mt-2" />
                    </div>
                    <div>
                        <label for="warna" class="block text-sm font-semibold text-[#405447]">Warna</label>
                        <input id="warna" name="warna" value="{{ old('warna', $hewan->warna) }}" maxlength="50" class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                        <x-input-error :messages="$errors->get('warna')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-semibold text-[#405447]">Cerita dan karakter hewan</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" minlength="20" maxlength="2000" required class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">{{ old('deskripsi', $hewan->deskripsi) }}</textarea>
                    <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="kesehatan" class="block text-sm font-semibold text-[#405447]">Informasi kesehatan</label>
                        <textarea id="kesehatan" name="kesehatan" rows="2" maxlength="500" class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">{{ old('kesehatan', $hewan->kesehatan) }}</textarea>
                    </div>
                    <div class="space-y-3 rounded-xl bg-[#f7f8f4] p-4">
                        <label class="flex items-center gap-2 text-sm text-[#526055]"><input type="checkbox" name="sudah_vaksin" value="1" @checked(old('sudah_vaksin', $hewan->sudah_vaksin)) class="rounded border-[#cbd4c8] text-[#365b45] focus:ring-[#78977a]"> Sudah divaksin</label>
                        <label class="flex items-center gap-2 text-sm text-[#526055]"><input type="checkbox" name="sudah_steril" value="1" @checked(old('sudah_steril', $hewan->sudah_steril)) class="rounded border-[#cbd4c8] text-[#365b45] focus:ring-[#78977a]"> Sudah disteril</label>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2" x-data="{ tipe: @js(old('tipe_iklan', $hewan->tipe_iklan ?? \App\Models\Hewan::GRATIS)) }">
                    <div>
                        <label for="tipe_iklan" class="block text-sm font-semibold text-[#405447]">Jenis penawaran</label>
                        <select id="tipe_iklan" name="tipe_iklan" x-model="tipe" required class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                            <option value="gratis">Adopsi gratis</option>
                            <option value="berbayar">Berbayar</option>
                        </select>
                        <x-input-error :messages="$errors->get('tipe_iklan')" class="mt-2" />
                    </div>
                    <div x-show="tipe === 'berbayar'" x-cloak>
                        <label for="harga" class="block text-sm font-semibold text-[#405447]">Harga (rupiah)</label>
                        <input id="harga" name="harga" type="number" min="1" max="999999999999" value="{{ old('harga', $hewan->harga) }}" x-bind:required="tipe === 'berbayar'" class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                        <x-input-error :messages="$errors->get('harga')" class="mt-2" />
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="lokasi" class="block text-sm font-semibold text-[#405447]">Lokasi hewan</label>
                        <input id="lokasi" name="lokasi" value="{{ old('lokasi', $hewan->lokasi) }}" required minlength="3" maxlength="150" placeholder="Kota atau kabupaten" class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                        <x-input-error :messages="$errors->get('lokasi')" class="mt-2" />
                    </div>
                    <div>
                        <label for="kontak_wa" class="block text-sm font-semibold text-[#405447]">WhatsApp penjual (opsional)</label>
                        <input id="kontak_wa" name="kontak_wa" type="tel" value="{{ old('kontak_wa', $hewan->kontak_wa ?? Auth::user()->adopterProfile?->no_telepon) }}" maxlength="20" placeholder="08xxxxxxxxxx" class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                        <x-input-error :messages="$errors->get('kontak_wa')" class="mt-2" />
                    </div>
                </div>

                <div>
                    @if ($hewan->exists && $hewan->foto_asli)
                        <img src="{{ $hewan->foto_asli }}" alt="Foto {{ $hewan->nama }} saat ini" class="mb-3 h-40 w-56 rounded-xl object-cover">
                    @endif
                    <label for="foto" class="block text-sm font-semibold text-[#405447]">Foto asli hewan {{ $hewan->exists ? '(opsional saat mengubah)' : '' }}</label>
                    <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp" @required(! $hewan->exists) class="mt-1 block w-full rounded-xl border border-[#e3e7df] bg-white text-sm text-[#526055] file:mr-4 file:border-0 file:bg-[#f3f5ef] file:px-4 file:py-3 file:font-semibold file:text-[#365b45]">
                    <p class="mt-1 text-xs text-[#899389]">JPG, PNG, atau WEBP, maksimal 5 MB. Foto harus milik hewan yang diiklankan.</p>
                    <x-input-error :messages="$errors->get('foto')" class="mt-2" />
                </div>

                <div class="rounded-xl border border-[#f1dfb6] bg-[#fcf8ed] p-4 text-sm leading-6 text-[#806b3e]">PetHaven tidak memproses pembayaran. Calon adopter mengirim pengajuan melalui situs, lalu kamu meninjau dan menghubungi mereka setelah menyetujui.</div>
                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <a href="{{ route('penjual.hewan.index') }}" class="rounded-xl border border-[#e3e7df] px-5 py-3 text-center text-sm font-semibold text-[#526055]">Batal</a>
                    <button class="rounded-xl bg-[#365b45] px-5 py-3 text-sm font-semibold text-white hover:bg-[#294936]">{{ $hewan->exists ? 'Simpan perubahan' : 'Pasang iklan' }}</button>
                </div>
            </form>
        </section>
    </main>
</x-app-layout>
