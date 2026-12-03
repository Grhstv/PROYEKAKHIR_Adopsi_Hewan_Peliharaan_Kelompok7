@extends('pdf._layout')

@php($p = $adopsi->user->adopterProfile)

@section('isi')
    <h2>Data pengajuan</h2>
    <table class="meta">
        <tr><td>No. Pengajuan</td><td>: <strong>{{ $adopsi->nomor }}</strong></td></tr>
        <tr><td>Tanggal pengajuan</td><td>: {{ $adopsi->created_at->translatedFormat('d F Y H:i') }}</td></tr>
        <tr><td>Status</td><td>: {{ ucfirst($adopsi->status) }}</td></tr>
        @if ($tipe === 'persetujuan')
            <tr><td>Disetujui pada</td><td>: {{ $adopsi->diproses_at?->translatedFormat('d F Y H:i') }}</td></tr>
            <tr><td>Disetujui oleh</td><td>: {{ $adopsi->pemroses?->name ?? '-' }}</td></tr>
            @if ($adopsi->catatan_admin)<tr><td>Catatan</td><td>: {{ $adopsi->catatan_admin }}</td></tr>@endif
        @endif
    </table>

    <h2>Data adopter</h2>
    <table class="meta">
        <tr><td>Nama</td><td>: {{ $p?->nama_lengkap ?? $adopsi->user->name }}</td></tr>
        <tr><td>Email</td><td>: {{ $adopsi->user->email }}</td></tr>
        <tr><td>Telepon</td><td>: {{ $adopsi->no_telepon }}</td></tr>
        @if ($p)
            <tr><td>Alamat</td><td>: {{ $p->alamat }}, {{ $p->kecamatan }}, {{ $p->kabupaten_kota }}, {{ $p->provinsi }} {{ $p->kode_pos }}</td></tr>
        @endif
        <tr><td>Tempat tinggal</td><td>: {{ str_replace('_', ' ', ucfirst($adopsi->tempat_tinggal)) }}</td></tr>
        <tr><td>Pengalaman</td><td>: {{ str_replace('_', ' ', ucfirst($adopsi->pengalaman)) }}</td></tr>
    </table>

    <h2>Data hewan</h2>
    <table class="meta">
        <tr><td>Nama</td><td>: {{ $adopsi->hewan->nama }}</td></tr>
        <tr><td>Kategori / ras</td><td>: {{ $adopsi->hewan->kategori->nama ?? '-' }} / {{ $adopsi->hewan->ras ?? 'Campuran' }}</td></tr>
        <tr><td>Jenis kelamin</td><td>: {{ ucfirst($adopsi->hewan->jenis_kelamin) }}</td></tr>
        <tr><td>Umur</td><td>: {{ $adopsi->hewan->umur_label }}</td></tr>
    </table>

    <h2>Alasan adopsi</h2>
    <p style="white-space: pre-line">{{ $adopsi->alasan }}</p>

    <h2>Persetujuan syarat dan ketentuan</h2>
    @if ($adopsi->terms_accepted)
        <p>Adopter menyatakan telah membaca dan menyetujui syarat dan ketentuan adopsi PetHaven versi {{ $adopsi->terms_version }}
        pada {{ $adopsi->terms_accepted_at?->translatedFormat('d F Y H:i') }}, serta bersedia bertanggung jawab atas kesehatan, keselamatan, dan kesejahteraan hewan yang diadopsi.</p>
    @else
        <p>Pengajuan ini dibuat sebelum fitur pencatatan persetujuan syarat dan ketentuan tersedia.</p>
    @endif

    @if ($tipe === 'persetujuan')
        <p style="margin-top:10px">Dokumen ini menyatakan bahwa pengajuan adopsi atas hewan <strong>{{ $adopsi->hewan->nama }}</strong> telah <strong>disetujui</strong> oleh PetHaven.</p>
    @endif
@endsection
