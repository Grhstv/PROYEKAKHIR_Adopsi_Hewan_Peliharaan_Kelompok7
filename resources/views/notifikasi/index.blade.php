<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Notifikasi</h2>
            @if (auth()->user()->unreadNotifications->isNotEmpty())
                <form method="POST" action="{{ route('notifikasi.baca-semua') }}">@csrf
                    <button class="text-sm font-semibold text-[#365b45] hover:underline">Tandai semua dibaca</button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        <ul class="divide-y rounded-lg bg-white shadow">
            @forelse ($notifikasis as $n)
                <li class="p-4 {{ $n->read_at ? '' : 'bg-[#f3f8ef]' }}">
                    @if (isset($n->data['url']))
                        <a href="{{ $n->data['url'] }}" class="block text-sm font-semibold text-gray-800 hover:text-[#365b45]">{{ $n->data['judul'] ?? 'Notifikasi' }}</a>
                    @else
                        <div class="text-sm font-semibold text-gray-800">{{ $n->data['judul'] ?? 'Notifikasi' }}</div>
                    @endif
                    <div class="text-sm text-gray-600">{{ $n->data['pesan'] ?? '' }}</div>
                    <div class="mt-1 text-xs text-gray-400">{{ $n->created_at->diffForHumans() }}</div>
                </li>
            @empty
                <li class="p-8 text-center text-gray-500">Belum ada notifikasi.</li>
            @endforelse
        </ul>
        <div class="mt-4">{{ $notifikasis->links() }}</div>
    </div>
</x-app-layout>
