<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Ajukan Adopsi: {{ $hewan->nama }}</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6 flex items-center gap-4 rounded-xl border border-[#e5e9e1] bg-white p-4 shadow-sm">
            <img src="{{ $hewan->foto_src }}" alt="Foto {{ $hewan->nama }}" class="h-20 w-20 rounded-md object-cover">
            <div>
                <div class="font-semibold text-gray-800">{{ $hewan->nama }}</div>
                <div class="text-sm text-gray-500">{{ $hewan->kategori->nama }} &middot; {{ $hewan->ras ?? 'Campuran' }} &middot; {{ $hewan->umur_label }}</div>
                <div class="mt-1 text-sm font-semibold text-[#365b45]">
                    @if ($hewan->pemilik_id && $hewan->tipe_iklan === \App\Models\Hewan::BERBAYAR)
                        Harga: Rp {{ number_format($hewan->harga, 0, ',', '.') }}
                    @else
                        Biaya pengganti: {{ $hewan->adoption_fee ? 'Rp'.number_format($hewan->adoption_fee, 0, ',', '.') : 'Tidak ada' }}
                    @endif
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('adopsi.store', $hewan) }}" class="space-y-5 rounded-xl border border-[#e5e9e1] bg-white p-6 shadow-sm">
            @csrf
            @if($referralCode)
                <input type="hidden" name="referral_code" value="{{ $referralCode }}">
                <p class="rounded-xl bg-[#edf4eb] p-3 text-sm text-[#4c7552]">Tautan referral Pet Ambassador tercatat untuk pengajuan ini.</p>
            @endif

            <div>
                <x-input-label for="no_telepon" value="Nomor telepon / WhatsApp" />
                <x-text-input id="no_telepon" name="no_telepon" type="text" class="mt-1 block w-full" :value="old('no_telepon', Auth::user()->adopterProfile?->no_telepon)" required />
                <x-input-error :messages="$errors->get('no_telepon')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="tempat_tinggal" value="Tempat tinggal" />
                <select id="tempat_tinggal" name="tempat_tinggal" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    @foreach (['rumah_sendiri' => 'Rumah sendiri', 'kontrakan' => 'Kontrakan', 'kos' => 'Kos', 'apartemen' => 'Apartemen'] as $v => $l)
                        <option value="{{ $v }}" @selected(old('tempat_tinggal', Auth::user()->adopterProfile?->jenis_tempat_tinggal) === $v)>{{ $l }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('tempat_tinggal')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="pengalaman" value="Pengalaman memelihara hewan" />
                <select id="pengalaman" name="pengalaman" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    @foreach (['belum_pernah' => 'Belum pernah', 'pernah' => 'Pernah', 'berpengalaman' => 'Berpengalaman'] as $v => $l)
                        <option value="{{ $v }}" @selected(old('pengalaman', Auth::user()->adopterProfile?->pengalaman) === $v)>{{ $l }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('pengalaman')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="jumlah_anggota_keluarga" value="Jumlah anggota keluarga di rumah" />
                <x-text-input id="jumlah_anggota_keluarga" name="jumlah_anggota_keluarga" type="number" min="1" max="50" class="mt-1 block w-full" :value="old('jumlah_anggota_keluarga', Auth::user()->adopterProfile?->jumlah_anggota_keluarga)" required />
                <x-input-error :messages="$errors->get('jumlah_anggota_keluarga')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="jumlah_hewan_dipelihara" value="Jumlah hewan yang sedang dipelihara" />
                <x-text-input id="jumlah_hewan_dipelihara" name="jumlah_hewan_dipelihara" type="number" min="0" max="100" class="mt-1 block w-full" :value="old('jumlah_hewan_dipelihara', Auth::user()->adopterProfile?->jumlah_hewan_dipelihara)" required />
                <x-input-error :messages="$errors->get('jumlah_hewan_dipelihara')" class="mt-2" />
            </div>

            <div>
                <label class="flex items-start gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="persetujuan_keluarga" value="1" required class="mt-1 rounded border-gray-300" @checked(old('persetujuan_keluarga', Auth::user()->adopterProfile?->persetujuan_keluarga))>
                    Seluruh anggota keluarga di rumah menyetujui rencana adopsi ini.
                </label>
                <x-input-error :messages="$errors->get('persetujuan_keluarga')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="kesiapan_kebutuhan" value="Kesiapan memenuhi kebutuhan hewan" />
                <textarea id="kesiapan_kebutuhan" name="kesiapan_kebutuhan" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>{{ old('kesiapan_kebutuhan', Auth::user()->adopterProfile?->kesiapan_kebutuhan) }}</textarea>
                <x-input-error :messages="$errors->get('kesiapan_kebutuhan')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="alasan" value="Alasan ingin mengadopsi (minimal 20 karakter)" />
                <textarea id="alasan" name="alasan" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>{{ old('alasan') }}</textarea>
                <x-input-error :messages="$errors->get('alasan')" class="mt-2" />
            </div>

            <div>
                <label class="flex items-start gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="setuju" value="1" class="mt-1 rounded border-gray-300" @checked(old('setuju'))>
                    Saya sanggup merawat hewan ini seumur hidupnya, bersedia menjalani skrining, dan memahami biaya pengganti yang tercantum di atas jika ada.
                </label>
                <x-input-error :messages="$errors->get('setuju')" class="mt-2" />
            </div>

            <div class="rounded-xl border border-[#e5e9e1] bg-[#f7f8f4] p-4">
                <h3 class="text-sm font-bold text-[#3a4d3e]">Syarat dan ketentuan PetHaven · Versi {{ $terms['version'] }}</h3>
                <article class="mt-3 whitespace-pre-line text-sm leading-6 text-[#68766b]">{{ $terms['content'] }}</article>
                <label class="mt-3 flex items-start gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="setuju_syarat" value="1" required class="mt-1 rounded border-gray-300" @checked(old('setuju_syarat'))>
                    Saya telah membaca dan menyetujui Syarat &amp; Ketentuan PetHaven.
                </label>
                <x-input-error :messages="$errors->get('setuju_syarat')" class="mt-2" />
            </div>

            <p class="rounded-xl bg-[#f7f8f4] p-4 text-sm leading-6 text-[#68766b]">
                Nama, nomor WhatsApp, alamat, dan informasi kesiapan dari profilmu akan dibagikan kepada pemilik hewan untuk meninjau pengajuan ini.
            </p>

            <div class="flex items-center gap-3">
                <x-primary-button>Kirim Pengajuan</x-primary-button>
                <a href="{{ route('hewan.show', $hewan) }}" class="text-sm text-gray-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
