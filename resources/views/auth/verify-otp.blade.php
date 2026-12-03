<x-guest-layout>
    <h2 class="text-lg font-semibold text-gray-800">Verifikasi Kode OTP</h2>
    <p class="mt-2 text-sm text-gray-600">
        Kami mengirim kode {{ config('otp.length') }} digit ke <strong>{{ $email }}</strong>.
        Kode berlaku {{ $ttl }} menit dan hanya bisa dipakai sekali.
    </p>

    <x-flash />

    <form method="POST" action="{{ route('otp.store') }}" class="mt-5" x-data="{ kode: '' }">
        @csrf
        <x-input-label for="otp" value="Kode OTP" />
        <x-text-input id="otp" name="otp" type="text" inputmode="numeric" pattern="[0-9]*"
                      maxlength="{{ config('otp.length') }}" autocomplete="one-time-code" autofocus required
                      x-model="kode" @input="kode = kode.replace(/\D/g, '')"
                      class="mt-1 block w-full text-center text-2xl tracking-[.5em]" />
        <x-input-error :messages="$errors->get('otp')" class="mt-2" />

        <div class="mt-5 flex items-center justify-between">
            <x-primary-button x-bind:disabled="kode.length !== {{ config('otp.length') }}">Verifikasi &amp; Masuk</x-primary-button>
            <a href="{{ route('login') }}" class="text-sm text-gray-600 underline hover:text-gray-900">Kembali ke login</a>
        </div>
    </form>

    <form method="POST" action="{{ route('otp.resend') }}" class="mt-6 border-t pt-4 text-sm text-gray-600"
          x-data="{ sisa: {{ (int) $cooldown }} }" x-init="if (sisa > 0) { const t = setInterval(() => { sisa--; if (sisa <= 0) clearInterval(t) }, 1000) }">
        @csrf
        <span>Belum menerima kode?</span>
        <button type="submit" x-bind:disabled="sisa > 0" class="font-semibold text-[#365b45] underline disabled:cursor-not-allowed disabled:text-gray-400 disabled:no-underline">
            Kirim ulang<span x-show="sisa > 0" x-cloak> (<span x-text="sisa"></span> dtk)</span>
        </button>
    </form>
</x-guest-layout>
