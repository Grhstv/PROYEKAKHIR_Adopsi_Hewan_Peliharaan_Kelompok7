<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Dashboard</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <p class="text-gray-700">Halo, <strong>{{ Auth::user()->name }}</strong>. Jelajahi katalog untuk melihat hewan gratis atau berbayar. Kirim pengajuan dari halaman detail; pemilik akan menghubungimu melalui WhatsApp setelah menyetujuinya.</p>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <a href="{{ route('hewan.index') }}" class="rounded-2xl border border-[#e6e8df] bg-white p-6 shadow-sm transition hover:border-[#b6c9b5] hover:shadow-md">
                <h3 class="font-semibold text-[#314638]">Cari hewan</h3>
                <p class="mt-2 text-sm leading-6 text-[#788176]">Lihat informasi, lokasi, harga, dan kirim pengajuan kepada pemilik.</p>
            </a>
            @if ($hasAdoptionApplications)
                <a href="{{ route('adopsi.index') }}" class="rounded-2xl border border-[#e6e8df] bg-white p-6 shadow-sm transition hover:border-[#b6c9b5] hover:shadow-md">
                    <h3 class="font-semibold text-[#314638]">Riwayat beli/adopsi</h3>
                    <p class="mt-2 text-sm leading-6 text-[#788176]">Pantau status pengajuan adopsi gratis atau pembelian.</p>
                </a>
            @endif
            @can('mengajukan jadi penjual')
                <a href="{{ route('penjual.permohonan.index') }}" class="rounded-2xl border border-[#e6e8df] bg-white p-6 shadow-sm transition hover:border-[#b6c9b5] hover:shadow-md">
                    <h3 class="font-semibold text-[#314638]">
                        @if ($sellerApplication?->status === \App\Models\PengajuanPenjual::MENUNGGU)
                            Permohonan penjual sedang diperiksa
                        @elseif ($sellerApplication?->status === \App\Models\PengajuanPenjual::DITOLAK)
                            Perbaiki permohonan penjual
                        @else
                            Daftar jadi penjual
                        @endif
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-[#788176]">
                        @if ($sellerApplication?->status === \App\Models\PengajuanPenjual::MENUNGGU)
                            Lihat status dan catatan pemeriksaan admin.
                        @else
                            Lengkapi verifikasi sebelum memasang iklan hewan.
                        @endif
                    </p>
                </a>
            @endcan
        </div>
    </div>
</x-app-layout>
