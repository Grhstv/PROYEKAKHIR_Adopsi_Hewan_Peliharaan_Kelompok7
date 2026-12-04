<x-app-layout>
    <main class="mx-auto max-w-3xl px-5 py-10 sm:px-8">
        <p class="text-xs font-bold uppercase tracking-[.16em] text-[#c87852]">Komunitas penyelamat</p>
        <h1 class="mt-2 font-serif text-4xl font-semibold text-[#263a2f]">Daftar jadi Rescuer / Shelter</h1>
        <p class="mt-3 text-sm leading-6 text-[#718074]">Verifikasi ini membantu adopter mengenal pihak yang merawat hewan. Dokumen hanya dapat dilihat Admin dan tidak ditampilkan ke publik.</p>

        @if ($application)
            <div class="mt-6 rounded-2xl border border-[#dce5d8] bg-white p-5">
                <p class="font-semibold text-[#365b45]">Status: {{ str_replace('_', ' ', ucfirst($application->status)) }}</p>
                @if ($application->rejection_reason)
                    <p class="mt-2 text-sm text-[#7b5b40]">Alasan penolakan: {{ $application->rejection_reason }}</p>
                @endif
                @if ($application->status === \App\Models\RescuerApplication::PENDING || $application->status === \App\Models\RescuerApplication::APPROVED)
                    <p class="mt-2 text-sm text-[#718074]">Pendaftaran Anda sedang diproses atau sudah disetujui.</p>
                @endif
            </div>
        @endif

        @if (! $application || $application->status === \App\Models\RescuerApplication::REJECTED)
            <form method="POST" action="{{ route('rescuer.store') }}" enctype="multipart/form-data" class="mt-7 space-y-5 rounded-2xl border border-[#e5e9e1] bg-white p-6 shadow-sm sm:p-8">
                @csrf
                <div>
                    <label for="account_type" class="text-sm font-semibold text-[#405447]">Jenis akun</label>
                    <select id="account_type" name="account_type" required class="mt-2 w-full rounded-xl border-[#dfe5dc]">
                        <option value="rescuer">Rescuer individu</option>
                        <option value="shelter">Shelter / organisasi</option>
                    </select>
                </div>
                @foreach (['ktp_photo' => 'Foto KTP', 'selfie_ktp' => 'Foto selfie dengan KTP'] as $name => $label)
                    <div>
                        <label for="{{ $name }}" class="text-sm font-semibold text-[#405447]">{{ $label }} (maks. 5 MB)</label>
                        <input id="{{ $name }}" name="{{ $name }}" type="file" accept="image/*" required class="mt-2 block w-full rounded-xl border border-[#dfe5dc] p-3 text-sm">
                        @error($name)<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                @endforeach
                <div>
                    <label for="animal_location_address" class="text-sm font-semibold text-[#405447]">Alamat lengkap lokasi hewan</label>
                    <textarea id="animal_location_address" name="animal_location_address" rows="3" required class="mt-2 w-full rounded-xl border-[#dfe5dc]">{{ old('animal_location_address') }}</textarea>
                    @error('animal_location_address')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="application_reason" class="text-sm font-semibold text-[#405447]">Alasan mendaftar sebagai Rescuer</label>
                    <textarea id="application_reason" name="application_reason" rows="4" maxlength="2000" required class="mt-2 w-full rounded-xl border-[#dfe5dc]">{{ old('application_reason') }}</textarea>
                    @error('application_reason')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="facility_media" class="text-sm font-semibold text-[#405447]">Foto/video kandang atau tempat perawatan (maks. 20 MB)</label>
                    <input id="facility_media" name="facility_media" type="file" accept="image/*,video/mp4,video/quicktime,video/webm" required class="mt-2 block w-full rounded-xl border border-[#dfe5dc] p-3 text-sm">
                    @error('facility_media')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="whatsapp" class="text-sm font-semibold text-[#405447]">Nomor WhatsApp aktif</label>
                    <input id="whatsapp" name="whatsapp" type="tel" value="{{ old('whatsapp') }}" required class="mt-2 w-full rounded-xl border-[#dfe5dc]">
                    @error('whatsapp')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>

                <fieldset class="rounded-xl bg-[#f7f8f4] p-4">
                    <legend class="px-1 text-sm font-bold text-[#365b45]">Pernyataan non-profit (wajib disetujui)</legend>
                    <ul class="mt-2 list-disc space-y-2 pl-5 text-sm leading-5 text-[#657368]">
                        <li>Tidak memperjualbelikan hewan untuk keuntungan komersial; biaya hanya pengganti perawatan/operasional.</li>
                        <li>Mengisi kondisi kesehatan, vaksin, steril, dan karakter hewan secara jujur.</li>
                        <li>Tidak mengunggah satwa liar atau satwa dilindungi.</li>
                        <li>Melakukan skrining kelayakan calon adopter sebelum menyetujui adopsi.</li>
                    </ul>
                    <label class="mt-4 flex items-start gap-3 text-sm text-[#405447]">
                        <input type="checkbox" name="accepted_nonprofit_terms" value="1" required @checked(old('accepted_nonprofit_terms')) class="mt-1 rounded border-[#b9c9b8] text-[#365b45]">
                        Saya membaca dan menyetujui semua syarat di atas.
                    </label>
                    @error('accepted_nonprofit_terms')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </fieldset>
                <button class="rounded-xl bg-[#365b45] px-5 py-3 text-sm font-semibold text-white hover:bg-[#294936]">Kirim untuk verifikasi</button>
            </form>
        @endif
    </main>
</x-app-layout>
