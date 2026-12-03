@extends('layouts.app')

@section('title', 'Pengaturan Profil | PetHaven')
@section('page_title', 'Pengaturan Profil')
@section('page_subtitle', 'Kelola informasi akun dan keamanan.')

@section('content')
    <div class="mx-auto w-full max-w-5xl space-y-6">
        <section class="rounded-2xl border border-[#e5e8df] bg-white p-5 shadow-sm sm:p-8">
            <div class="max-w-2xl">
                <h2 class="font-semibold text-[#263a2f]">Informasi Profil</h2>
                <p class="mt-1 text-sm text-[#788176]">Perbarui nama dan alamat email akunmu.</p>
                <div class="mt-6">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-[#e5e8df] bg-white p-5 shadow-sm sm:p-8">
            <div class="max-w-2xl">
                <h2 class="font-semibold text-[#263a2f]">Keamanan Akun</h2>
                <p class="mt-1 text-sm text-[#788176]">Gunakan kata sandi yang kuat untuk melindungi akun.</p>
                <div class="mt-6">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </section>

        @isset($terms)
            @include('admin.syarat-ketentuan._form', ['terms' => $terms])
        @endisset

        <section class="rounded-2xl border border-rose-100 bg-white p-5 shadow-sm sm:p-8">
            <div class="max-w-2xl">
                <h2 class="font-semibold text-rose-700">Hapus Akun</h2>
                <p class="mt-1 text-sm text-[#788176]">Penghapusan akun tidak dapat dibatalkan.</p>
                <div class="mt-6">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </section>
    </div>
@endsection
