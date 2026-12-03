<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#f7f6f1">
        <title>{{ config('app.name', 'PetHaven') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|dm-serif-display:400&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-[#263a2f]">
        <div class="grid min-h-screen bg-[#f7f6f1] lg:grid-cols-[1fr_1fr]">
            <section class="relative hidden overflow-hidden bg-[#294936] px-12 py-10 text-white lg:flex lg:flex-col lg:justify-between xl:px-20">
                <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full border border-white/10"></div>
                <div class="absolute -bottom-48 -left-20 h-[32rem] w-[32rem] rounded-full border border-white/10"></div>
                <a href="{{ route('home') }}" class="relative z-10 inline-flex w-fit items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-white text-[#365b45]"><x-paw-mark class="h-6 w-6" /></span>
                    <span class="font-serif text-2xl font-semibold">{{ config('app.name', 'PetHaven') }}</span>
                </a>
                <div class="relative z-10 max-w-xl">
                    <p class="mb-5 text-xs font-bold uppercase tracking-[0.24em] text-[#cbd9c3]">Teman terbaik menunggu</p>
                    <h1 class="font-serif text-5xl leading-tight xl:text-6xl">Sebuah rumah baru. <span class="text-[#d4dfca]">Sebuah kisah baru.</span></h1>
                    <p class="mt-6 max-w-lg text-base leading-7 text-white/75">Bergabunglah dengan keluarga PetHaven dan temukan sahabat yang akan mengubah hari-harimu.</p>
                </div>
                <p class="relative z-10 text-sm text-white/60">Adopsi dengan kasih, rawat dengan sepenuh hati.</p>
            </section>

            <main class="flex min-h-screen flex-col px-5 py-6 sm:px-8 lg:px-12">
                <div class="flex items-center justify-between lg:hidden">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-serif text-2xl font-semibold text-[#2d4937]">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#365b45] text-white"><x-paw-mark class="h-6 w-6" /></span>
                        {{ config('app.name', 'PetHaven') }}
                    </a>
                    <a href="{{ route('home') }}" class="text-sm font-semibold text-[#68766b] hover:text-[#365b45]">Beranda</a>
                </div>

                <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-10">
                    <div class="mb-8">
                        <p class="text-sm font-semibold uppercase tracking-[0.16em] text-[#82917f]">Selamat datang</p>
                        <h2 class="mt-2 font-serif text-3xl font-semibold text-[#2d4937]">{{ $title }}</h2>
                        <p class="mt-2 text-sm leading-6 text-[#788176]">{{ $subtitle }}</p>
                    </div>
                    <div class="rounded-3xl border border-[#e6e9e1] bg-white p-6 shadow-[0_20px_60px_-35px_rgba(38,58,47,0.28)] sm:p-8">
                        <x-flash />
                        {{ $slot }}
                    </div>
                    <p class="mt-6 text-center text-xs leading-5 text-[#899389]">Dengan melanjutkan, kamu menyetujui <a href="{{ route('syarat-ketentuan.show') }}" class="font-semibold text-[#365b45] underline decoration-[#b8c9b6] underline-offset-2">Syarat &amp; Ketentuan</a> PetHaven.</p>
                </div>

                <footer class="text-center text-xs text-[#899389]">&copy; {{ date('Y') }} PetHaven. Setiap sahabat layak mendapat rumah.</footer>
            </main>
        </div>
    </body>
</html>
