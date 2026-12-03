@extends('layouts.app')

@section('title', 'Dashboard | PetHaven')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Pantau perjalanan adopsi dan temukan sahabat baru.')

@section('content')
    <div class="mx-auto w-full max-w-7xl space-y-6">
        <section class="flex flex-col justify-between gap-4 rounded-2xl bg-gradient-to-r from-[#365b45] to-[#52735c] p-6 text-white shadow-sm sm:flex-row sm:items-center sm:p-8">
            <div>
                <p class="text-sm text-[#e5efe4]">Selamat datang kembali,</p>
                <h2 class="mt-1 text-2xl font-bold">{{ auth()->user()->name }}</h2>
                <p class="mt-2 max-w-xl text-sm text-[#e5efe4]">Berikut ringkasan pengajuan adopsi Anda. Semoga segera bertemu sahabat baru.</p>
            </div>
            <a href="{{ \Illuminate\Support\Facades\Route::has('hewan.index') ? route('hewan.index') : url('#') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-4 py-3 text-sm font-semibold text-[#365b45] transition hover:bg-[#f0f3ed]">
                Jelajahi Sahabat
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </section>

        <section aria-label="Ringkasan pengajuan" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['label' => 'Menunggu', 'key' => 'menunggu', 'tone' => 'bg-amber-50 text-amber-700'],
                ['label' => 'Disetujui', 'key' => 'disetujui', 'tone' => 'bg-emerald-50 text-emerald-700'],
                ['label' => 'Ditolak', 'key' => 'ditolak', 'tone' => 'bg-rose-50 text-rose-700'],
                ['label' => 'Dibatalkan', 'key' => 'dibatalkan', 'tone' => 'bg-[#f0f3ed] text-[#68766b]'],
            ] as $status)
                <article class="rounded-2xl border border-[#e5e8df] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-medium text-[#68766b]">{{ $status['label'] }}</p>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $status['tone'] }}">Adopsi</span>
                    </div>
                    <p class="mt-4 text-3xl font-bold tracking-tight text-[#263a2f]">{{ $ringkasan[$status['key']] ?? 0 }}</p>
                    <p class="mt-1 text-xs text-[#788176]">total pengajuan</p>
                </article>
            @endforeach
        </section>

        <section class="overflow-hidden rounded-2xl border border-[#e5e8df] bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#e5e8df] px-5 py-4 sm:px-6">
                <div>
                    <h2 class="font-semibold text-[#263a2f]">Pengajuan Terakhir</h2>
                    <p class="mt-1 text-sm text-[#788176]">Perkembangan pengajuan adopsi Anda.</p>
                </div>
                <a href="{{ \Illuminate\Support\Facades\Route::has('adopsi.index') ? route('adopsi.index') : url('#') }}" class="text-sm font-semibold text-[#365b45] transition hover:text-[#294936]">Lihat semua</a>
            </div>
            <ul class="divide-y divide-[#e5e8df]">
                @forelse ($terakhir as $adopsi)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 sm:px-6">
                        <a href="{{ \Illuminate\Support\Facades\Route::has('hewan.show') ? route('hewan.show', $adopsi->hewan) : url('#') }}" class="font-medium text-[#405447] transition hover:text-[#294936]">{{ $adopsi->hewan->nama }}</a>
                        <x-badge :status="$adopsi->status" />
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-sm text-[#68766b] sm:px-6">
                        Belum ada pengajuan. <a href="{{ \Illuminate\Support\Facades\Route::has('hewan.index') ? route('hewan.index') : url('#') }}" class="font-semibold text-[#365b45] hover:text-[#294936]">Cari hewan untuk diadopsi</a>.
                    </li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
