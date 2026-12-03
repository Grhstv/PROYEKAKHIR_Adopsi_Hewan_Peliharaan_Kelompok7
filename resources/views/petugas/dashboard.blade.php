<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Dashboard Petugas</h2></x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ([
                ['Hewan yang dikelola', $totalHewan], ['Menunggu verifikasi', $totalMenunggu],
                ['Pengajuan disetujui', $totalDisetujui], ['Pengajuan ditolak', $totalDitolak],
                ['Evaluasi perlu ditinjau', $evaluasiTertunda],
            ] as [$label, $nilai])
                <div class="rounded-lg bg-white p-5 shadow">
                    <div class="text-3xl font-bold text-[#365b45]">{{ $nilai }}</div>
                    <div class="text-sm text-gray-500">{{ $label }}</div>
                </div>
            @endforeach
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <div class="rounded-lg bg-white p-6 shadow">
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">Pengajuan terbaru</h3>
                    <a href="{{ route('petugas.pengajuan.index') }}" class="text-sm text-[#365b45] hover:underline">Verifikasi pengajuan</a>
                </div>
                <ul class="mt-4 divide-y text-sm">
                    @forelse ($terbaru as $a)
                        <li class="flex items-center justify-between gap-3 py-3">
                            <span><strong>{{ $a->user->name }}</strong> &rarr; {{ $a->hewan->nama }}</span>
                            <x-badge :status="$a->status" />
                        </li>
                    @empty
                        <li class="py-3 text-gray-500">Belum ada pengajuan.</li>
                    @endforelse
                </ul>
            </div>

            <div class="rounded-lg bg-white p-6 shadow">
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">Aktivitas saya</h3>
                    <a href="{{ route('petugas.riwayat.index') }}" class="text-sm text-[#365b45] hover:underline">Riwayat pekerjaan</a>
                </div>
                <ul class="mt-4 divide-y text-sm">
                    @forelse ($aktivitas as $l)
                        <li class="py-3">
                            <div class="text-gray-800">{{ $l->deskripsi }}</div>
                            <div class="text-xs text-gray-500">{{ $l->aksi_label }} &middot; {{ $l->created_at->format('d/m/Y H:i') }}</div>
                        </li>
                    @empty
                        <li class="py-3 text-gray-500">Belum ada aktivitas.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
