<x-app-layout>
    <main class="mx-auto max-w-7xl px-5 py-10 sm:px-8">
        <p class="text-xs font-bold uppercase tracking-[.16em] text-[#c87852]">Ruang Rescuer</p>
        <h1 class="mt-2 font-serif text-4xl font-semibold text-[#263a2f]">Formulir pengajuan adopsi</h1>
        <div class="mt-7 space-y-4">
            @forelse($adopsis as $adopsi)
                <article class="rounded-2xl border border-[#e5e9e1] bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap justify-between gap-3">
                        <div><h2 class="font-semibold text-[#314638]">{{ $adopsi->hewan->nama }} · {{ $adopsi->user->name }}</h2><p class="mt-1 text-xs text-[#718074]">Dikirim {{ $adopsi->created_at->format('d/m/Y H:i') }} · <x-badge :status="$adopsi->status" /></p></div>
                        <a href="{{ route('chat.start', $adopsi->hewan) }}" onclick="event.preventDefault(); document.getElementById('chat-{{ $adopsi->id }}').submit();" class="text-sm font-semibold text-[#365b45]">Hubungi adopter</a>
                        <form id="chat-{{ $adopsi->id }}" method="POST" action="{{ route('chat.start', $adopsi->hewan) }}">@csrf</form>
                    </div>
                    <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                        <div><dt class="font-semibold text-[#526055]">Alasan adopsi</dt><dd class="mt-1 whitespace-pre-line text-[#718074]">{{ $adopsi->alasan }}</dd></div>
                        <div><dt class="font-semibold text-[#526055]">Tempat tinggal / pengalaman</dt><dd class="mt-1 text-[#718074]">{{ str_replace('_', ' ', $adopsi->tempat_tinggal) }} · {{ str_replace('_', ' ', $adopsi->pengalaman) }}</dd><dd class="mt-1 text-[#718074]">Kontak: {{ $adopsi->no_telepon }}</dd></div>
                    </dl>
                    @if($adopsi->status === \App\Models\Adopsi::MENUNGGU)
                        <div class="mt-4 flex flex-wrap gap-3">
                            <form method="POST" action="{{ route('rescuer.adoptions.approve', $adopsi) }}">@csrf<input name="catatan" placeholder="Catatan (opsional)" class="rounded-xl border-[#dfe5dc] text-sm"><button class="ml-2 rounded-xl bg-[#365b45] px-4 py-2.5 text-sm font-semibold text-white">Setujui</button></form>
                            <form method="POST" action="{{ route('rescuer.adoptions.reject', $adopsi) }}">@csrf<input name="catatan" required placeholder="Alasan penolakan" class="rounded-xl border-[#dfe5dc] text-sm"><button class="ml-2 rounded-xl border border-[#e5c4b8] px-4 py-2 text-sm font-semibold text-[#a34c3b]">Tolak</button></form>
                        </div>
                    @else
                        <p class="mt-4 text-sm text-[#718074]">Catatan: {{ $adopsi->catatan_admin ?? '—' }}</p>
                    @endif
                </article>
            @empty
                <p class="rounded-2xl bg-white p-8 text-center text-[#718074]">Belum ada formulir masuk.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $adopsis->links() }}</div>
    </main>
</x-app-layout>
