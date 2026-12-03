<x-guest-layout>
    <h2 class="text-lg font-semibold text-gray-800">Buat kata sandi baru</h2>
    <p class="mt-2 text-sm text-gray-600">Gunakan kata sandi baru yang kuat dan belum pernah digunakan.</p>

    <form method="POST" action="{{ route('password.otp.reset') }}" class="mt-5">
        @csrf

        <div>
            <x-input-label for="password" value="Kata sandi baru" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autofocus autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Konfirmasi kata sandi" />
            <x-text-input id="password_confirmation" class="mt-1 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-5 flex items-center justify-end">
            <x-primary-button>Simpan kata sandi baru</x-primary-button>
        </div>
    </form>
</x-guest-layout>
