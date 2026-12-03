@extends('pdf._layout')

@section('isi')
    <table class="data">
        <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Keterangan</th></tr></thead>
        <tbody>
            @forelse ($logs as $l)
                <tr>
                    <td>{{ $l->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $l->user?->name ?? '-' }}</td>
                    <td>{{ $l->aksi_label }}</td>
                    <td>{{ $l->deskripsi }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="kosong">Tidak ada aktivitas pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if ($logs->count() >= 1000)
        <div class="sub">Menampilkan 1.000 aktivitas terbaru. Persempit periode untuk melihat lebih banyak.</div>
    @endif
@endsection
