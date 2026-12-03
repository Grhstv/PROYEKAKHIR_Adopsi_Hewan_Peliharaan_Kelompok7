<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Riwayat Adopsi Saya</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="overflow-x-auto rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Hewan</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Status & biaya</th>
                        <th class="px-4 py-3">Catatan admin</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($adopsis as $a)
                        <tr>
                            <td class="px-4 py-3">
                                <a href="{{ route('hewan.show', $a->hewan) }}" class="font-medium text-gray-800 hover:underline">{{ $a->hewan->nama }}</a>
                                <div class="text-xs text-gray-500">{{ $a->hewan->kategori->nama }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $a->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <x-badge :status="$a->status" />
                                @if($a->adoption_fee > 0)
                                    <div class="mt-1 text-xs text-gray-500">Rp{{ number_format($a->adoption_fee, 0, ',', '.') }} · {{ str_replace('_', ' ', $a->fee_status) }}</div>
                                    @if($a->fee_status === 'pending')
                                        <div class="mt-1 text-xs text-[#806b3e]">Menunggu verifikasi pembayaran Admin.</div>
                                    @endif
                                @endif
                                @if($a->received_at)<div class="mt-1 text-xs font-semibold text-green-700">Penerimaan dikonfirmasi</div>@endif
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $a->catatan_admin ?? '-' }}</td>
                            <td class="px-4 py-3 text-right">
                                @if($a->adoption_fee > 0 && $a->status === \App\Models\Adopsi::DISETUJUI && ! $a->feeDispute)
                                    <details class="mb-2 text-left">
                                        <summary class="cursor-pointer text-xs font-semibold text-[#9c513f]">Laporkan sengketa biaya</summary>
                                        <form method="POST" action="{{ route('adopsi.dispute', $a) }}" class="mt-2 min-w-56">
                                            @csrf
                                            <textarea name="reason" minlength="20" maxlength="3000" required placeholder="Jelaskan masalah biaya (min. 20 karakter)" class="w-full rounded-lg border-gray-300 text-xs"></textarea>
                                            <button class="mt-1 rounded-lg border border-[#e5c4b8] px-3 py-2 text-xs font-semibold text-[#a34c3b]">Kirim ke Admin</button>
                                        </form>
                                    </details>
                                @elseif($a->feeDispute)
                                    <span class="text-xs text-gray-500">Sengketa: {{ $a->feeDispute->status }}</span>
                                @endif
                                @can('confirmReceipt', $a)
                                    <form method="POST" action="{{ route('adopsi.confirm-receipt', $a) }}" class="mb-2">
                                        @csrf
                                        <button class="rounded-lg bg-[#365b45] px-3 py-2 text-xs font-semibold text-white" @disabled($a->adoption_fee > 0 && $a->fee_status !== 'paid')>Konfirmasi terima</button>
                                    </form>
                                @endcan
                                @can('cancel', $a)
                                    <form method="POST" action="{{ route('adopsi.destroy', $a) }}" onsubmit="return confirm('Batalkan pengajuan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline">Batalkan</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada pengajuan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $adopsis->links() }}</div>
    </div>
</x-app-layout>
