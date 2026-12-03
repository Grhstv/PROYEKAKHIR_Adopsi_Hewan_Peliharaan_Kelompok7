<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Dashboard Admin</h2></x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Total hewan', $totalHewan], ['Hewan tersedia', $totalTersedia], ['Hewan teradopsi', $totalTeradopsi],
                ['Total customer', $totalAdopter], ['Penjual terverifikasi', $totalPenjual], ['Pengajuan menunggu', $totalMenunggu],
                ['Penjual menunggu verifikasi', $totalMenungguPenjual],
            ] as [$label, $nilai])
                <div class="rounded-lg bg-white p-5 shadow">
                    <div class="text-3xl font-bold text-[#365b45]">{{ $nilai }}</div>
                    <div class="text-sm text-gray-500">{{ $label }}</div>
                </div>

            @endforeach
        </div>

        <div class="mt-5 rounded-lg border border-[#e6e8df] bg-white p-5 shadow">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="font-semibold text-gray-800">Pemeriksaan akun penjual</h3>
                    <p class="mt-1 text-sm text-gray-500">Tinjau profil, pengalaman, lingkungan, dan persetujuan sebelum mengaktifkan akses listing.</p>
                </div>
                <a href="{{ route('admin.pengajuan-penjual.index', ['status' => 'menunggu']) }}" class="rounded-lg bg-[#365b45] px-4 py-2 text-sm font-semibold text-white hover:bg-[#294936]">Buka antrean ({{ $totalMenungguPenjual }})</a>
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="font-semibold text-gray-800">Grafik pengajuan adopsi (6 bulan)</h3>
                @php($maks = max(1, $grafikPengajuan->max('total')))
                <div class="mt-4 flex h-44 items-end gap-3">
                    @foreach ($grafikPengajuan as $g)
                        <div class="flex flex-1 flex-col items-center justify-end gap-1">
                            <span class="text-xs font-semibold text-gray-600">{{ $g['total'] }}</span>
                            <div class="w-full rounded-t bg-[#52735c]" style="height: {{ max(4, $g['total'] / $maks * 100) }}%"></div>
                            <span class="text-[11px] text-gray-500">{{ $g['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="font-semibold text-gray-800">Grafik kategori hewan</h3>
                @php($maksK = max(1, $grafikKategori->max('hewans_count')))
                <ul class="mt-4 space-y-3 text-sm">
                    @forelse ($grafikKategori as $k)
                        <li>
                            <div class="flex justify-between"><span>{{ $k->nama }}</span><span class="font-semibold">{{ $k->hewans_count }}</span></div>
                            <div class="mt-1 h-2 rounded bg-gray-100"><div class="h-2 rounded bg-[#d77d55]" style="width: {{ $k->hewans_count / $maksK * 100 }}%"></div></div>
                        </li>
                    @empty
                        <li class="text-gray-500">Belum ada kategori.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <div class="rounded-lg bg-white p-6 shadow">
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">Pengajuan menunggu keputusan</h3>
                    <a href="{{ route('admin.pengajuan.index') }}" class="text-sm text-[#365b45] hover:underline">Kelola semua</a>
                </div>
                <ul class="mt-4 divide-y text-sm">
                    @forelse ($terbaru as $a)
                        <li class="flex items-center justify-between py-3">
                            <span><strong>{{ $a->user->name }}</strong> mengajukan <strong>{{ $a->hewan->nama }}</strong></span>
                            <span class="text-gray-500">{{ $a->created_at->format('d/m/Y H:i') }}</span>
                        </li>
                    @empty
                        <li class="py-3 text-gray-500">Tidak ada pengajuan yang menunggu.</li>
                    @endforelse
                </ul>
            </div>

            <div class="rounded-lg bg-white p-6 shadow">
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">Aktivitas terbaru</h3>
                    <a href="{{ route('admin.aktivitas.index') }}" class="text-sm text-[#365b45] hover:underline">Lihat riwayat</a>
                </div>
                <ul class="mt-4 divide-y text-sm">
                    @forelse ($aktivitas as $l)
                        <li class="py-3">
                            <div class="text-gray-800">{{ $l->deskripsi }}</div>
                            <div class="text-xs text-gray-500">{{ $l->aksi_label }} &middot; {{ $l->created_at->format('d/m/Y H:i') }}</div>
                        </li>
                    @empty
                        <li class="py-3 text-gray-500">Belum ada aktivitas tercatat.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
