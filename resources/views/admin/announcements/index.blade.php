<x-app-layout>
    <main class="mx-auto max-w-5xl px-5 py-10 sm:px-8">
        <p class="text-xs font-bold uppercase tracking-[.16em] text-[#c87852]">Admin PetHaven</p>
        <h1 class="mt-2 font-serif text-4xl font-semibold text-[#263a2f]">Pengumuman</h1>
        <form method="POST" action="{{ route('admin.announcements.store') }}" class="mt-6 space-y-4 rounded-2xl border border-[#e5e9e1] bg-white p-5 shadow-sm">
            @csrf
            <label class="block text-sm font-semibold text-[#405447]">Judul<input name="title" maxlength="150" required class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"></label>
            <label class="block text-sm font-semibold text-[#405447]">Isi pengumuman<textarea name="body" rows="4" maxlength="10000" required class="mt-1 w-full rounded-xl border-[#dfe5dc] font-normal"></textarea></label>
            <label class="flex items-center gap-2 text-sm text-[#526055]"><input type="checkbox" name="publish_now" value="1" checked class="rounded border-[#b9c9b8] text-[#365b45]"> Terbitkan sekarang</label>
            @if($errors->any())<ul class="list-disc pl-5 text-sm text-red-700">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
            <button class="rounded-xl bg-[#365b45] px-5 py-3 text-sm font-semibold text-white">Simpan pengumuman</button>
        </form>

        <div class="mt-7 space-y-3">
            @forelse($announcements as $announcement)
                <article class="rounded-2xl border border-[#e5e9e1] bg-white p-5">
                    <div class="flex flex-wrap justify-between gap-3"><h2 class="font-semibold text-[#314638]">{{ $announcement->title }}</h2><span class="text-xs font-semibold {{ $announcement->published_at ? 'text-green-700' : 'text-[#829084]' }}">{{ $announcement->published_at ? 'Terbit' : 'Draft' }}</span></div>
                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-[#68766b]">{{ $announcement->body }}</p>
                    <div class="mt-3 flex items-center justify-between text-xs text-[#899389]"><span>{{ $announcement->author?->name ?? 'PetHaven' }} · {{ $announcement->created_at->format('d/m/Y H:i') }}</span><form method="POST" action="{{ route('admin.announcements.toggle', $announcement) }}">@csrf @method('PATCH')<button class="font-semibold text-[#365b45]">{{ $announcement->published_at ? 'Jadikan draft' : 'Terbitkan' }}</button></form></div>
                </article>
            @empty
                <p class="rounded-xl bg-white p-6 text-center text-sm text-[#718074]">Belum ada pengumuman.</p>
            @endforelse
        </div>
        <div class="mt-5">{{ $announcements->links() }}</div>
    </main>
</x-app-layout>
