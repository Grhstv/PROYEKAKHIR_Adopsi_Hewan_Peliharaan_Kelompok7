<section class="rounded-2xl border border-[#e5e8df] bg-white p-5 shadow-sm sm:p-8">
    <div class="flex flex-col gap-3 border-b border-[#edf0e9] pb-5 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.16em] text-[#d77d55]">Pengaturan PetHaven</p>
            <h2 class="mt-1 font-serif text-2xl font-semibold text-[#2d4937]">Syarat &amp; Ketentuan</h2>
            <p class="mt-2 text-sm leading-6 text-[#68766b]">Versi {{ $terms->version ?? 1 }} · Perubahan akan tampil pada halaman publik dan formulir pengajuan.</p>
        </div>
        <a href="{{ route('syarat-ketentuan.show') }}" class="shrink-0 text-sm font-semibold text-[#365b45] hover:underline">Lihat halaman publik</a>
    </div>

    <article class="whitespace-pre-line py-5 text-sm leading-7 text-[#46564a]">{{ $terms->content }}</article>

    <details class="border-t border-[#edf0e9] pt-5">
        <summary class="cursor-pointer text-sm font-semibold text-[#365b45]">Ubah isi syarat &amp; ketentuan</summary>
        <form method="POST" action="{{ route('admin.syarat-ketentuan.update') }}" class="mt-4 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="content" class="mb-2 block text-sm font-semibold text-[#405447]">Isi syarat dan ketentuan</label>
                <textarea id="content" name="content" rows="20" maxlength="20000" required class="block w-full rounded-xl border-[#dfe5dc] bg-[#fcfcfa] text-sm leading-7 text-[#34483a] shadow-sm focus:border-[#52735c] focus:ring-[#52735c]">{{ old('content', $terms->content) }}</textarea>
                <p class="mt-2 text-xs text-[#849084]">Maksimal 20.000 karakter.</p>
                <x-input-error :messages="$errors->get('content')" class="mt-2" />
            </div>
            <div class="flex justify-end">
                <button type="submit" class="rounded-xl bg-[#365b45] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#294936] focus:outline-none focus:ring-2 focus:ring-[#365b45] focus:ring-offset-2">Simpan perubahan</button>
            </div>
        </form>
    </details>
</section>
