<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">{{ $profile->exists ? 'Edit' : 'Lengkapi' }} Profil Adopter</h2></x-slot>

    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <p class="mb-6 text-sm text-gray-600">
            Data ini hanya dapat dilihat oleh Anda dan petugas/admin shelter yang memproses pengajuan adopsi.
            Kami tidak meminta NIK atau dokumen identitas.
        </p>

        <form method="POST" action="{{ route('adopter.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <section class="rounded-lg bg-white p-6 shadow">
                <h3 class="mb-4 font-semibold text-gray-800">Informasi pribadi</h3>
                <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="nama_lengkap" value="Nama lengkap" />
                <x-text-input id="nama_lengkap" name="nama_lengkap" type="text" class="mt-1 block w-full" :value="old('nama_lengkap', $profile->nama_lengkap)" required />
                <x-input-error :messages="$errors->get('nama_lengkap')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="email_tampil" value="Email" />
                <x-text-input id="email_tampil" type="email" class="mt-1 block w-full bg-gray-50" :value="$user->email" disabled />
                <p class="mt-1 text-xs text-gray-500">Email diubah melalui halaman <a href="{{ route('profile.edit') }}" class="underline">Akun</a>.</p>
            </div>
            <div>
                <x-input-label for="no_telepon" value="Nomor telepon / WhatsApp" />
                <x-text-input id="no_telepon" name="no_telepon" type="text" class="mt-1 block w-full" :value="old('no_telepon', $profile->no_telepon)" required />
                <x-input-error :messages="$errors->get('no_telepon')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="tanggal_lahir" value="Tanggal lahir" />
                <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date" class="mt-1 block w-full" :value="old('tanggal_lahir', $profile->tanggal_lahir?->format('Y-m-d'))" required />
                <x-input-error :messages="$errors->get('tanggal_lahir')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="pekerjaan" value="Pekerjaan" />
                <x-text-input id="pekerjaan" name="pekerjaan" type="text" class="mt-1 block w-full" :value="old('pekerjaan', $profile->pekerjaan)" required />
                <x-input-error :messages="$errors->get('pekerjaan')" class="mt-2" />
            </div>
            <div class="sm:col-span-2">
                <x-input-label for="alamat" value="Alamat lengkap" />
                <textarea id="alamat" name="alamat" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>{{ old('alamat', $profile->alamat) }}</textarea>
                <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="provinsi" value="Provinsi" />
                <x-text-input id="provinsi" name="provinsi" type="text" class="mt-1 block w-full" :value="old('provinsi', $profile->provinsi)" required />
                <x-input-error :messages="$errors->get('provinsi')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="kabupaten_kota" value="Kabupaten / kota" />
                <x-text-input id="kabupaten_kota" name="kabupaten_kota" type="text" class="mt-1 block w-full" :value="old('kabupaten_kota', $profile->kabupaten_kota)" required />
                <x-input-error :messages="$errors->get('kabupaten_kota')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="kecamatan" value="Kecamatan" />
                <x-text-input id="kecamatan" name="kecamatan" type="text" class="mt-1 block w-full" :value="old('kecamatan', $profile->kecamatan)" required />
                <x-input-error :messages="$errors->get('kecamatan')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="kode_pos" value="Kode pos (5 digit)" />
                <x-text-input id="kode_pos" name="kode_pos" type="text" class="mt-1 block w-full" :value="old('kode_pos', $profile->kode_pos)" required inputmode="numeric" maxlength="5" />
                <x-input-error :messages="$errors->get('kode_pos')" class="mt-2" />
            </div>
                </div>
            </section>

            <section class="rounded-lg bg-white p-6 shadow">
                <h3 class="mb-4 font-semibold text-gray-800">Kesiapan adopsi</h3>
                <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="jenis_tempat_tinggal" value="Jenis tempat tinggal" />
                <select id="jenis_tempat_tinggal" name="jenis_tempat_tinggal" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    <option value="">-- Pilih --</option>
                    @foreach (\App\Models\AdopterProfile::TEMPAT_TINGGAL as $v => $l)
                        <option value="{{ $v }}" @selected(old('jenis_tempat_tinggal', $profile->jenis_tempat_tinggal) === $v)>{{ $l }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('jenis_tempat_tinggal')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="status_kepemilikan" value="Status kepemilikan tempat tinggal" />
                <select id="status_kepemilikan" name="status_kepemilikan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    <option value="">-- Pilih --</option>
                    @foreach (\App\Models\AdopterProfile::STATUS_KEPEMILIKAN as $v => $l)
                        <option value="{{ $v }}" @selected(old('status_kepemilikan', $profile->status_kepemilikan) === $v)>{{ $l }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('status_kepemilikan')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="jumlah_anggota_keluarga" value="Jumlah anggota keluarga" />
                <x-text-input id="jumlah_anggota_keluarga" name="jumlah_anggota_keluarga" type="number" class="mt-1 block w-full" :value="old('jumlah_anggota_keluarga', $profile->jumlah_anggota_keluarga)" required min="1" max="50" />
                <x-input-error :messages="$errors->get('jumlah_anggota_keluarga')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="pengalaman" value="Pengalaman memelihara hewan" />
                <select id="pengalaman" name="pengalaman" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    <option value="">-- Pilih --</option>
                    @foreach (\App\Models\AdopterProfile::PENGALAMAN as $v => $l)
                        <option value="{{ $v }}" @selected(old('pengalaman', $profile->pengalaman) === $v)>{{ $l }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('pengalaman')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="jumlah_hewan_dipelihara" value="Jumlah hewan yang sedang dipelihara" />
                <x-text-input id="jumlah_hewan_dipelihara" name="jumlah_hewan_dipelihara" type="number" class="mt-1 block w-full" :value="old('jumlah_hewan_dipelihara', $profile->jumlah_hewan_dipelihara)" required min="0" max="100" />
                <x-input-error :messages="$errors->get('jumlah_hewan_dipelihara')" class="mt-2" />
            </div>
            <div class="flex items-end">
                <label class="flex items-start gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="persetujuan_keluarga" value="1" class="mt-1 rounded border-gray-300" @checked(old('persetujuan_keluarga', $profile->persetujuan_keluarga))>
                    Seluruh anggota keluarga di rumah menyetujui adopsi hewan.
                </label>
            </div>
            <div class="sm:col-span-2"><x-input-error :messages="$errors->get('persetujuan_keluarga')" /></div>
            <div class="sm:col-span-2">
                <x-input-label for="alasan_adopsi" value="Alasan melakukan adopsi (minimal 20 karakter)" />
                <textarea id="alasan_adopsi" name="alasan_adopsi" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>{{ old('alasan_adopsi', $profile->alasan_adopsi) }}</textarea>
                <x-input-error :messages="$errors->get('alasan_adopsi')" class="mt-2" />
            </div>
            <div class="sm:col-span-2">
                <x-input-label for="kesiapan_kebutuhan" value="Kesiapan memenuhi kebutuhan hewan: makanan, biaya dokter hewan, waktu (minimal 20 karakter)" />
                <textarea id="kesiapan_kebutuhan" name="kesiapan_kebutuhan" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>{{ old('kesiapan_kebutuhan', $profile->kesiapan_kebutuhan) }}</textarea>
                <x-input-error :messages="$errors->get('kesiapan_kebutuhan')" class="mt-2" />
            </div>
            <div class="sm:col-span-2">
                <x-input-label for="foto_lingkungan" value="Foto lingkungan tempat tinggal (opsional, maks. 2 MB)" />
                <input id="foto_lingkungan" name="foto_lingkungan" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm">
                @if ($profile->foto_lingkungan)
                    <p class="mt-1 text-xs text-gray-500">Foto sudah tersimpan. Unggah file baru untuk menggantinya.</p>
                @endif
                <x-input-error :messages="$errors->get('foto_lingkungan')" class="mt-2" />
            </div>
                </div>
            </section>

            <div class="flex items-center gap-3">
                <x-primary-button>Simpan profil</x-primary-button>
                <a href="{{ route('adopter.profile.show') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
