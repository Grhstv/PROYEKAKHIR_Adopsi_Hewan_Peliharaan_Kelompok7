<x-app-layout>
    <main class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-10 lg:px-8">
        <a href="{{ route('admin.pengajuan-penjual.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#52735c] transition hover:text-[#d77d55]">
            <span aria-hidden="true">←</span> Kembali ke daftar permohonan
        </a>

        <section class="mt-5 rounded-3xl border border-[#e6e8df] bg-white p-5 shadow-sm sm:p-7">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex min-w-0 items-center gap-4">
                    <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-[#edf4eb] text-xl font-bold text-[#365b45]" aria-hidden="true">{{ mb_strtoupper(mb_substr($application->user->name, 0, 1)) }}</span>
                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-[.16em] text-[#d77d55]">Pemeriksaan admin · Permohonan #{{ $application->id }}</p>
                        <h1 class="mt-1 break-words font-serif text-2xl font-semibold text-[#263a2f] sm:text-3xl">{{ $application->user->name }}</h1>
                        <p class="mt-1 break-all text-sm text-[#68766b]">{{ $application->user->email }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-3 sm:justify-end">
                    <span class="rounded-full px-3.5 py-1.5 text-sm font-semibold {{ $application->status === \App\Models\PengajuanPenjual::MENUNGGU ? 'bg-[#fcf8ed] text-[#806b3e]' : ($application->status === \App\Models\PengajuanPenjual::DISETUJUI ? 'bg-[#edf4eb] text-[#42654a]' : 'bg-[#fff1ed] text-[#a24e3d]') }}">{{ ucfirst($application->status) }}</span>
                    <span class="text-sm text-[#899389]">Diajukan {{ $application->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </section>

        <div class="mt-5 grid items-start gap-5 lg:grid-cols-[0.9fr_1.4fr]">
            <section class="rounded-3xl border border-[#e6e8df] bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[.14em] text-[#d77d55]">Data pemohon</p>
                        <h2 class="mt-1 text-lg font-semibold text-[#314638]">Profil calon penjual</h2>
                    </div>
                    <span class="rounded-full bg-[#f3f5ef] px-3 py-1 text-xs font-semibold text-[#526055]">{{ $application->user->adopterProfile?->statusKelengkapan() ?? 'Belum lengkap' }}</span>
                </div>

                @if ($application->user->adopterProfile?->foto_lingkungan)
                    <a href="{{ route('adopter.profile.foto', $application->user->adopterProfile) }}" target="_blank" rel="noopener noreferrer" class="mt-5 block overflow-hidden rounded-2xl border border-[#e6e8df]">
                        <img src="{{ route('adopter.profile.foto', $application->user->adopterProfile) }}" alt="Foto lingkungan calon penjual" class="h-48 w-full object-cover transition hover:scale-[1.02]">
                        <span class="block bg-[#f7f8f4] px-4 py-2.5 text-sm font-semibold text-[#365b45]">Lihat foto lingkungan</span>
                    </a>
                @endif

                <dl class="mt-5 grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-1">
                    <div class="rounded-xl bg-[#f7f8f4] p-3.5">
                        <dt class="text-xs font-medium text-[#899389]">Nama lengkap</dt>
                        <dd class="mt-1 break-words font-semibold text-[#405447]">{{ $application->user->adopterProfile?->nama_lengkap ?: 'Belum diisi' }}</dd>
                    </div>
                    <div class="rounded-xl bg-[#f7f8f4] p-3.5">
                        <dt class="text-xs font-medium text-[#899389]">Nomor WhatsApp</dt>
                        <dd class="mt-1 font-semibold text-[#405447]">{{ $application->user->adopterProfile?->no_telepon ?: 'Belum diisi' }}</dd>
                    </div>
                    <div class="rounded-xl bg-[#f7f8f4] p-3.5">
                        <dt class="text-xs font-medium text-[#899389]">Tanggal lahir</dt>
                        <dd class="mt-1 font-semibold text-[#405447]">{{ $application->user->adopterProfile?->tanggal_lahir?->format('d/m/Y') ?? 'Belum diisi' }}</dd>
                    </div>
                    <div class="rounded-xl bg-[#f7f8f4] p-3.5">
                        <dt class="text-xs font-medium text-[#899389]">Pekerjaan</dt>
                        <dd class="mt-1 break-words font-semibold text-[#405447]">{{ $application->user->adopterProfile?->pekerjaan ?: 'Belum diisi' }}</dd>
                    </div>
                    <div class="rounded-xl bg-[#f7f8f4] p-3.5 sm:col-span-2 lg:col-span-1">
                        <dt class="text-xs font-medium text-[#899389]">Alamat</dt>
                        <dd class="mt-1 break-words leading-6 text-[#405447]">{{ collect([$application->user->adopterProfile?->alamat, $application->user->adopterProfile?->kecamatan, $application->user->adopterProfile?->kabupaten_kota, $application->user->adopterProfile?->provinsi, $application->user->adopterProfile?->kode_pos])->filter()->implode(', ') ?: 'Belum diisi' }}</dd>
                    </div>
                </dl>
            </section>

            <div class="space-y-5">
                <section class="rounded-3xl border border-[#e6e8df] bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex items-center gap-3 border-b border-[#edf0e9] pb-4">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#edf4eb] text-sm font-bold text-[#365b45]" aria-hidden="true">01</span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[.14em] text-[#d77d55]">Rencana usaha</p>
                            <h2 class="mt-0.5 text-lg font-semibold text-[#314638]">Informasi permohonan</h2>
                        </div>
                    </div>

                    <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                        <div class="rounded-xl bg-[#f7f8f4] p-3.5">
                            <dt class="text-xs font-medium text-[#899389]">Cakupan penjualan setelah disetujui</dt>
                            <dd class="mt-1 font-semibold text-[#405447]">Semua jenis hewan</dd>
                        </div>
                        <div class="rounded-xl bg-[#f7f8f4] p-3.5">
                            <dt class="text-xs font-medium text-[#899389]">Perkiraan jumlah</dt>
                            <dd class="mt-1 font-semibold text-[#405447]">{{ $application->jumlah_hewan }} ekor</dd>
                        </div>
                        <div class="rounded-xl border border-[#edf0e9] p-4 sm:col-span-2">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-[#899389]">Alasan menjadi penjual</dt>
                            <dd class="mt-2 whitespace-pre-line leading-6 text-[#405447]">{{ $application->alasan }}</dd>
                        </div>
                        <div class="rounded-xl border border-[#edf0e9] p-4 sm:col-span-2">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-[#899389]">Pengalaman</dt>
                            <dd class="mt-2 whitespace-pre-line leading-6 text-[#405447]">{{ $application->pengalaman }}</dd>
                        </div>
                        <div class="rounded-xl border border-[#edf0e9] p-4 sm:col-span-2">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-[#899389]">Rencana perawatan dan penyerahan</dt>
                            <dd class="mt-2 whitespace-pre-line leading-6 text-[#405447]">{{ $application->rencana_perawatan }}</dd>
                        </div>
                    </dl>

                    <div class="mt-4 rounded-xl border border-[#e6e8df] bg-[#f7f8f4] p-4 text-sm leading-6 text-[#68766b]">
                        <p>Syarat versi {{ $application->terms_version }} disetujui pada {{ $application->terms_accepted_at?->format('d/m/Y H:i') ?? 'Tidak tercatat' }}.</p>
                        <p class="mt-1">Pernyataan kepemilikan atau izin: <span class="font-semibold text-[#405447]">{{ $application->konfirmasi_pemilik ? 'Disetujui' : 'Belum disetujui' }}</span>.</p>
                    </div>
                </section>

                @if ($application->catatan_admin)
                    <section class="rounded-2xl border border-[#e6e8df] bg-white p-5 shadow-sm sm:p-6">
                        <h2 class="font-semibold text-[#314638]">Catatan admin</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-[#68766b]">{{ $application->catatan_admin }}</p>
                    </section>
                @endif

                @if ($application->status === \App\Models\PengajuanPenjual::MENUNGGU)
                    <section class="rounded-3xl border border-[#e6e8df] bg-white p-5 shadow-sm sm:p-6">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[.14em] text-[#d77d55]">Tindak lanjut</p>
                            <h2 class="mt-1 text-lg font-semibold text-[#314638]">Tentukan keputusan</h2>
                            <p class="mt-1 text-sm leading-6 text-[#788176]">Periksa kelengkapan profil dan rencana pemohon sebelum mengubah akses akun.</p>
                        </div>
                        <div class="mt-5 grid gap-4 xl:grid-cols-2">
                            <form method="POST" action="{{ route('admin.pengajuan-penjual.setujui', $application) }}" class="flex flex-col rounded-2xl border border-[#dfe9dc] bg-[#f8faf6] p-4 sm:p-5">
                                @csrf
                                <h3 class="font-semibold text-[#365b45]">Setujui permohonan</h3>
                                <p class="mt-1 text-sm leading-5 text-[#68766b]">Pemohon akan mendapat akses memasang dan mengelola iklan hewan.</p>
                                <label for="catatan_admin_terima" class="mt-4 block text-sm font-medium text-[#526055]">Catatan persetujuan <span class="font-normal text-[#899389]">(opsional)</span></label>
                                <textarea id="catatan_admin_terima" name="catatan_admin" rows="3" maxlength="1000" class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]"></textarea>
                                <button class="mt-4 w-full rounded-xl bg-[#365b45] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#294936]">Setujui dan aktifkan akun</button>
                            </form>
                            <form method="POST" action="{{ route('admin.pengajuan-penjual.tolak', $application) }}" class="flex flex-col rounded-2xl border border-[#f0e2de] bg-[#fffaf8] p-4 sm:p-5">
                                @csrf
                                <h3 class="font-semibold text-[#9a4f40]">Tolak permohonan</h3>
                                <p class="mt-1 text-sm leading-5 text-[#788176]">Sampaikan alasan yang jelas agar pemohon memahami keputusan admin.</p>
                                <label for="catatan_admin_tolak" class="mt-4 block text-sm font-medium text-[#526055]">Alasan penolakan <span class="font-normal text-[#899389]">(minimal 20 karakter)</span></label>
                                <textarea id="catatan_admin_tolak" name="catatan_admin" rows="3" minlength="20" maxlength="1000" required class="mt-1 w-full rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">{{ old('catatan_admin') }}</textarea>
                                <x-input-error :messages="$errors->get('catatan_admin')" class="mt-2" />
                                <button class="mt-4 w-full rounded-xl border border-[#eed7d1] bg-white px-4 py-3 text-sm font-semibold text-[#a24e3d] transition hover:bg-[#fff1ed]">Tolak permohonan</button>
                            </form>
                        </div>
                    </section>
                @else
                    <p class="rounded-2xl border border-[#e6e8df] bg-white p-5 text-sm leading-6 text-[#68766b] shadow-sm">Permohonan sudah diproses oleh <span class="font-semibold text-[#405447]">{{ $application->pemroses?->name ?? 'admin' }}</span> pada {{ $application->diproses_at?->format('d/m/Y H:i') ?? 'tanggal tidak tercatat' }}. Keputusan tidak dapat diproses ulang.</p>
                @endif
            </div>
        </div>
    </main>
</x-app-layout>
