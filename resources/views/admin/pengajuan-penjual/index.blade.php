<x-app-layout>
    <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8 sm:py-12">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.16em] text-[#d77d55]">Verifikasi akun</p>
                <h1 class="mt-2 font-serif text-3xl font-semibold text-[#263a2f]">Permohonan penjual</h1>
                <p class="mt-2 text-sm text-[#68766b]">Tinjau profil lengkap dan kesiapan calon penjual sebelum memberi akses memasang iklan.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-[#52735c] hover:underline">Kembali ke dashboard</a>
        </div>

        <div class="mt-6 flex flex-wrap gap-2 text-sm">
            @foreach (['' => 'Semua', 'menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'] as $value => $label)
                <a href="{{ route('admin.pengajuan-penjual.index', ['status' => $value, 'cari' => $cari]) }}" class="rounded-full px-4 py-2 {{ $status === $value ? 'bg-[#365b45] text-white' : 'bg-white text-[#526055] shadow-sm' }}">{{ $label }}</a>
            @endforeach
        </div>
        <form method="GET" class="mt-4 flex flex-col gap-2 sm:flex-row">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama atau email pemohon" class="min-w-0 flex-1 rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
            <button class="rounded-xl bg-[#365b45] px-5 py-3 text-sm font-semibold text-white">Cari</button>
        </form>

        <div class="mt-6 space-y-4">
            @forelse ($applications as $application)
                <article class="rounded-2xl border border-[#e6e8df] bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex flex-col justify-between gap-3 sm:flex-row">
                        <div>
                            <h2 class="font-semibold text-[#314638]">{{ $application->user->name }}</h2>
                            <p class="mt-1 text-sm text-[#788176]">{{ $application->user->email }} · Cakupan setelah disetujui: semua jenis hewan</p>
                        </div>
                        <div class="flex flex-col items-start gap-2 sm:items-end">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $application->status === 'menunggu' ? 'bg-[#fcf8ed] text-[#806b3e]' : ($application->status === 'disetujui' ? 'bg-[#edf4eb] text-[#42654a]' : 'bg-[#fff1ed] text-[#a24e3d]') }}">{{ ucfirst($application->status) }}</span>
                            <span class="text-xs text-[#899389]">{{ $application->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                    <p class="mt-4 text-sm leading-6 text-[#68766b]">{{ \Illuminate\Support\Str::limit($application->alasan, 180) }}</p>
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-[#edf0e9] pt-4">
                        <span class="text-xs text-[#899389]">Profil: {{ $application->user->adopterProfile?->statusKelengkapan() ?? 'Belum lengkap' }}</span>
                        <a href="{{ route('admin.pengajuan-penjual.show', $application) }}" class="rounded-lg border border-[#dfe5dc] px-4 py-2 text-sm font-semibold text-[#365b45] hover:bg-[#f7f8f4]">Tinjau detail</a>
                    </div>
                </article>
            @empty
                <p class="rounded-2xl border border-dashed border-[#d8dfd4] bg-white px-6 py-12 text-center text-sm text-[#788176]">Belum ada permohonan pada filter ini.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $applications->links() }}</div>
    </main>
</x-app-layout>
