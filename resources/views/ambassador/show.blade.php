<x-app-layout>
    <main class="mx-auto max-w-7xl px-5 py-10 sm:px-8">
        <p class="text-xs font-bold uppercase tracking-[.16em] text-[#c87852]">Pet Ambassador</p>
        <h1 class="mt-2 font-serif text-4xl font-semibold text-[#263a2f]">Tautan referral kamu</h1>
        <section class="mt-6 rounded-2xl border border-[#e5e9e1] bg-white p-6 shadow-sm">
            <p class="text-sm text-[#718074]">Kode unik: <strong class="text-[#365b45]">{{ $profile->referral_code }}</strong></p>
            <p class="mt-2 text-sm text-[#718074]">Poin reward: <strong class="text-[#365b45]">{{ number_format($profile->reward_points) }}</strong></p>
            <p class="mt-1 text-xs text-[#899389]">Reward akan tercatat setelah adopsi terkonfirmasi. Pembayaran reward memerlukan pemeriksaan Admin.</p>
        </section>
        <h2 class="mt-9 font-serif text-2xl font-semibold text-[#263a2f]">Bagikan profil hewan</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($hewans as $hewan)
                <article class="rounded-2xl border border-[#e5e9e1] bg-white p-4">
                    <h3 class="font-semibold text-[#314638]">{{ $hewan->nama }}</h3>
                    <input readonly value="{{ route('hewan.show', $hewan).'?ref='.$profile->referral_code }}" onclick="this.select()" class="mt-3 w-full rounded-lg border-[#dfe5dc] text-xs text-[#526055]">
                </article>
            @endforeach
        </div>
    </main>
</x-app-layout>
