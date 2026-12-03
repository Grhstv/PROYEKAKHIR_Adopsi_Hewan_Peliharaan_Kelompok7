<x-app-layout>
    <main class="mx-auto max-w-7xl px-5 py-10 sm:px-8">
        <p class="text-xs font-bold uppercase tracking-[.16em] text-[#c87852]">Disimpan untuk nanti</p>
        <h1 class="mt-2 font-serif text-4xl font-semibold text-[#263a2f]">Sahabat favorit</h1>
        <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($hewans as $hewan)
                @include('hewan._card', ['hewan' => $hewan])
            @empty
                <p class="col-span-full rounded-2xl bg-white p-10 text-center text-[#718074]">Belum ada hewan favorit. Temukan sahabat dan simpan profilnya di sini.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $hewans->links() }}</div>
    </main>
</x-app-layout>
