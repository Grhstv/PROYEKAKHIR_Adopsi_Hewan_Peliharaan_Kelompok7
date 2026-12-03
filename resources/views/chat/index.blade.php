<x-app-layout>
    <main class="mx-auto max-w-[1500px] px-3 py-5 sm:px-6 lg:px-8">
        <section class="grid min-h-[72vh] overflow-hidden rounded-2xl border border-[#e4e8df] bg-white shadow-sm lg:grid-cols-[340px_minmax(0,1fr)]">
            <aside class="flex flex-col border-b border-[#e8ece5] bg-[#fbfcf9] lg:border-b-0 lg:border-r">
                <div class="p-5">
                    <div class="flex items-center justify-between">
                        <div><p class="text-xs font-bold uppercase tracking-[.15em] text-[#c87852]">PetHaven inbox</p><h1 class="mt-1 font-serif text-2xl font-semibold text-[#263a2f]">Percakapan</h1></div>
                        <form method="POST" action="{{ route('chat.support') }}">@csrf<button class="rounded-xl bg-[#365b45] px-3 py-2 text-xs font-semibold text-white">Chat Admin</button></form>
                    </div>
                    <form method="GET" action="{{ route('chat.index') }}" class="mt-4">
                        <label for="chat-search" class="sr-only">Cari percakapan</label>
                        <input id="chat-search" name="q" value="{{ $search }}" placeholder="Cari nama..." class="w-full rounded-xl border-[#e1e6de] bg-white text-sm focus:border-[#78977a] focus:ring-[#78977a]">
                    </form>
                    <nav class="mt-4 flex gap-1 rounded-xl bg-[#eff2ec] p-1 text-xs font-semibold">
                        @foreach(['' => 'Semua', 'unread' => 'Belum Dibaca', 'adoption' => 'Proses Adopsi'] as $value => $label)
                            <a href="{{ route('chat.index', array_filter(['q' => $search, 'filter' => $value])) }}" class="flex-1 rounded-lg px-2 py-2 text-center {{ $filter === $value ? 'bg-white text-[#365b45] shadow-sm' : 'text-[#788176]' }}">{{ $label }}</a>
                        @endforeach
                    </nav>
                </div>
                <div class="max-h-[65vh] flex-1 divide-y divide-[#edf0e9] overflow-y-auto lg:max-h-none">
                    @forelse($conversations as $item)
                        @php
                            $otherUser = $item->adopter_id === auth()->id() ? $item->rescuer : $item->adopter;
                            $lastMessage = $item->messages->first();
                            $partnerName = $item->is_admin_support ? 'Admin PetHaven' : ($otherUser?->name ?? 'PetHaven');
                        @endphp
                        <a href="{{ route('chat.show', $item) }}" class="flex gap-3 px-4 py-4 transition hover:bg-[#f2f5ef] {{ $conversation?->id === $item->id ? 'bg-[#eef4ec]' : '' }}">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-[#e6eee2] font-semibold text-[#365b45]">{{ mb_strtoupper(mb_substr($partnerName, 0, 1)) }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-center justify-between gap-2"><span class="truncate text-sm font-semibold text-[#314638]">{{ $partnerName }}</span><span class="shrink-0 text-[10px] text-[#99a197]">{{ $item->last_message_at?->diffForHumans() }}</span></span>
                                <span class="mt-0.5 block text-[11px] text-[#829084]">{{ $item->is_admin_support ? 'Tim bantuan' : ($item->adopter_id === auth()->id() ? 'Rescuer / Shelter' : 'Adopter') }}@if($item->hewan) · {{ $item->hewan->nama }}@endif</span>
                                <span class="mt-1 flex items-center justify-between gap-2"><span class="truncate text-xs text-[#788176]">{{ $lastMessage?->body ?? ($lastMessage?->type === 'photo' ? 'Foto terlampir' : 'Mulai percakapan') }}</span>@if($item->unread_count)<span class="grid h-5 min-w-5 place-items-center rounded-full bg-[#d77d55] px-1 text-[10px] font-bold text-white">{{ $item->unread_count }}</span>@endif</span>
                            </span>
                        </a>
                    @empty
                        <p class="px-5 py-10 text-center text-sm text-[#829084]">Belum ada percakapan. Mulai dari profil sahabat atau hubungi Admin.</p>
                    @endforelse
                </div>
            </aside>

            <div class="flex min-h-[65vh] min-w-0 flex-col">
                @if($conversation)
                    @php
                        $partner = $conversation->adopter_id === auth()->id() ? $conversation->rescuer : $conversation->adopter;
                        $partnerName = $conversation->is_admin_support ? 'Admin PetHaven' : ($partner?->name ?? 'PetHaven');
                    @endphp
                    @php($inputLocked = $inputLocked ?? false)
                    <header class="flex items-center justify-between border-b border-[#edf0e9] px-5 py-4">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-full bg-[#e6eee2] font-semibold text-[#365b45]">{{ mb_strtoupper(mb_substr($partnerName, 0, 1)) }}</span>
                            <div><h2 class="font-semibold text-[#314638]">{{ $partnerName }}</h2><p class="text-xs text-[#829084]">{{ $conversation->is_admin_support ? 'Ruang bantuan resmi PetHaven' : 'Percakapan adopsi · ' . ($conversation->hewan?->nama ?? 'PetHaven') }}</p></div>
                        </div>
                        <span class="inline-flex items-center gap-2 rounded-full bg-[#edf4eb] px-3 py-1.5 text-xs font-semibold text-[#4c7552]"><span class="h-2 w-2 rounded-full bg-[#6d9a70]"></span>Aman di PetHaven</span>
                    </header>

                    @if($conversation->hewan)
                        <section class="sticky top-0 z-10 mx-4 mt-4 flex items-center gap-3 rounded-xl border border-[#e2e8de] bg-[#fbfcf9]/95 p-3 shadow-sm backdrop-blur sm:mx-6">
                            <img src="{{ $conversation->hewan->foto_src }}" alt="Foto {{ $conversation->hewan->nama }}" class="h-14 w-14 rounded-lg object-cover">
                            <div class="min-w-0 flex-1">
                                <h3 class="truncate font-semibold text-[#314638]">{{ $conversation->hewan->nama }}</h3>
                                <p class="text-xs text-[#788176]">{{ ucfirst(str_replace('_', ' ', $conversation->hewan->status)) }} · {{ $conversation->hewan->adoption_fee ? 'Rp'.number_format($conversation->hewan->adoption_fee, 0, ',', '.') : 'Tanpa biaya pengganti' }}</p>
                            </div>
                            @if(auth()->user()->can('mengajukan adopsi') && $conversation->hewan->status === \App\Models\Hewan::TERSEDIA)
                                <a href="{{ route('adopsi.create', $conversation->hewan) }}" class="shrink-0 rounded-lg bg-[#365b45] px-3 py-2 text-xs font-semibold text-white">Ajukan Adopsi</a>
                            @elseif(auth()->user()->can('kelola pengajuan adopsi'))
                                <a href="{{ route('rescuer.adoptions.index') }}" class="shrink-0 rounded-lg border border-[#dfe5dc] px-3 py-2 text-xs font-semibold text-[#365b45]">Lihat Formulir</a>
                            @else
                                <a href="{{ route('hewan.show', $conversation->hewan) }}" class="shrink-0 rounded-lg border border-[#dfe5dc] px-3 py-2 text-xs font-semibold text-[#365b45]">Lihat Profil</a>
                            @endif
                        </section>
                    @endif

                    <div class="flex-1 space-y-3 overflow-y-auto bg-[#fbfcf9] px-4 py-5 sm:px-6">
                        @forelse($messages as $message)
                            @if(in_array($message->type, [\App\Models\Message::SYSTEM, \App\Models\Message::SECURITY], true))
                                <div class="mx-auto max-w-xl rounded-xl {{ $message->type === \App\Models\Message::SECURITY ? 'border border-[#f1dfb6] bg-[#fcf8ed] text-[#806b3e]' : 'bg-[#eef2ec] text-[#718074]' }} px-4 py-2.5 text-center text-xs leading-5">{{ $message->body }}</div>
                            @elseif($message->type === \App\Models\Message::PET_CARD)
                                <article class="mx-auto max-w-sm overflow-hidden rounded-2xl border border-[#e2e8de] bg-white shadow-sm">
                                    <div class="flex gap-3 p-3"><img src="{{ $message->metadata['photo'] ?? '' }}" alt="" class="h-16 w-16 rounded-xl bg-[#eef2ec] object-cover"><div><p class="text-[10px] font-bold uppercase tracking-wider text-[#c87852]">Profil Hewan</p><h3 class="mt-1 font-semibold text-[#314638]">{{ $message->metadata['name'] ?? 'Sahabat PetHaven' }}</h3><p class="text-xs text-[#788176]">{{ ucfirst(str_replace('_', ' ', $message->metadata['status'] ?? 'tersedia')) }} · {{ !empty($message->metadata['adoption_fee']) ? 'Rp'.number_format($message->metadata['adoption_fee'], 0, ',', '.') : 'Tanpa biaya pengganti' }}</p></div></div>
                                    @if($conversation->hewan)<a href="{{ route('hewan.show', $conversation->hewan) }}" class="block border-t border-[#edf0e9] px-3 py-2 text-center text-xs font-semibold text-[#365b45]">Lihat profil →</a>@endif
                                </article>
                            @elseif($message->type === \App\Models\Message::ADOPTION_CARD)
                                <div class="mx-auto max-w-sm rounded-xl border border-[#dfe5dc] bg-white p-4 text-sm">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#c87852]">Status Formulir Adopsi</p><p class="mt-1 text-[#405447]">{{ $message->body }}</p>
                                    @if(isset($message->metadata['status']))<p class="mt-2 text-xs font-semibold text-[#365b45]">Status: {{ str_replace('_', ' ', $message->metadata['status']) }}</p>@endif
                                </div>
                            @else
                                @php($mine = $message->sender_id === auth()->id())
                                <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                                    <article class="max-w-[85%] rounded-2xl px-4 py-3 {{ $mine ? 'rounded-br-md bg-[#365b45] text-white' : 'rounded-bl-md border border-[#e6e9e2] bg-white text-[#405447]' }}">
                                        @if($message->attachment_path)
                                            <a href="{{ route('chat.attachment', $message) }}" target="_blank" rel="noopener"><img src="{{ route('chat.attachment', $message) }}" alt="Lampiran percakapan" class="mb-2 max-h-64 rounded-lg object-cover"></a>
                                        @endif
                                        @if($message->body)<p class="whitespace-pre-line text-sm leading-6">{{ $message->body }}</p>@endif
                                        <p class="mt-1 text-right text-[10px] {{ $mine ? 'text-white/70' : 'text-[#99a197]' }}">{{ $message->created_at->format('H:i') }}</p>
                                    </article>
                                </div>
                            @endif
                        @empty
                            <p class="py-12 text-center text-sm text-[#829084]">Belum ada pesan. Sapa Rescuer untuk memulai percakapan.</p>
                        @endforelse
                    </div>

                    @if($inputLocked)
                        <div class="border-t border-[#edf0e9] bg-[#f7f8f4] p-5 text-center text-sm text-[#788176]">Input dikunci karena hewan telah diadopsi oleh pengguna lain.</div>
                    @else
                        <form method="POST" action="{{ route('chat.store', $conversation) }}" enctype="multipart/form-data" class="border-t border-[#edf0e9] bg-white p-4 sm:p-5">
                            @csrf
                            <div class="mb-3 flex flex-wrap gap-2">
                                @foreach(['Apakah hewan ini sudah vaksin?', 'Boleh tahu karakter hariannya?', 'Bagaimana proses skrining adopsi?'] as $prompt)
                                    <button type="button" onclick="document.getElementById('message-body').value = @js($prompt)" class="rounded-full border border-[#e2e8de] px-3 py-1.5 text-[11px] font-medium text-[#68766b] hover:bg-[#f3f6f1]">{{ $prompt }}</button>
                                @endforeach
                            </div>
                            @error('body')<p class="mb-2 text-xs text-red-700">{{ $message }}</p>@enderror
                            @error('attachment')<p class="mb-2 text-xs text-red-700">{{ $message }}</p>@enderror
                            <div class="flex items-end gap-2">
                                <label for="chat-attachment" class="grid h-11 w-11 shrink-0 cursor-pointer place-items-center rounded-xl border border-[#e1e6de] text-[#68766b]" title="Lampirkan foto atau video">＋</label>
                                <input id="chat-attachment" name="attachment" type="file" accept="image/*,video/mp4,video/quicktime,video/webm" class="sr-only">
                                <textarea id="message-body" name="body" rows="1" maxlength="3000" placeholder="Tulis pesan..." class="max-h-32 min-h-11 flex-1 resize-y rounded-xl border-[#e1e6de] text-sm focus:border-[#78977a] focus:ring-[#78977a]"></textarea>
                                <button class="h-11 shrink-0 rounded-xl bg-[#365b45] px-4 text-sm font-semibold text-white hover:bg-[#294936]">Kirim</button>
                            </div>
                            <p class="mt-2 text-[10px] text-[#899389]">Jangan transfer di luar sistem. Foto/video maksimal 20 MB.</p>
                        </form>
                    @endif
                @else
                    <div class="grid flex-1 place-items-center p-8 text-center">
                        <div><span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-[#edf3e9] text-3xl text-[#52735c]">✉</span><h2 class="mt-4 font-serif text-2xl font-semibold text-[#314638]">Ruang komunikasi yang aman</h2><p class="mt-2 max-w-md text-sm leading-6 text-[#788176]">Pilih percakapan di sisi kiri atau mulai chat dari profil hewan untuk berdiskusi dengan Rescuer.</p></div>
                    </div>
                @endif
            </div>
        </section>
    </main>
</x-app-layout>
