<x-guest-layout title="Masuk kembali" subtitle="Masuk untuk melanjutkan perjalanan adopsi dan mengelola akunmu.">
    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat email" />
            <x-text-input id="email" class="mt-2 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex items-center justify-between gap-3">
                <x-input-label for="password" value="Kata sandi" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-[#52735c] underline-offset-2 hover:text-[#294936] hover:underline" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                @endif
            </div>
            <x-text-input id="password" class="mt-2 block w-full" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="flex items-center gap-2 text-sm text-[#68766b]">
            <input id="remember_me" type="checkbox" class="rounded border-[#cbd6c7] text-[#365b45] shadow-sm focus:ring-[#52735c]" name="remember">
            <span>Ingat saya</span>
        </label>

        <x-primary-button class="w-full justify-center py-3">Masuk ke PetHaven</x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-[#788176]">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-[#365b45] hover:underline">Buat akun</a>
    </p>
</x-guest-layout>
