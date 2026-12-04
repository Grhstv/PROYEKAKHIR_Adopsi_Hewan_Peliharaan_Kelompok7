<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">{{ $isRescuerList ? 'Data Rescuer' : 'Kelola Pengguna' }}</h2></x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="overflow-x-auto rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Role</th>
                        @if ($isRescuerList)
                            <th class="px-4 py-3">WhatsApp</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Status Verifikasi</th>
                        @endif
                        <th class="px-4 py-3">Ubah role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($users as $u)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $u->name }}</td>
                            <td class="px-4 py-3">{{ $u->email }}</td>
                            <td class="px-4 py-3">{{ $u->roles->pluck('name')->implode(', ') ?: '-' }}</td>
                            @if ($isRescuerList)
                                <td class="px-4 py-3">{{ $u->rescuerApplication->whatsapp }}</td>
                                <td class="px-4 py-3">{{ $u->rescuerApplication->account_type }}</td>
                                <td class="px-4 py-3">Disetujui</td>
                            @endif
                            <td class="px-4 py-3">
                                @if ($u->id !== Auth::id())
                                    <form method="POST" action="{{ route('admin.pengguna.role', $u) }}" class="flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="rounded-md border-gray-300 text-sm">
                                            @foreach ($roles as $r)
                                                <option value="{{ $r }}" @selected($u->hasRole($r))>{{ $r }}</option>
                                            @endforeach
                                        </select>
                                        <button class="rounded-md bg-gray-800 px-3 text-sm font-semibold text-white">Simpan</button>
                                    </form>
                                @else
                                    <span class="text-gray-400">(akun Anda)</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isRescuerList ? 7 : 4 }}" class="px-4 py-8 text-center text-gray-500">
                                {{ $isRescuerList ? 'Belum ada Rescuer terverifikasi.' : 'Belum ada pengguna.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
