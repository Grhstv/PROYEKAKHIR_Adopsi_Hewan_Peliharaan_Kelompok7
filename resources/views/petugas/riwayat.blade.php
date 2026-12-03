<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Riwayat Pekerjaan</h2></x-slot>

    <div class="mx-auto max-w-5xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
        <section>
            <h3 class="mb-3 font-semibold text-gray-800">Pengajuan yang saya proses</h3>
            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600"><tr><th class="px-3 py-3">No.</th><th class="px-3 py-3">Adopter</th><th class="px-3 py-3">Hewan</th><th class="px-3 py-3">Status</th><th class="px-3 py-3">Diproses</th></tr></thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($diproses as $a)
                            <tr>
                                <td class="px-3 py-3">{{ $a->nomor }}</td>
                                <td class="px-3 py-3">{{ $a->user->name }}</td>
                                <td class="px-3 py-3">{{ $a->hewan->nama }}</td>
                                <td class="px-3 py-3"><x-badge :status="$a->status" /></td>
                                <td class="px-3 py-3">{{ $a->diproses_at?->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-3 py-8 text-center text-gray-500">Belum ada pengajuan yang Anda proses.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $diproses->links() }}</div>
        </section>

        <section>
            <h3 class="mb-3 font-semibold text-gray-800">Aktivitas saya</h3>
            <ul class="divide-y rounded-lg bg-white text-sm shadow">
                @forelse ($aktivitas as $l)
                    <li class="p-3"><div class="text-gray-800">{{ $l->deskripsi }}</div><div class="text-xs text-gray-500">{{ $l->aksi_label }} &middot; {{ $l->created_at->format('d/m/Y H:i') }}</div></li>
                @empty
                    <li class="p-6 text-center text-gray-500">Belum ada aktivitas.</li>
                @endforelse
            </ul>
            <div class="mt-3">{{ $aktivitas->links() }}</div>
        </section>
    </div>
</x-app-layout>
