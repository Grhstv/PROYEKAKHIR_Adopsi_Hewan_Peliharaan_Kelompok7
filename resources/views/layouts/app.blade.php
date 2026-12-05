@php
    $authenticatedUser = auth()->user();
    $isDashboardLayout = $authenticatedUser
        && $authenticatedUser->hasAnyRole(['admin', 'petugas', 'adopter', 'rescuer'])
        && request()->routeIs(
            'dashboard',
            'admin.*',
            'petugas.*',
            'profile.*',
            'adopter.profile.*',
            'adopsi.*',
            'favorites.*',
            'hewan.*',
            'penitipan.*',
            'rescuer.*',
            'ambassador.*',
            'laporan.customer',
            'notifikasi.*'
        );

    if ($isDashboardLayout) {
        $roleName = collect(['admin', 'petugas', 'rescuer', 'adopter'])
            ->first(fn (string $role): bool => $authenticatedUser->hasRole($role))
            ?? $authenticatedUser->getRoleNames()->first();
        $roleLabels = [
            'admin' => 'Administrator',
            'petugas' => 'Petugas',
            'adopter' => 'Adopter',
            'rescuer' => 'Adopter / Rescuer',
            'pet_ambassador' => 'Pet Ambassador',
        ];
        $userRoleLabel = $roleLabels[$roleName] ?? \Illuminate\Support\Str::headline($roleName ?? 'Pengguna');
        $userInitial = mb_strtoupper(mb_substr($authenticatedUser->name, 0, 1));
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta name="theme-color" content="#f7f6f1">
        <meta name="description" content="Temukan teman baru dan beri mereka rumah yang penuh kasih bersama PetHaven.">
        <title>@yield('title', config('app.name', 'PetHaven'))</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|dm-serif-display:400&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-[#263a2f]">
        @if ($isDashboardLayout)
            <div
                x-data="{ sidebarOpen: false }"
                x-init="$watch('sidebarOpen', open => document.body.classList.toggle('overflow-hidden', open && window.innerWidth < 768))"
                @resize.window="document.body.classList.toggle('overflow-hidden', sidebarOpen && window.innerWidth < 768)"
                @keydown.escape.window="sidebarOpen = false"
                class="min-h-screen bg-[#f7f6f1]"
            >
                @include('layouts.partials.sidebar', ['userRoleLabel' => $userRoleLabel, 'userInitial' => $userInitial])

                <div class="min-h-screen md:ml-56 lg:ml-64">
                    @include('layouts.partials.navbar', [
                        'userRoleLabel' => $userRoleLabel,
                        'userInitial' => $userInitial,
                    ])

                    <main class="flex min-h-[calc(100vh-5rem)] flex-col bg-[#f7f6f1] p-4 sm:p-6 lg:p-8">
                        <x-flash />
                        @if (isset($header) && $header)
                            <div class="mb-6">{{ $header }}</div>
                        @endif
                        @yield('content', $slot ?? '')

                        <footer class="mt-auto border-t border-[#e5e8df] pt-5 text-xs text-[#788176]">
                            &copy; {{ date('Y') }} {{ config('app.name', 'PetHaven') }}. Setiap sahabat layak mendapat rumah yang penuh kasih.
                        </footer>
                    </main>
                </div>
            </div>
        @else
            <div class="min-h-screen bg-[#f7f6f1]">
                @include('layouts.navigation')

                @isset($header)
                    <header class="border-b border-[#e5e8df] bg-white">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main>
                    <x-flash />
                    @yield('content', $slot ?? '')
                </main>

                <footer class="border-t border-[#e5e8df] bg-white">
                    <div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-7 text-sm text-[#788176] sm:flex-row sm:items-center sm:justify-between sm:px-8 lg:px-10">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-semibold text-[#365b45]"><x-paw-mark class="h-5 w-5" /> {{ config('app.name', 'PetHaven') }}</a>
                        <p>&copy; {{ date('Y') }} PetHaven. Setiap sahabat layak mendapat rumah yang penuh kasih.</p>
                        <a href="https://wa.me/6285704774782" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#365b45] hover:underline">Hubungi admin via WhatsApp: 085704774782</a>
                    </div>
            </div>
        @endif
    </body>
</html>
