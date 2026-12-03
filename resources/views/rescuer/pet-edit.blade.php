<x-app-layout>
    <main class="mx-auto max-w-3xl px-5 py-10 sm:px-8">
        <a href="{{ route('rescuer.pets.index') }}" class="text-sm font-semibold text-[#365b45]">← Kembali ke profil hewan</a>
        <h1 class="mt-4 font-serif text-4xl font-semibold text-[#263a2f]">Ubah profil {{ $hewan->nama }}</h1>
        <p class="mt-2 text-sm text-[#718074]">Setiap perubahan akan ditinjau Admin sebelum profil ditampilkan kembali.</p>
        <form method="POST" action="{{ route('rescuer.pets.update', $hewan) }}" enctype="multipart/form-data" class="mt-6 grid gap-4 rounded-2xl border border-[#e5e9e1] bg-white p-6 sm:grid-cols-2">
            @csrf
            @method('PATCH')
            <label class="text-sm font-semibold text-[#405447]">Nama<input name="nama" value="{{ old('nama', $hewan->nama) }}" required class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"></label>
            <label class="text-sm font-semibold text-[#405447]">Kategori<select name="kategori_id" required class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal">@foreach($kategoris as $kategori)<option value="{{ $kategori->id }}" @selected(old('kategori_id', $hewan->kategori_id) == $kategori->id)>{{ $kategori->nama }}</option>@endforeach</select></label>
            <label class="text-sm font-semibold text-[#405447]">Ras<input name="ras" value="{{ old('ras', $hewan->ras) }}" class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"></label>
            <label class="text-sm font-semibold text-[#405447]">Jenis kelamin<select name="jenis_kelamin" required class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"><option value="jantan" @selected($hewan->jenis_kelamin === 'jantan')>Jantan</option><option value="betina" @selected($hewan->jenis_kelamin === 'betina')>Betina</option></select></label>
            <label class="text-sm font-semibold text-[#405447]">Umur (bulan)<input name="umur_bulan" type="number" min="0" value="{{ old('umur_bulan', $hewan->umur_bulan) }}" required class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"></label>
            <label class="text-sm font-semibold text-[#405447]">Warna<input name="warna" value="{{ old('warna', $hewan->warna) }}" class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"></label>
            <label class="text-sm font-semibold text-[#405447] sm:col-span-2">Deskripsi<textarea name="deskripsi" rows="3" required class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal">{{ old('deskripsi', $hewan->deskripsi) }}</textarea></label>
            <label class="text-sm font-semibold text-[#405447]">Kesehatan<input name="kesehatan" value="{{ old('kesehatan', $hewan->kesehatan) }}" required class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"></label>
            <label class="text-sm font-semibold text-[#405447]">Karakter<input name="karakter" value="{{ old('karakter', $hewan->karakter) }}" required class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"></label>
            <label class="text-sm font-semibold text-[#405447]">Biaya pengganti (Rp)<input name="adoption_fee" type="number" min="0" value="{{ old('adoption_fee', $hewan->adoption_fee) }}" required class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"></label>
            <label class="text-sm font-semibold text-[#405447]">Foto baru<input name="foto" type="file" accept="image/*" class="mt-1 block w-full text-sm font-normal"></label>
            <div class="flex flex-wrap gap-4 text-sm text-[#526055] sm:col-span-2">
                <label><input type="checkbox" name="sudah_vaksin" value="1" @checked(old('sudah_vaksin', $hewan->sudah_vaksin)) class="rounded border-[#b9c9b8] text-[#365b45]"> Sudah vaksin</label>
                <label><input type="checkbox" name="sudah_steril" value="1" @checked(old('sudah_steril', $hewan->sudah_steril)) class="rounded border-[#b9c9b8] text-[#365b45]"> Sudah steril</label>
                <label><input type="checkbox" name="not_protected" value="1" required class="rounded border-[#b9c9b8] text-[#365b45]"> Bukan satwa liar/dilindungi dan data benar</label>
            </div>
            @if($errors->any())<ul class="list-disc pl-5 text-sm text-red-700 sm:col-span-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
            <button class="rounded-xl bg-[#365b45] px-5 py-3 text-sm font-semibold text-white sm:col-span-2">Simpan & kirim untuk moderasi</button>
        </form>
    </main>
</x-app-layout>
