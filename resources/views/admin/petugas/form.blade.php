<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">{{ $petugas->exists ? 'Ubah' : 'Tambah' }} Petugas</h2></x-slot>

    <div class="mx-auto max-w-xl px-4 py-8 sm:px-6 lg:px-8">
        <form method="POST" action="{{ $petugas->exists ? route('admin.petugas.update', $petugas) : route('admin.petugas.store') }}" class="space-y-4 rounded-lg bg-white p-6 shadow">
            @csrf
            @if ($petugas->exists) @method('PUT') @endif

            <div>
                <x-input-label for="name" value="Nama" />
                <x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $petugas->name)" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $petugas->email)" required />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="password" :value="$petugas->exists ? 'Kata sandi baru (kosongkan jika tidak diubah)' : 'Kata sandi'" />
                <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" :required="! $petugas->exists" autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="password_confirmation" value="Konfirmasi kata sandi" />
                <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            </div>

            <div class="flex items-center gap-3">
                <x-primary-button>Simpan</x-primary-button>
                <a href="{{ route('admin.petugas.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
