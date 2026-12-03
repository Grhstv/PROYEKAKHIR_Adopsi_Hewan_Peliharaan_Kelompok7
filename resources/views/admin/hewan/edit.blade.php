<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Ubah Hewan: {{ $hewan->nama }}</h2></x-slot>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form method="POST" action="{{ route($rp.'.hewan.update', $hewan) }}" enctype="multipart/form-data" class="rounded-lg bg-white p-6 shadow">
            @method('PUT')
            @include('admin.hewan._form')
            <div class="mt-6 flex items-center gap-3">
                <x-primary-button>Perbarui</x-primary-button>
                <a href="{{ route($rp.'.hewan.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
            </div>
        </form>

        <section class="mt-6 rounded-lg bg-white p-6 shadow">
            <h3 class="font-semibold text-gray-800">Galeri foto</h3>
            <p class="mt-1 text-xs text-gray-500">Maksimal {{ \App\Http\Controllers\Admin\HewanController::MAKS_GALERI }} foto. Format jpg, jpeg, png, atau webp, maks. 2 MB per foto.</p>

            @if ($hewan->fotos->isNotEmpty())
                <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ($hewan->fotos as $foto)
                        <div class="relative">
                            <img src="{{ $foto->url }}" alt="Foto galeri {{ $hewan->nama }}" class="h-28 w-full rounded-lg object-cover">
                            <form method="POST" action="{{ route($rp.'.hewan.galeri.destroy', [$hewan, $foto]) }}" onsubmit="return confirm('Hapus foto ini?')" class="absolute right-1 top-1">
                                @csrf
                                @method('DELETE')
                                <button class="rounded bg-white/90 px-2 py-0.5 text-xs font-semibold text-red-600 shadow">Hapus</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route($rp.'.hewan.galeri.store', $hewan) }}" enctype="multipart/form-data" class="mt-4 flex flex-wrap items-center gap-3">
                @csrf
                <input type="file" name="galeri[]" multiple accept="image/jpeg,image/png,image/webp" required class="text-sm">
                <x-primary-button>Unggah foto</x-primary-button>
            </form>
            <x-input-error :messages="$errors->get('galeri')" class="mt-2" />
            <x-input-error :messages="$errors->get('galeri.*')" class="mt-2" />
        </section>
    </div>
</x-app-layout>
