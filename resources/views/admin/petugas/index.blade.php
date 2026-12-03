<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Manajemen Petugas</h2>
            <a href="{{ route('admin.petugas.create') }}" class="rounded-md bg-[#365b45] px-4 py-2 text-sm font-semibold text-white hover:bg-[#294936]">+ Tambah Petugas</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <form method="GET" class="mb-4 flex gap-2">
            <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama / email petugas" class="rounded-md border-gray-300 text-sm">
            <button class="rounded-md bg-gray-800 px-4 text-sm font-semibold text-white">Cari</button>
        </form>
        <div class="overflow-x-auto rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-gray-600"><tr><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Dibuat</th><th class="px-4 py-3"></th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($petugas as $p)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $p->name }}</td>
                            <td class="px-4 py-3">{{ $p->email }}</td>
                            <td class="px-4 py-3">{{ $p->created_at?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.petugas.edit', $p) }}" class="text-[#365b45] hover:underline">Ubah</a>
                                <form method="POST" action="{{ route('admin.petugas.destroy', $p) }}" class="inline" onsubmit="return confirm('Hapus akun {{ e($p->name) }}?')">
                                    @csrf @method('DELETE')
                                    <button class="ms-3 text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada petugas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $petugas->links() }}</div>
    </div>
</x-app-layout>
