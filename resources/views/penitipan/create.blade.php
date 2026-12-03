<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Titip Hewan untuk Diadopsi</h2></x-slot>

    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        <p class="mb-6 text-sm text-gray-600">
            Isi data hewan yang ingin Anda carikan rumah baru. Petugas akan memeriksa pengajuan Anda; hewan baru tampil di katalog
            setelah disetujui, dan proses adopsinya diputuskan oleh petugas shelter.
        </p>

        <form method="POST" action="{{ route('penitipan.store') }}" enctype="multipart/form-data" class="rounded-lg bg-white p-6 shadow">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="nama" value="Nama hewan" />
                <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama')" required />
                <x-input-error :messages="$errors->get('nama')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="kategori_id" value="Kategori" />
                <select id="kategori_id" name="kategori_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    <option value="">-- Pilih --</option>
                    @foreach ($kategoris as $k)
                        <option value="{{ $k->id }}" @selected((string) old('kategori_id') === (string) $k->id)>{{ $k->nama }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('kategori_id')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="ras" value="Ras (opsional)" />
                <x-text-input id="ras" name="ras" type="text" class="mt-1 block w-full" :value="old('ras')" />
                <x-input-error :messages="$errors->get('ras')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="jenis_kelamin" value="Jenis kelamin" />
                <select id="jenis_kelamin" name="jenis_kelamin" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    <option value="jantan" @selected(old('jenis_kelamin') === 'jantan')>Jantan</option>
                    <option value="betina" @selected(old('jenis_kelamin') === 'betina')>Betina</option>
                </select>
                <x-input-error :messages="$errors->get('jenis_kelamin')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="umur_bulan" value="Umur (bulan)" />
                <x-text-input id="umur_bulan" name="umur_bulan" type="number" class="mt-1 block w-full" :value="old('umur_bulan')" required min="0" max="360" />
                <x-input-error :messages="$errors->get('umur_bulan')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="warna" value="Warna (opsional)" />
                <x-text-input id="warna" name="warna" type="text" class="mt-1 block w-full" :value="old('warna')" />
                <x-input-error :messages="$errors->get('warna')" class="mt-2" />
            </div>
            <div class="sm:col-span-2">
                <x-input-label for="deskripsi" value="Deskripsi dan kepribadian hewan (minimal 20 karakter)" />
                <textarea id="deskripsi" name="deskripsi" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>{{ old('deskripsi') }}</textarea>
                <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
            </div>
            <div class="sm:col-span-2">
                <x-input-label for="kesehatan" value="Kondisi kesehatan (opsional)" />
                <textarea id="kesehatan" name="kesehatan" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" >{{ old('kesehatan') }}</textarea>
                <x-input-error :messages="$errors->get('kesehatan')" class="mt-2" />
            </div>
            <div class="flex flex-wrap gap-6 sm:col-span-2">
                <label class="flex items-center gap-2 text-sm text-gray-700"><input type="checkbox" name="sudah_vaksin" value="1" class="rounded border-gray-300" @checked(old('sudah_vaksin'))> Sudah vaksin</label>
                <label class="flex items-center gap-2 text-sm text-gray-700"><input type="checkbox" name="sudah_steril" value="1" class="rounded border-gray-300" @checked(old('sudah_steril'))> Sudah steril</label>
            </div>
            <div class="sm:col-span-2">
                <x-input-label for="alasan_titip" value="Alasan menitipkan hewan (minimal 10 karakter)" />
                <textarea id="alasan_titip" name="alasan_titip" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>{{ old('alasan_titip') }}</textarea>
                <x-input-error :messages="$errors->get('alasan_titip')" class="mt-2" />
            </div>
            <div class="sm:col-span-2">
                <x-input-label for="foto" value="Foto hewan (wajib, maks. 2 MB)" />
                <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" required class="mt-1 block w-full text-sm">
                <x-input-error :messages="$errors->get('foto')" class="mt-2" />
            </div>
            <div class="sm:col-span-2">
                <label class="flex items-start gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="setuju" value="1" class="mt-1 rounded border-gray-300" @checked(old('setuju'))>
                    Saya adalah pemilik sah hewan ini, informasi di atas benar, dan saya bersedia hewan ini diadopsi oleh orang lain melalui PetHaven.
                </label>
                <x-input-error :messages="$errors->get('setuju')" class="mt-2" />
            </div>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <x-primary-button>Kirim Penitipan</x-primary-button>
                <a href="{{ route('penitipan.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
