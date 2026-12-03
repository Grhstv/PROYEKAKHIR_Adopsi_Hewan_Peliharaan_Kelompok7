<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Evaluasi Pascaadopsi</h2></x-slot>

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-4 flex flex-wrap gap-2 text-sm">
            <a href="{{ route($rp.'.evaluasi.index') }}" class="rounded-full px-4 py-1.5 {{ ! $status ? 'bg-[#365b45] text-white' : 'bg-white text-gray-700 shadow' }}">Semua</a>
            @foreach (\App\Models\AdopsiEvaluasi::STATUS as $k => $l)
                <a href="{{ route($rp.'.evaluasi.index', ['status' => $k]) }}" class="rounded-full px-4 py-1.5 {{ $status === $k ? 'bg-[#365b45] text-white' : 'bg-white text-gray-700 shadow' }}">{{ $l }}</a>
            @endforeach
        </div>

        <div class="space-y-4">
            @forelse ($evaluasis as $e)
                <div class="rounded-lg bg-white p-5 shadow">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <div class="font-semibold text-gray-800">{{ $e->adopsi->hewan->nama }} <span class="font-normal text-gray-500">&middot; adopter {{ $e->adopsi->user->name }}</span></div>
                            <div class="text-sm text-gray-600">Evaluasi ke-{{ $e->urutan }} &middot; jadwal {{ $e->jadwal_at->format('d/m/Y') }}</div>
                        </div>
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">{{ $e->status_label }}</span>
                    </div>

                    @if ($e->laporan_adopter)
                        <p class="mt-3 whitespace-pre-line rounded bg-gray-50 p-3 text-sm text-gray-700"><strong>Laporan adopter ({{ $e->dilaporkan_at?->format('d/m/Y') }}):</strong> {{ $e->laporan_adopter }}</p>
                    @endif

                    <form method="POST" action="{{ route($rp.'.evaluasi.update', $e) }}" class="mt-3 grid gap-2 sm:grid-cols-[180px_1fr_auto]">
                        @csrf @method('PATCH')
                        <select name="status" class="rounded-md border-gray-300 text-sm">
                            @foreach (\App\Models\AdopsiEvaluasi::STATUS as $k => $l)
                                <option value="{{ $k }}" @selected($e->status === $k)>{{ $l }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="catatan_petugas" value="{{ $e->catatan_petugas }}" placeholder="Catatan petugas / tindak lanjut" maxlength="1000" class="rounded-md border-gray-300 text-sm">
                        <button class="rounded-md bg-gray-800 px-4 text-sm font-semibold text-white">Simpan</button>
                    </form>
                </div>
            @empty
                <p class="rounded-lg bg-white p-8 text-center text-gray-500 shadow">Belum ada jadwal evaluasi.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $evaluasis->links() }}</div>
    </div>
</x-app-layout>
