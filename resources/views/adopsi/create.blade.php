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
                <div class="mt-1 text-sm font-semibold text-[#365b45]">Biaya pengganti: {{ $hewan->adoption_fee ? 'Rp'.number_format($hewan->adoption_fee, 0, ',', '.') : 'Tidak ada' }}</div>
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
                <x-text-input id="no_telepon" name="no_telepon" type="text" class="mt-1 block w-full" :value="old('no_telepon')" required />
                <x-input-error :messages="$errors->get('no_telepon')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="tempat_tinggal" value="Tempat tinggal" />
                <select id="tempat_tinggal" name="tempat_tinggal" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    @foreach (['rumah_sendiri' => 'Rumah sendiri', 'kontrakan' => 'Kontrakan', 'kos' => 'Kos', 'apartemen' => 'Apartemen'] as $v => $l)
                        <option value="{{ $v }}" @selected(old('tempat_tinggal') === $v)>{{ $l }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('tempat_tinggal')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="pengalaman" value="Pengalaman memelihara hewan" />
                <select id="pengalaman" name="pengalaman" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    @foreach (['belum_pernah' => 'Belum pernah', 'pernah' => 'Pernah', 'berpengalaman' => 'Berpengalaman'] as $v => $l)
                        <option value="{{ $v }}" @selected(old('pengalaman') === $v)>{{ $l }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('pengalaman')" class="mt-2" />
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
                <a href="{{ route('syarat-ketentuan.show') }}" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-[#365b45] underline decoration-[#9ab29a] underline-offset-4 hover:text-[#294936]">
                    Baca Syarat &amp; Ketentuan PetHaven
                </a>
                <p class="mt-1 text-xs leading-5 text-[#718074]">Pastikan kamu memahami ketentuan penggunaan, proses skrining, dan tanggung jawab adopter sebelum mengirim pengajuan.</p>
                <label class="mt-3 flex items-start gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="setuju_syarat_ketentuan" value="1" required class="mt-1 rounded border-gray-300" @checked(old('setuju_syarat_ketentuan'))>
                    Saya telah membaca dan menyetujui Syarat &amp; Ketentuan PetHaven.
                </label>
                <x-input-error :messages="$errors->get('setuju_syarat_ketentuan')" class="mt-2" />
            </div>

            <div class="flex items-center gap-3">
                <x-primary-button>Kirim Pengajuan</x-primary-button>
                <a href="{{ route('hewan.show', $hewan) }}" class="text-sm text-gray-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
