@extends('layouts.app')

@section('title', 'Dashboard Admin | PetHaven')
@section('page_title', 'Dashboard Admin')
@section('page_subtitle', 'Ringkasan pengelolaan adopsi PetHaven.')

@section('content')
    <div class="mx-auto w-full max-w-7xl space-y-6">
        <section aria-label="Ringkasan data" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-6">
            @foreach ([
                ['label' => 'Total Hewan', 'value' => $totalHewan],
                ['label' => 'Tersedia', 'value' => $totalTersedia],
                ['label' => 'Teradopsi', 'value' => $totalTeradopsi],
                ['label' => 'Pengajuan Menunggu', 'value' => $totalMenunggu],
                ['label' => 'Adopter', 'value' => $totalAdopter],
                ['label' => 'Total petugas', 'value' => $totalPetugas],
            ] as $metric)
                <article class="rounded-2xl border border-[#e5e8df] bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-[#68766b]">{{ $metric['label'] }}</p>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-[#365b45]">{{ $metric['value'] }}</p>
                </article>
            @endforeach
        </section>

        <section class="overflow-hidden rounded-2xl border border-[#e5e8df] bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#e5e8df] px-5 py-4 sm:px-6">
                <div>
                    <h2 class="font-semibold text-[#263a2f]">Pengajuan Menunggu Keputusan</h2>
                    <p class="mt-1 text-sm text-[#788176]">Pengajuan terbaru yang perlu ditinjau.</p>
                </div>
                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.adopsi.index') ? route('admin.adopsi.index') : url('#') }}" class="text-sm font-semibold text-[#365b45] transition hover:text-[#294936]">Kelola semua</a>
            </div>
            <ul class="divide-y divide-[#e5e8df]">
                @forelse ($terbaru as $adopsi)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 text-sm sm:px-6">
                        <span class="text-[#68766b]"><strong class="text-[#263a2f]">{{ $adopsi->user->name }}</strong> mengajukan <strong class="text-[#263a2f]">{{ $adopsi->hewan->nama }}</strong></span>
                        <span class="text-[#788176]">{{ $adopsi->created_at->format('d/m/Y H:i') }}</span>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-sm text-[#68766b] sm:px-6">Tidak ada pengajuan yang menunggu.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
