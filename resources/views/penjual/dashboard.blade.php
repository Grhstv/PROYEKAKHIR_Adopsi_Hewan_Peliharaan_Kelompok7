@extends('layouts.app')

@section('title', 'Dashboard Penjual | PetHaven')
@section('page_title', 'Dashboard Penjual')
@section('page_subtitle', 'Kelola iklan dan pengajuan adopsi.')

@section('content')
    <div class="mx-auto w-full max-w-7xl">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.16em] text-[#d77d55]">Ruang penjual</p>
                <h1 class="mt-2 font-serif text-3xl font-semibold text-[#263a2f] sm:text-4xl">Kelola iklan dan pengajuan</h1>
                <p class="mt-2 text-sm text-[#68766b]">Akunmu sudah diverifikasi admin. Semua pengajuan hewan milikmu masuk ke halaman ini.</p>
            </div>
            <a href="{{ route('penjual.hewan.create') }}" class="inline-flex items-center justify-center rounded-xl bg-[#365b45] px-5 py-3 text-sm font-semibold text-white hover:bg-[#294936]">Pasang iklan hewan</a>
        </div>

        <section class="mt-8 grid gap-4 sm:grid-cols-3">
            @foreach ([['Total iklan', $totalHewan], ['Tersedia', $totalTersedia], ['Pengajuan menunggu', $totalPengajuan]] as [$label, $value])
                <div class="rounded-2xl border border-[#e6e8df] bg-white p-5 shadow-sm">
                    <p class="text-sm text-[#788176]">{{ $label }}</p>
                    <p class="mt-2 text-3xl font-bold text-[#365b45]">{{ $value }}</p>
                </div>
            @endforeach
        </section>

        <section class="mt-8 grid gap-4 sm:grid-cols-2">
            <a href="{{ route('penjual.hewan.index') }}" class="rounded-2xl border border-[#e6e8df] bg-white p-6 transition hover:border-[#b6c9b5] hover:shadow-sm">
                <h2 class="font-semibold text-[#314638]">Iklan saya</h2>
                <p class="mt-2 text-sm leading-6 text-[#788176]">Tambah foto asli, atur harga atau gratis, lokasi, dan informasi hewan.</p>
            </a>
            <a href="{{ route('pemilik.pengajuan.index') }}" class="rounded-2xl border border-[#e6e8df] bg-white p-6 transition hover:border-[#b6c9b5] hover:shadow-sm">
                <h2 class="font-semibold text-[#314638]">Pengajuan masuk</h2>
                <p class="mt-2 text-sm leading-6 text-[#788176]">Tinjau identitas, kesiapan, dan syarat yang disetujui calon adopter.</p>
            </a>
        </section>

        <section class="mt-10">
            <div class="flex items-center justify-between gap-4">
                <h2 class="font-serif text-2xl font-semibold text-[#263a2f]">Iklan terbaru</h2>
                <a href="{{ route('penjual.hewan.index') }}" class="text-sm font-semibold text-[#52735c] hover:underline">Kelola semua</a>
            </div>
            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($hewans as $hewan)
                    <article class="overflow-hidden rounded-2xl border border-[#e7e9e1] bg-white">
                        <img src="{{ $hewan->foto_src }}" alt="Foto {{ $hewan->nama }}" class="h-44 w-full object-cover" loading="lazy">
                        <div class="p-4">
                            <p class="text-xs text-[#899389]">{{ $hewan->kategori->nama }} · {{ $hewan->lokasi }}</p>
                            <h3 class="mt-1 truncate font-semibold text-[#314638]">{{ $hewan->nama }}</h3>
                            <p class="mt-2 text-sm font-bold text-[#42654a]">{{ $hewan->status === \App\Models\Hewan::TERSEDIA ? 'Tersedia' : 'Sudah diadopsi' }}</p>
                            <a href="{{ route('hewan.show', $hewan) }}" class="mt-3 inline-flex text-sm font-semibold text-[#52735c] hover:underline">Lihat iklan</a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-[#d8dfd4] bg-white px-6 py-10 text-center">
                        <h3 class="font-semibold text-[#314638]">Belum ada iklan</h3>
                        <p class="mt-2 text-sm text-[#788176]">Pasang iklan pertama agar calon adopter dapat mengajukan.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
