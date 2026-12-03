@extends('pdf._layout')

@section('isi')
    <table class="data">
        <thead>
            <tr><th>No</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Kota/Kab.</th><th>Tempat tinggal</th><th>Profil</th><th>Pengajuan</th></tr>
        </thead>
        <tbody>
            @forelse ($adopters as $i => $u)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $u->adopterProfile?->nama_lengkap ?? $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->adopterProfile?->no_telepon ?? '-' }}</td>
                    <td>{{ $u->adopterProfile?->kabupaten_kota ?? '-' }}</td>
                    <td>{{ \App\Models\AdopterProfile::TEMPAT_TINGGAL[$u->adopterProfile?->jenis_tempat_tinggal] ?? '-' }}</td>
                    <td>{{ $u->adopterProfile ? $u->adopterProfile->statusKelengkapan() : 'Belum diisi' }}</td>
                    <td>{{ $u->adopsis_count }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="kosong">Tidak ada data adopter.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
