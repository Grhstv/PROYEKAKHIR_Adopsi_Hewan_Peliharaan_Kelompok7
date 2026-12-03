<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Verifikasi Penitipan Hewan</h2></x-slot>

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-4 flex flex-wrap gap-2 text-sm">
            @foreach (['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'dibatalkan' => 'Dibatalkan', 'semua' => 'Semua'] as $v => $l)
                <a href="{{ route($rp.'.penitipan.index', ['status' => $v]) }}" class="rounded-full px-4 py-1.5 {{ $status === $v ? 'bg-[#365b45] text-white' : 'bg-white text-gray-700 shadow' }}">{{ $l }}</a>
            @endforeach
        </div>

        <div class="space-y-4">
            @forelse ($penitipans as $p)
                <div class="rounded-lg bg-white p-5 shadow">
                    <div class="flex flex-col gap-4 sm:flex-row">
                        @if ($p->foto_url)
                            <img src="{{ $p->foto_url }}" alt="Foto {{ $p->nama }}" class="h-32 w-32 shrink-0 rounded-md object-cover">
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div>
                                    <div class="font-semibold text-gray-800">{{ $p->nama }} <span class="font-normal text-gray-500">&middot; {{ $p->kategori->nama }}{{ $p->ras ? ' / '.$p->ras : '' }}</span></div>
                                    <div class="text-sm text-gray-600">Pemilik: {{ $p->user->name }} &middot; {{ $p->user->email }} &middot; {{ $p->user->adopterProfile?->no_telepon ?? '-' }}</div>
                                </div>
                                <div class="text-right text-sm text-gray-500"><x-badge :status="$p->status" /><div class="mt-1">{{ $p->created_at->format('d/m/Y H:i') }}</div></div>
                            </div>
                            <dl class="mt-3 grid gap-2 text-sm sm:grid-cols-4">
                                <div><dt class="text-gray-500">Kelamin</dt><dd>{{ ucfirst($p->jenis_kelamin) }}</dd></div>
                                <div><dt class="text-gray-500">Umur</dt><dd>{{ $p->umur_bulan }} bulan</dd></div>
                                <div><dt class="text-gray-500">Vaksin</dt><dd>{{ $p->sudah_vaksin ? 'Sudah' : 'Belum' }}</dd></div>
                                <div><dt class="text-gray-500">Steril</dt><dd>{{ $p->sudah_steril ? 'Sudah' : 'Belum' }}</dd></div>
                            </dl>
                            <p class="mt-3 whitespace-pre-line rounded bg-gray-50 p-3 text-sm text-gray-700">{{ $p->deskripsi }}</p>
                            @if ($p->kesehatan)<p class="mt-2 text-sm text-gray-600"><strong>Kesehatan:</strong> {{ $p->kesehatan }}</p>@endif
                            <p class="mt-2 text-sm text-gray-600"><strong>Alasan menitipkan:</strong> {{ $p->alasan_titip }}</p>
                            @if ($p->catatan_petugas)<p class="mt-2 text-sm text-gray-600"><strong>Catatan admin:</strong> {{ $p->catatan_petugas }}</p>@endif
                            @if ($p->pemroses)<p class="mt-1 text-xs text-gray-500">Diproses oleh {{ $p->pemroses->name }} pada {{ $p->diproses_at?->format('d/m/Y H:i') }}</p>@endif
                        </div>
                    </div>

                    @if ($p->status === 'menunggu')
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            <form method="POST" action="{{ route($rp.'.penitipan.setujui', $p) }}" class="flex gap-2">
                                @csrf
                                <input type="text" name="catatan_admin" placeholder="Catatan admin (opsional)" maxlength="500" class="w-full rounded-md border-gray-300 text-sm">
                                <button class="rounded-md bg-green-600 px-4 text-sm font-semibold text-white hover:bg-green-500">Setujui</button>
                            </form>
                            <form method="POST" action="{{ route($rp.'.penitipan.tolak', $p) }}" class="flex gap-2">
                                @csrf
                                <input type="text" name="catatan_admin" placeholder="Alasan penolakan (wajib)" maxlength="500" required class="w-full rounded-md border-gray-300 text-sm">
                                <button class="rounded-md bg-red-600 px-4 text-sm font-semibold text-white hover:bg-red-500">Tolak</button>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <p class="rounded-lg bg-white p-8 text-center text-gray-500 shadow">Tidak ada penitipan pada kategori ini.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $penitipans->links() }}</div>
    </div>
</x-app-layout>
