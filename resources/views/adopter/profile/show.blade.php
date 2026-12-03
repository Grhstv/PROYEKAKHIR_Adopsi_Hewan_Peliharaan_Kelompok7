<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold text-gray-800">Profil Adopter</h2>
            <a href="{{ route('adopter.profile.edit') }}" class="rounded-md bg-[#365b45] px-4 py-2 text-sm font-semibold text-white hover:bg-[#294936]">
                {{ $profile->exists ? 'Edit profil' : 'Lengkapi profil' }}
            </a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        @unless ($profile->exists && $profile->isComplete())
            <div class="mb-6 rounded-md border border-yellow-200 bg-yellow-50 p-4 text-sm text-yellow-800">
                Profil lengkap membantu admin meninjau pengajuan adopsi dan informasi pemilik.
            </div>
        @endunless
        @include('adopter.profile._detail', ['profile' => $profile, 'user' => $user])
    </div>
</x-app-layout>
