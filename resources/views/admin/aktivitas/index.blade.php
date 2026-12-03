<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Riwayat Aktivitas</h2></x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <form method="GET" class="mb-4 flex flex-wrap gap-2">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari deskripsi" class="rounded-md border-gray-300 text-sm">
            <select name="aksi" class="rounded-md border-gray-300 text-sm">
                <option value="">Semua aksi</option>
                @foreach ($daftarAksi as $k => $l)
                    <option value="{{ $k }}" @selected(request('aksi') === $k)>{{ $l }}</option>
                @endforeach
            </select>
            <input type="date" name="dari" value="{{ request('dari') }}" class="rounded-md border-gray-300 text-sm" aria-label="Dari tanggal">
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="rounded-md border-gray-300 text-sm" aria-label="Sampai tanggal">
            <button class="rounded-md bg-gray-800 px-4 text-sm font-semibold text-white">Filter</button>
            <a href="{{ route('admin.laporan.pdf', ['jenis' => 'aktivitas'] + request()->only(['dari', 'sampai'])) }}" class="rounded-md bg-[#365b45] px-4 py-2 text-sm font-semibold text-white">Cetak PDF</a>
        </form>

        <div class="overflow-x-auto rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr><th class="px-3 py-3">Waktu</th><th class="px-3 py-3">Pengguna</th><th class="px-3 py-3">Aksi</th><th class="px-3 py-3">Keterangan</th><th class="px-3 py-3">IP</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($logs as $l)
                        <tr>
                            <td class="whitespace-nowrap px-3 py-3">{{ $l->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-3 py-3">{{ $l->user?->name ?? '-' }}</td>
                            <td class="px-3 py-3">{{ $l->aksi_label }}</td>
                            <td class="px-3 py-3">{{ $l->deskripsi }}</td>
                            <td class="px-3 py-3 text-gray-500">{{ $l->ip_address ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-8 text-center text-gray-500">Belum ada aktivitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $logs->links() }}</div>
    </div>
</x-app-layout>
