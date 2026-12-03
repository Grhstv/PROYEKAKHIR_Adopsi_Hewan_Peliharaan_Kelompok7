<x-app-layout>
    <x-flash />

    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-10 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.16em] text-[#d77d55]">Administrasi</p>
                <h1 class="mt-2 font-serif text-3xl font-semibold text-[#263a2f]">Kelola semua akun</h1>
                <p class="mt-2 max-w-3xl text-sm leading-6 text-[#68766b]">Cari akun, atur peran, ubah kata sandi, atau hapus akun. Kata sandi lama tidak dapat dilihat karena tersimpan dalam bentuk hash; admin hanya dapat mengatur kata sandi baru.</p>
            </div>
            <span class="inline-flex w-fit rounded-full bg-white px-4 py-2 text-sm font-semibold text-[#526055] shadow-sm">{{ number_format($users->total()) }} akun terdaftar</span>
        </div>

        @if ($errors->any())
            <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                <p class="font-semibold">Perubahan belum disimpan. Periksa kembali isian berikut:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="GET" action="{{ route('admin.pengguna.index') }}" class="mt-6 flex flex-col gap-3 rounded-2xl border border-[#e6e8df] bg-white p-4 shadow-sm sm:flex-row">
            <label for="cari-pengguna" class="sr-only">Cari nama atau email</label>
            <input id="cari-pengguna" type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama atau email pengguna" class="min-w-0 flex-1 rounded-xl border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
            <button type="submit" class="rounded-xl bg-[#365b45] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#294936]">Cari akun</button>
            @if ($cari !== '')
                <a href="{{ route('admin.pengguna.index') }}" class="rounded-xl border border-[#e3e7df] px-5 py-3 text-center text-sm font-semibold text-[#526055] transition hover:bg-[#f7f8f4]">Hapus pencarian</a>
            @endif
        </form>

        <section class="mt-6 overflow-hidden rounded-2xl border border-[#e6e8df] bg-white shadow-sm">
            <div class="flex flex-col gap-1 border-b border-[#edf0e9] px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <h2 class="font-semibold text-[#314638]">Daftar pengguna</h2>
                <p class="text-xs text-[#899389]">Menampilkan {{ $users->count() }} dari {{ $users->total() }} akun</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-[1050px] w-full divide-y divide-[#edf0e9] text-left text-sm">
                    <thead class="bg-[#f7f8f4] text-xs uppercase tracking-wide text-[#788176]">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold sm:px-6">Akun</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Peran saat ini</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Terdaftar</th>
                            <th scope="col" class="px-5 py-3 font-semibold sm:px-6">Kelola peran</th>
                            <th scope="col" class="px-5 py-3 font-semibold sm:px-6">Kelola akun</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#edf0e9]">
                        @forelse ($users as $user)
                            <tr class="align-top transition hover:bg-[#fbfcf9]">
                                <td class="px-5 py-4 sm:px-6">
                                    <p class="font-semibold text-[#314638]">{{ $user->name }}</p>
                                    <p class="mt-1 break-all text-xs text-[#788176]">{{ $user->email }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap gap-1.5">
                                        @forelse ($user->roles as $role)
                                            <span class="rounded-full bg-[#edf4eb] px-2.5 py-1 text-xs font-semibold text-[#42654a]">{{ $role->name === 'adopter' ? 'Customer' : ucfirst($role->name) }}</span>
                                        @empty
                                            <span class="text-xs text-[#899389]">Belum memiliki peran</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-xs text-[#788176]">{{ $user->created_at?->format('d/m/Y') ?? '-' }}</td>
                                <td class="px-5 py-4 sm:px-6">
                                    @if ($user->id !== Auth::id())
                                        <form method="POST" action="{{ route('admin.pengguna.role', $user) }}" class="flex min-w-[230px] items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <label for="role-{{ $user->id }}" class="sr-only">Peran untuk {{ $user->name }}</label>
                                            <select id="role-{{ $user->id }}" name="role" class="min-w-0 flex-1 rounded-lg border-[#e3e7df] py-2 text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                                                @foreach ($roles as $role)
                                                    <option value="{{ $role }}" @selected($user->hasRole($role))>{{ $role === 'adopter' ? 'Customer' : ucfirst($role) }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="rounded-lg bg-[#365b45] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#294936]">Simpan</button>
                                        </form>
                                    @else
                                        <span class="text-xs font-medium text-[#899389]">Akun admin aktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 sm:px-6">
                                    <div class="flex min-w-[230px] flex-col gap-3">
                                        <details class="rounded-lg border border-[#e3e7df] p-3">
                                            <summary class="cursor-pointer text-xs font-semibold text-[#365b45]">Atur kata sandi baru</summary>
                                            <form method="POST" action="{{ route('admin.pengguna.password', $user) }}" class="mt-3 flex flex-col gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <label for="password-{{ $user->id }}" class="text-xs font-medium text-[#526055]">Kata sandi baru</label>
                                                <input id="password-{{ $user->id }}" type="password" name="password" autocomplete="new-password" required class="rounded-lg border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                                                <label for="password-confirmation-{{ $user->id }}" class="text-xs font-medium text-[#526055]">Konfirmasi kata sandi</label>
                                                <input id="password-confirmation-{{ $user->id }}" type="password" name="password_confirmation" autocomplete="new-password" required class="rounded-lg border-[#e3e7df] text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                                                <button type="submit" class="rounded-lg bg-[#365b45] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#294936]">Simpan kata sandi</button>
                                            </form>
                                        </details>

                                        @if ($user->id !== Auth::id())
                                            <form method="POST" action="{{ route('admin.pengguna.destroy', $user) }}" onsubmit="return confirm('Hapus akun ini? Iklan hewannya tetap tersimpan tanpa terhubung ke akun pemilik. Tindakan ini tidak dapat dibatalkan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-full rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-50">Hapus akun</button>
                                            </form>
                                        @else
                                            <span class="text-xs font-medium text-[#899389]">Akun yang sedang digunakan tidak dapat dihapus.</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-sm text-[#788176]">Tidak ada akun yang cocok dengan pencarian.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="border-t border-[#edf0e9] px-5 py-4 sm:px-6">{{ $users->links() }}</div>
            @endif
        </section>
    </main>
</x-app-layout>
