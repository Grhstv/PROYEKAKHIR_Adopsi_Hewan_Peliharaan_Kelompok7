<x-app-layout>
    <main class="mx-auto max-w-7xl px-5 py-10 sm:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.16em] text-[#c87852]">Ruang Rescuer</p>
                <h1 class="mt-2 font-serif text-4xl font-semibold text-[#263a2f]">Profil hewan saya</h1>
                <p class="mt-2 text-sm text-[#718074]">Profil baru akan diperiksa Admin sebelum tampil di katalog.</p>
            </div>
            <a href="{{ route('rescuer.adoptions.index') }}" class="rounded-xl border border-[#dfe5dc] bg-white px-4 py-3 text-sm font-semibold text-[#365b45]">Tinjau formulir adopsi</a>
        </div>

        <form method="POST" action="{{ route('rescuer.pets.store') }}" enctype="multipart/form-data" class="mt-7 grid gap-4 rounded-2xl border border-[#e5e9e1] bg-white p-5 shadow-sm sm:grid-cols-2 lg:grid-cols-3">
            @csrf
            <h2 class="font-semibold text-[#365b45] sm:col-span-2 lg:col-span-3">Tambah profil hewan</h2>
            <label class="text-sm font-semibold text-[#405447]">Nama<input name="nama" required class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"></label>
            <label class="text-sm font-semibold text-[#405447]">Kategori<select name="kategori_id" required class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"><option value="">Pilih kategori</option>@foreach($kategoris as $kategori)<option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>@endforeach</select></label>
            <label class="text-sm font-semibold text-[#405447]">Ras<input name="ras" class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"></label>
            <label class="text-sm font-semibold text-[#405447]">Jenis kelamin<select name="jenis_kelamin" required class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"><option value="jantan">Jantan</option><option value="betina">Betina</option></select></label>
            <label class="text-sm font-semibold text-[#405447]">Umur (bulan)<input name="umur_bulan" type="number" min="0" required class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"></label>
            <label class="text-sm font-semibold text-[#405447]">Warna<input name="warna" class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"></label>
            <label class="text-sm font-semibold text-[#405447] sm:col-span-2">Deskripsi<textarea name="deskripsi" rows="3" required class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"></textarea></label>
            <label class="text-sm font-semibold text-[#405447]">Kesehatan<input name="kesehatan" required placeholder="Jelaskan kondisi kesehatan" class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"></label>
            <label class="text-sm font-semibold text-[#405447]">Karakter<input name="karakter" required placeholder="Contoh: ramah, aktif" class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"></label>
            <label class="text-sm font-semibold text-[#405447]">Biaya pengganti (Rp)<input name="adoption_fee" type="number" min="0" value="0" required class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"></label>
            <label class="text-sm font-semibold text-[#405447]">Foto<input name="foto" type="file" accept="image/*" class="mt-1 block w-full text-sm font-normal"></label>
            <div class="flex flex-wrap gap-4 text-sm text-[#526055] sm:col-span-2">
                <label><input type="checkbox" name="sudah_vaksin" value="1" class="rounded border-[#b9c9b8] text-[#365b45]"> Sudah vaksin</label>
                <label><input type="checkbox" name="sudah_steril" value="1" class="rounded border-[#b9c9b8] text-[#365b45]"> Sudah steril</label>
                <label><input type="checkbox" name="not_protected" value="1" required class="rounded border-[#b9c9b8] text-[#365b45]"> Bukan satwa liar/dilindungi dan data benar</label>
            </div>
            <div class="sm:col-span-2 lg:col-span-3">
                @if($errors->any())<ul class="mb-3 list-disc pl-5 text-sm text-red-700">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
                <button class="rounded-xl bg-[#365b45] px-5 py-3 text-sm font-semibold text-white">Kirim untuk moderasi</button>
            </div>
        </form>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($hewans as $hewan)
                <article class="rounded-2xl border border-[#e5e9e1] bg-white p-4">
                    <div class="flex items-center gap-4">
                        <img src="{{ $hewan->foto_src }}" alt="" class="h-16 w-16 rounded-xl object-cover">
                        <div><h2 class="font-semibold text-[#314638]">{{ $hewan->nama }}</h2><p class="text-sm text-[#718074]">{{ $hewan->kategori->nama }}</p><p class="text-xs text-[#718074]">Moderasi: {{ str_replace('_', ' ', $hewan->moderation_status) }}</p></div>
                    </div>
                    @if($hewan->moderation_reason)<p class="mt-3 text-sm text-[#9c513f]">{{ $hewan->moderation_reason }}</p>@endif
                    <a href="{{ route('rescuer.pets.edit', $hewan) }}" class="mt-3 inline-flex text-sm font-semibold text-[#365b45]">Ubah profil</a>
                </article>
            @empty
                <p class="col-span-full rounded-2xl bg-white p-8 text-center text-[#718074]">Belum ada profil hewan.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $hewans->links() }}</div>
    </main>
</x-app-layout>
