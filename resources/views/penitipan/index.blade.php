<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold text-gray-800">Hewan yang Saya Titipkan</h2>
            <a href="{{ route('penitipan.create') }}" class="rounded-md bg-[#365b45] px-4 py-2 text-sm font-semibold text-white hover:bg-[#294936]">+ Titip Hewan</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="overflow-x-auto rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr><th class="px-4 py-3">Hewan</th><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Catatan petugas</th><th class="px-4 py-3"></th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($penitipans as $p)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $p->nama }}<div class="text-xs text-gray-500">{{ $p->kategori->nama }}</div></td>
                            <td class="px-4 py-3">{{ $p->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3"><x-badge :status="$p->status" /></td>
                            <td class="px-4 py-3 text-gray-600">{{ $p->catatan_petugas ?? '-' }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @if ($p->hewan_id)
                                    <a href="{{ route('hewan.show', $p->hewan_id) }}" class="text-[#365b45] hover:underline">Lihat di katalog</a>
                                @endif
                                @if ($p->status === 'menunggu')
                                    <form method="POST" action="{{ route('penitipan.destroy', $p) }}" class="inline" onsubmit="return confirm('Batalkan penitipan ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:underline">Batalkan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada penitipan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $penitipans->links() }}</div>
    </div>
</x-app-layout>
