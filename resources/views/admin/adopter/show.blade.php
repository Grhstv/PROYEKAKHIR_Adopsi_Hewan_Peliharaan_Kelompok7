<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-xl font-semibold text-gray-800">Adopter: {{ $user->name }}</h2>
            <a href="{{ route($rp.'.adopter.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-4xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        @include('adopter.profile._detail', ['profile' => $profile, 'user' => $user, 'ringkas' => $ringkas])

        <section class="rounded-lg bg-white p-6 shadow">
            <h3 class="mb-3 font-semibold text-gray-800">Riwayat pengajuan</h3>
            <ul class="divide-y text-sm">
                @forelse ($adopsis as $a)
                    <li class="flex items-center justify-between py-2">
                        <span>{{ $a->hewan->nama }} <span class="text-gray-500">&middot; {{ $a->created_at->format('d/m/Y') }}</span></span>
                        <x-badge :status="$a->status" />
                    </li>
                @empty
                    <li class="py-2 text-gray-500">Belum ada pengajuan.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-app-layout>
