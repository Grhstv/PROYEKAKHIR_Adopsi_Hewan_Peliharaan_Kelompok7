<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Evaluasi Hewan Adopsi Saya</h2></x-slot>

    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="space-y-4">
            @forelse ($evaluasis as $e)
                <div class="rounded-lg bg-white p-5 shadow">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <div class="font-semibold text-gray-800">{{ $e->adopsi->hewan->nama }}</div>
                            <div class="text-sm text-gray-600">Evaluasi ke-{{ $e->urutan }} &middot; jadwal {{ $e->jadwal_at->format('d/m/Y') }}</div>
                        </div>
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">{{ $e->status_label }}</span>
                    </div>

                    @if ($e->catatan_petugas)
                        <p class="mt-3 rounded bg-[#f3f5ef] p-3 text-sm text-gray-700"><strong>Tindak lanjut petugas:</strong> {{ $e->catatan_petugas }}</p>
                    @endif

                    @if ($e->status !== \App\Models\AdopsiEvaluasi::SELESAI)
                        <form method="POST" action="{{ route('evaluasi.saya.update', $e) }}" class="mt-3">
                            @csrf @method('PATCH')
                            <label for="laporan_{{ $e->id }}" class="text-sm text-gray-600">Kondisi hewan saat ini (kesehatan, nafsu makan, perilaku)</label>
                            <textarea id="laporan_{{ $e->id }}" name="laporan_adopter" rows="3" maxlength="1000" required class="mt-1 block w-full rounded-md border-gray-300 text-sm">{{ old('laporan_adopter', $e->laporan_adopter) }}</textarea>
                            <x-input-error :messages="$errors->get('laporan_adopter')" class="mt-1" />
                            <button class="mt-2 rounded-md bg-[#365b45] px-4 py-2 text-sm font-semibold text-white hover:bg-[#294936]">Kirim pembaruan</button>
                        </form>
                    @elseif ($e->laporan_adopter)
                        <p class="mt-3 whitespace-pre-line text-sm text-gray-700"><strong>Laporan Anda:</strong> {{ $e->laporan_adopter }}</p>
                    @endif
                </div>
            @empty
                <p class="rounded-lg bg-white p-8 text-center text-gray-500 shadow">Belum ada jadwal evaluasi. Jadwal muncul setelah pengajuan adopsi Anda disetujui.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
