{{-- Rincian profil adopter. Variabel: $profile, $user, opsional $ringkas (sembunyikan data sensitif) --}}
@php
    $ringkas = $ringkas ?? false;
    $baris = fn ($label, $nilai) => ['label' => $label, 'nilai' => ($nilai === null || $nilai === '') ? '-' : $nilai];
    $pribadi = [
        $baris('Nama lengkap', $profile->nama_lengkap),
        $baris('Email', $user->email),
        $baris('Telepon / WhatsApp', $profile->no_telepon),
        $baris('Tanggal lahir', $ringkas ? 'Dirahasiakan' : $profile->tanggal_lahir?->format('d/m/Y')),
        $baris('Pekerjaan', $profile->pekerjaan),
        $baris('Alamat', $profile->alamat),
        $baris('Provinsi', $profile->provinsi),
        $baris('Kabupaten/kota', $profile->kabupaten_kota),
        $baris('Kecamatan', $profile->kecamatan),
        $baris('Kode pos', $profile->kode_pos),
    ];
    $kesiapan = [
        $baris('Jenis tempat tinggal', \App\Models\AdopterProfile::TEMPAT_TINGGAL[$profile->jenis_tempat_tinggal] ?? null),
        $baris('Status kepemilikan', \App\Models\AdopterProfile::STATUS_KEPEMILIKAN[$profile->status_kepemilikan] ?? null),
        $baris('Jumlah anggota keluarga', $profile->jumlah_anggota_keluarga),
        $baris('Persetujuan keluarga', $profile->persetujuan_keluarga ? 'Sudah disetujui' : 'Belum'),
        $baris('Pengalaman memelihara', \App\Models\AdopterProfile::PENGALAMAN[$profile->pengalaman] ?? null),
        $baris('Hewan yang sedang dipelihara', $profile->jumlah_hewan_dipelihara),
    ];
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-center gap-3">
        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $profile->exists && $profile->isComplete() ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
            Kelengkapan profil: {{ $profile->exists ? $profile->statusKelengkapan() : 'Belum diisi' }}
        </span>
    </div>

    <section class="rounded-lg bg-white p-6 shadow">
        <h3 class="mb-4 font-semibold text-gray-800">Informasi pribadi</h3>
        <dl class="grid gap-4 text-sm sm:grid-cols-2">
            @foreach ($pribadi as $r)
                <div><dt class="text-gray-500">{{ $r['label'] }}</dt><dd class="mt-0.5 whitespace-pre-line font-medium text-gray-800">{{ $r['nilai'] }}</dd></div>
            @endforeach
        </dl>
    </section>

    <section class="rounded-lg bg-white p-6 shadow">
        <h3 class="mb-4 font-semibold text-gray-800">Kesiapan adopsi</h3>
        <dl class="grid gap-4 text-sm sm:grid-cols-2">
            @foreach ($kesiapan as $r)
                <div><dt class="text-gray-500">{{ $r['label'] }}</dt><dd class="mt-0.5 font-medium text-gray-800">{{ $r['nilai'] }}</dd></div>
            @endforeach
            <div class="sm:col-span-2"><dt class="text-gray-500">Alasan melakukan adopsi</dt><dd class="mt-0.5 whitespace-pre-line text-gray-800">{{ $profile->alasan_adopsi ?: '-' }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-gray-500">Kesiapan memenuhi kebutuhan hewan</dt><dd class="mt-0.5 whitespace-pre-line text-gray-800">{{ $profile->kesiapan_kebutuhan ?: '-' }}</dd></div>
        </dl>
        @if ($profile->foto_lingkungan)
            <div class="mt-5">
                <div class="mb-2 text-sm text-gray-500">Foto lingkungan tempat tinggal</div>
                <img src="{{ route('adopter.profile.foto', $profile) }}" alt="Foto lingkungan tempat tinggal" class="max-h-72 rounded-md border object-cover">
            </div>
        @endif
    </section>
</div>
