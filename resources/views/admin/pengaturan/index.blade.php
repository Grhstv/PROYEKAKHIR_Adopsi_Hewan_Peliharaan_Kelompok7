<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Pengaturan Sistem</h2></x-slot>

    <div class="mx-auto max-w-4xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <section class="rounded-lg bg-white p-6 shadow">
            <h3 class="font-semibold text-gray-800">Keamanan login (OTP email)</h3>
            <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                @foreach ($otp as $label => $nilai)
                    <div><dt class="text-gray-500">{{ $label }}</dt><dd class="font-medium text-gray-800">{{ $nilai }}</dd></div>
                @endforeach
            </dl>
            <p class="mt-4 text-xs text-gray-500">Nilai diatur melalui berkas <code>.env</code> (OTP_ENABLED, OTP_TTL_MINUTES, OTP_MAX_ATTEMPTS, OTP_RESEND_COOLDOWN, OTP_MAX_SENDS_PER_HOUR).</p>
        </section>

        <section class="rounded-lg bg-white p-6 shadow">
            <h3 class="font-semibold text-gray-800">Role &amp; hak akses</h3>
            <p class="mt-2 text-sm text-gray-600">Ubah role pengguna (customer/adopter, penjual, admin).</p>
            <a href="{{ route('admin.pengguna.index') }}" class="mt-3 inline-block rounded-md bg-[#365b45] px-4 py-2 text-sm font-semibold text-white hover:bg-[#294936]">Kelola role pengguna</a>
        </section>

        <section class="rounded-lg bg-white p-6 shadow">
            <h3 class="font-semibold text-gray-800">Konten</h3>
            <a href="{{ route('admin.syarat-ketentuan.edit') }}" class="mt-3 inline-block text-sm font-semibold text-[#365b45] hover:underline">Syarat dan ketentuan &rarr;</a>
        </section>
    </div>
</x-app-layout>
