<x-app-layout>
    <main class="mx-auto max-w-6xl px-5 py-10 sm:px-8">
        <p class="text-xs font-bold uppercase tracking-[.16em] text-[#c87852]">Admin PetHaven</p>
        <h1 class="mt-2 font-serif text-4xl font-semibold text-[#263a2f]">Sengketa biaya pengganti</h1>
        <p class="mt-2 text-sm text-[#718074]">Verifikasi transaksi dan status penerimaan sebelum melepas escrow atau mencatat pengembalian dana.</p>
        <div class="mt-7 space-y-4">
            @forelse($disputes as $dispute)
                <article class="rounded-2xl border border-[#e5e9e1] bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap justify-between gap-3">
                        <div><h2 class="font-semibold text-[#314638]">{{ $dispute->adopsi->hewan->nama }} · {{ $dispute->opener->name }}</h2><p class="mt-1 text-xs text-[#829084]">Biaya Rp{{ number_format($dispute->adopsi->adoption_fee, 0, ',', '.') }} · Status dana: {{ $dispute->adopsi->fee_status }} · Status sengketa: {{ $dispute->status }}</p></div>
                        <span class="text-xs text-[#899389]">Dibuka {{ $dispute->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <p class="mt-4 whitespace-pre-line rounded-xl bg-[#f7f8f4] p-4 text-sm leading-6 text-[#526055]">{{ $dispute->reason }}</p>
                    @if($dispute->status === 'pending')
                        <form method="POST" action="{{ route('admin.adoption-disputes.review', $dispute) }}" class="mt-4 grid gap-3 sm:grid-cols-[200px_1fr_auto]">
                            @csrf
                            <select name="decision" required class="rounded-xl border-[#dfe5dc] text-sm"><option value="">Pilih keputusan</option><option value="release">Lepas escrow</option><option value="refund">Kembalikan biaya</option><option value="reject">Tolak sengketa</option></select>
                            <input name="resolution" required maxlength="2000" placeholder="Catatan penanganan Admin" class="rounded-xl border-[#dfe5dc] text-sm">
                            <button class="rounded-xl bg-[#365b45] px-4 py-2.5 text-sm font-semibold text-white">Simpan keputusan</button>
                        </form>
                    @else
                        <p class="mt-3 text-sm text-[#68766b]">Keputusan: {{ $dispute->decision }} · {{ $dispute->resolution }}</p>
                    @endif
                </article>
            @empty
                <p class="rounded-xl bg-white p-8 text-center text-sm text-[#718074]">Belum ada sengketa biaya.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $disputes->links() }}</div>
    </main>
</x-app-layout>
