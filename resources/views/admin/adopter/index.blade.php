<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">{{ $rp === 'admin' ? 'Manajemen Adopter' : 'Detail Adopter' }}</h2></x-slot>

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        <form method="GET" class="mb-4 flex gap-2">
            <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama / email adopter" class="rounded-md border-gray-300 text-sm">
            <button class="rounded-md bg-gray-800 px-4 text-sm font-semibold text-white">Cari</button>
        </form>

        <div class="overflow-x-auto rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Telepon</th><th class="px-4 py-3">Profil</th><th class="px-4 py-3">Pengajuan</th><th class="px-4 py-3"></th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($adopters as $u)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $u->name }}</td>
                            <td class="px-4 py-3">{{ $u->email }}</td>
                            <td class="px-4 py-3">{{ $u->adopterProfile?->no_telepon ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $u->adopterProfile ? $u->adopterProfile->statusKelengkapan() : 'Belum diisi' }}</td>
                            <td class="px-4 py-3">{{ $u->adopsis_count }}</td>
                            <td class="px-4 py-3 text-right"><a href="{{ route($rp.'.adopter.show', $u) }}" class="text-[#365b45] hover:underline">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Tidak ada adopter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $adopters->links() }}</div>
    </div>
</x-app-layout>
