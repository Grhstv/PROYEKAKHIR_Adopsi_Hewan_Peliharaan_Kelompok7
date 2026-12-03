@extends('pdf._layout')

@section('isi')
    <table class="ringkas">
        <tr>
            @foreach (['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'dibatalkan' => 'Dibatalkan'] as $k => $l)
                <td><div class="angka">{{ $ringkasan[$k] }}</div>{{ $l }}</td>
            @endforeach
            <td><div class="angka">{{ $adopsis->count() }}</div>Total</td>
        </tr>
    </table>

    @if (($statusDipilih ?? null) && $statusDipilih !== 'semua')
        <div class="sub">Filter status: {{ ucfirst($statusDipilih) }}</div>
    @endif

    <table class="data">
        <thead>
            <tr><th>No</th><th>No. Pengajuan</th><th>Adopter</th><th>Hewan</th><th>Tanggal</th><th>Status</th><th>Diproses oleh</th><th>Catatan</th></tr>
        </thead>
        <tbody>
            @forelse ($adopsis as $i => $a)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $a->nomor }}</td>
                    <td>{{ $a->user->name }}</td>
                    <td>{{ $a->hewan->nama }}<br><span style="color:#777">{{ $a->hewan->kategori->nama ?? '' }}</span></td>
                    <td>{{ $a->created_at->format('d/m/Y') }}</td>
                    <td>{{ ucfirst($a->status) }}</td>
                    <td>{{ $a->pemroses?->name ?? '-' }}</td>
                    <td>{{ $a->catatan_admin ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="kosong">Tidak ada data pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
