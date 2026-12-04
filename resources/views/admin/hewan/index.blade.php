<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">{{ $isModerationQueue ? 'Verifikasi Hewan Rescuer' : 'Kelola Hewan' }}</h2>
            @unless ($isModerationQueue)
                <a href="{{ route('admin.hewan.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">+ Tambah Hewan</a>
            @endunless
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form method="GET" class="mb-4 flex flex-wrap gap-2">
            @if ($isModerationQueue)
                <input type="hidden" name="moderasi" value="pending_review">
            @endif
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama / ras" class="rounded-md border-gray-300 text-sm">
            <select name="kategori" class="rounded-md border-gray-300 text-sm">
                <option value="">Semua jenis</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}" @selected((string) request('kategori') === (string) $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
            <button class="rounded-md bg-gray-800 px-4 text-sm font-semibold text-white">Filter</button>
        </form>

        <div class="overflow-x-auto rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Foto</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Jenis</th>
                        @if ($isModerationQueue)
                            <th class="px-4 py-3">Rescuer</th>
                        @endif
                        <th class="px-4 py-3">Kelamin</th>
                        <th class="px-4 py-3">Umur</th>
                        @unless ($isModerationQueue)
                            <th class="px-4 py-3">Status</th>
                        @endunless
                        <th class="px-4 py-3">Moderasi</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($hewans as $h)
                        <tr>
                            <td class="px-4 py-3"><img src="{{ $h->foto_src }}" alt="" class="h-12 w-12 rounded object-cover"></td>
                            <td class="px-4 py-3 font-medium">{{ $h->nama }}<div class="text-xs text-gray-500">{{ $h->ras ?? '-' }}</div></td>
                            <td class="px-4 py-3">{{ $h->kategori->nama }}</td>
                            @if ($isModerationQueue)
                                <td class="px-4 py-3">{{ $h->rescuer?->name ?? '-' }}</td>
                            @endif
                            <td class="px-4 py-3">{{ ucfirst($h->jenis_kelamin) }}</td>
                            <td class="px-4 py-3">{{ $h->umur_label }}</td>
                            @unless ($isModerationQueue)
                                <td class="px-4 py-3"><x-badge :status="$h->status" /></td>
                            @endunless
                            <td class="px-4 py-3">
                                <span class="text-xs font-semibold {{ $h->moderation_status === 'approved' ? 'text-green-700' : ($h->moderation_status === 'rejected' ? 'text-red-700' : 'text-amber-700') }}">{{ str_replace('_', ' ', $h->moderation_status) }}</span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @if ($isModerationQueue)
                                    <details class="text-left whitespace-normal">
                                        <summary class="cursor-pointer font-semibold text-[#365b45]">Detail</summary>
                                        <div class="mt-2 max-w-md space-y-1 text-xs text-gray-600">
                                            <p><strong>Kondisi kesehatan:</strong> {{ $h->kesehatan }}</p>
                                            <p><strong>Deskripsi:</strong> {{ $h->deskripsi }}</p>
                                            <p><strong>Warna:</strong> {{ $h->warna ?: '-' }}</p>
                                            <p><strong>Vaksin:</strong> {{ $h->sudah_vaksin ? 'Sudah' : 'Belum' }} · <strong>Steril:</strong> {{ $h->sudah_steril ? 'Sudah' : 'Belum' }}</p>
                                            @if ($h->moderation_reason)
                                                <p class="text-red-700"><strong>Alasan penolakan:</strong> {{ $h->moderation_reason }}</p>
                                            @endif
                                        </div>
                                    </details>
                                    @if ($h->moderation_status === 'pending_review')
                                        <form method="POST" action="{{ route('admin.hewan.moderate', $h) }}" class="mt-2">
                                            @csrf
                                            <input type="hidden" name="decision" value="approved">
                                            <button class="rounded bg-green-700 px-3 py-1.5 text-xs font-semibold text-white">Setujui</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.hewan.moderate', $h) }}" class="mt-2 flex flex-col gap-1">
                                            @csrf
                                            <input type="hidden" name="decision" value="rejected">
                                            <input name="moderation_reason" required placeholder="Alasan penolakan" class="w-36 rounded border-gray-300 text-xs">
                                            <button class="rounded border border-red-300 px-3 py-1.5 text-xs font-semibold text-red-700">Tolak</button>
                                        </form>
                                    @endif
                                @else
                                    <a href="{{ route('admin.hewan.edit', $h) }}" class="text-indigo-600 hover:underline">Ubah</a>
                                    <form method="POST" action="{{ route('admin.hewan.destroy', $h) }}" class="inline" onsubmit="return confirm('Hapus {{ e($h->nama) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="ms-3 text-red-600 hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-8 text-center text-gray-500">{{ $isModerationQueue ? 'Belum ada pengajuan hewan Rescuer yang menunggu verifikasi.' : 'Belum ada data.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $hewans->links() }}</div>
    </div>
</x-app-layout>
