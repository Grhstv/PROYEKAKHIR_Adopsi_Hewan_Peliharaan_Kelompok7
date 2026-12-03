@extends('layouts.app')

@section('title', 'Dashboard Petugas | PetHaven')
@section('page_title', 'Dashboard Petugas')
@section('page_subtitle', 'Ringkasan verifikasi dan aktivitas.')

@section('content')
    <div class="mx-auto w-full max-w-7xl space-y-6">
        <section aria-label="Ringkasan aktivitas" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            @foreach ([
                ['Hewan yang dikelola', $totalHewan],
                ['Menunggu verifikasi', $totalMenunggu],
                ['Pengajuan disetujui', $totalDisetujui],
                ['Pengajuan ditolak', $totalDitolak],
                ['Evaluasi perlu ditinjau', $evaluasiTertunda],
            ] as [$label, $nilai])
                <article class="rounded-2xl border border-[#e5e8df] bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-[#68766b]">{{ $label }}</p>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-[#365b45]">{{ $nilai }}</p>
                </article>
            @endforeach
        </section>

        <section class="grid gap-6 lg:grid-cols-2">
            <article class="overflow-hidden rounded-2xl border border-[#e5e8df] bg-white shadow-sm">
                <div class="flex items-center justify-between gap-4 border-b border-[#e5e8df] px-5 py-4">
                    <h2 class="font-semibold text-[#263a2f]">Pengajuan terbaru</h2>
                    <a href="{{ route('petugas.pengajuan.index') }}" class="text-sm font-semibold text-[#365b45] hover:underline">Verifikasi</a>
                </div>
                <ul class="divide-y divide-[#e5e8df] px-5">
                    @forelse ($terbaru as $adopsi)
                        <li class="flex items-center justify-between gap-3 py-3 text-sm">
                            <span class="min-w-0 truncate text-[#68766b]"><strong class="text-[#263a2f]">{{ $adopsi->user->name }}</strong> mengajukan <strong class="text-[#263a2f]">{{ $adopsi->hewan->nama }}</strong></span>
                            <x-badge :status="$adopsi->status" />
                        </li>
                    @empty
                        <li class="py-6 text-center text-sm text-[#788176]">Belum ada pengajuan.</li>
                    @endforelse
                </ul>
            </article>

            <article class="overflow-hidden rounded-2xl border border-[#e5e8df] bg-white shadow-sm">
                <div class="flex items-center justify-between gap-4 border-b border-[#e5e8df] px-5 py-4">
                    <h2 class="font-semibold text-[#263a2f]">Aktivitas saya</h2>
                    <a href="{{ route('petugas.riwayat.index') }}" class="text-sm font-semibold text-[#365b45] hover:underline">Riwayat</a>
                </div>
                <ul class="divide-y divide-[#e5e8df] px-5">
                    @forelse ($aktivitas as $log)
                        <li class="py-3">
                            <p class="text-sm text-[#405447]">{{ $log->deskripsi }}</p>
                            <p class="mt-1 text-xs text-[#899389]">{{ $log->aksi_label }} &middot; {{ $log->created_at->format('d/m/Y H:i') }}</p>
                        </li>
                    @empty
                        <li class="py-6 text-center text-sm text-[#788176]">Belum ada aktivitas.</li>
                    @endforelse
                </ul>
            </article>
        </section>
    </div>
@endsection
