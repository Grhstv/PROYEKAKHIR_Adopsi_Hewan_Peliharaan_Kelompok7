@extends('pdf._layout')

@section('isi')
    <table class="ringkas">
        <tr>
            <td><div class="angka">{{ $hewans->count() }}</div>Total hewan</td>
            <td><div class="angka">{{ $hewans->where('status', 'tersedia')->count() }}</div>Tersedia</td>
            <td><div class="angka">{{ $hewans->where('status', 'teradopsi')->count() }}</div>Teradopsi</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr><th>No</th><th>Nama</th><th>Kategori</th><th>Ras</th><th>Kelamin</th><th>Umur</th><th>Vaksin</th><th>Steril</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse ($hewans as $i => $h)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $h->nama }}</td>
                    <td>{{ $h->kategori->nama ?? '-' }}</td>
                    <td>{{ $h->ras ?? '-' }}</td>
                    <td>{{ ucfirst($h->jenis_kelamin) }}</td>
                    <td>{{ $h->umur_label }}</td>
                    <td>{{ $h->sudah_vaksin ? 'Ya' : 'Belum' }}</td>
                    <td>{{ $h->sudah_steril ? 'Ya' : 'Belum' }}</td>
                    <td>{{ ucfirst($h->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="kosong">Tidak ada data hewan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Riwayat bertambah dan berkurang hewan</h2>
    <table class="data">
        <thead><tr><th>Tanggal</th><th>Hewan</th><th>Perubahan</th><th>Petugas</th><th>Keterangan</th></tr></thead>
        <tbody>
            @forelse ($mutations as $m)
                <tr>
                    <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $m->nama_hewan }}</td>
                    <td>{{ ucfirst($m->jenis) }}</td>
                    <td>{{ $m->user?->name ?? '-' }}</td>
                    <td>{{ $m->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="kosong">Belum ada riwayat.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
