<x-app-layout>
    <main class="mx-auto max-w-2xl px-5 py-10 sm:px-8">
        <p class="text-xs font-bold uppercase tracking-[.16em] text-[#c87852]">Program komunitas</p>
        <h1 class="mt-2 font-serif text-4xl font-semibold text-[#263a2f]">Jadi Pet Ambassador</h1>
        <p class="mt-3 text-sm leading-6 text-[#718074]">Bagikan profil hewan untuk membantu mereka menemukan rumah. Referral dicatat saat pengajuan adopsi dan reward hanya dihitung setelah proses selesai.</p>
        @if($profile)
            <a href="{{ route('ambassador.show') }}" class="mt-6 inline-flex rounded-xl bg-[#365b45] px-5 py-3 text-sm font-semibold text-white">Lihat tautan referral</a>
        @else
            <form method="POST" action="{{ route('ambassador.store') }}" class="mt-7 space-y-5 rounded-2xl border border-[#e5e9e1] bg-white p-6 shadow-sm">
                @csrf
                <div><label for="payout_method" class="text-sm font-semibold text-[#405447]">Metode penerimaan reward</label><select name="payout_method" id="payout_method" required class="mt-2 w-full rounded-xl border-[#dfe5dc]"><option value="bank">Rekening bank</option><option value="e_wallet">E-wallet</option></select></div>
                <div><label for="payout_details" class="text-sm font-semibold text-[#405447]">Detail rekening / e-wallet</label><input name="payout_details" id="payout_details" required autocomplete="off" class="mt-2 w-full rounded-xl border-[#dfe5dc]"><p class="mt-1 text-xs text-[#899389]">Data ini hanya untuk administrasi reward dan tidak ditampilkan publik.</p></div>
                <div><label for="social_url" class="text-sm font-semibold text-[#405447]">Tautan media sosial publik</label><input name="social_url" id="social_url" type="url" required placeholder="https://" class="mt-2 w-full rounded-xl border-[#dfe5dc]"></div>
                @if($errors->any())<ul class="list-disc pl-5 text-sm text-red-700">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
                <button class="rounded-xl bg-[#365b45] px-5 py-3 text-sm font-semibold text-white">Daftar program</button>
            </form>
        @endif
    </main>
</x-app-layout>
