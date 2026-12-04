<x-app-layout>
    <main class="mx-auto max-w-7xl px-5 py-10 sm:px-8">
        <p class="text-xs font-bold uppercase tracking-[.16em] text-[#c87852]">Admin PetHaven</p>
        <h1 class="mt-2 font-serif text-4xl font-semibold text-[#263a2f]">Verifikasi Pendaftaran Rescuer</h1>
        <div class="mt-7 space-y-4">
            @forelse ($applications as $application)
                <article class="min-w-0 rounded-2xl border border-[#e5e9e1] bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0">
                            <h2 class="text-lg font-semibold text-[#314638]">{{ $application->user->name }} <span class="text-sm font-normal text-[#788176]">({{ $application->account_type }})</span></h2>
                            <p class="mt-1 break-words text-sm text-[#718074]">{{ $application->user->email }} · WhatsApp {{ $application->whatsapp }}</p>
                            <p class="mt-2 text-xs text-[#718074]">Didaftarkan {{ $application->created_at?->format('d/m/Y H:i') ?? '—' }} · Status: <span class="font-semibold uppercase">{{ str_replace('_', ' ', $application->status) }}</span></p>
                        </div>
                    </div>
                    <details class="mt-4 rounded-xl bg-[#f7f8f4] p-4">
                        <summary class="cursor-pointer text-sm font-semibold text-[#365b45]">Detail Pendaftaran</summary>
                        <div class="mt-3 min-w-0 space-y-3 text-sm text-[#526055]">
                            <p class="break-words"><strong>Alasan mendaftar:</strong> {{ $application->application_reason ?: 'Belum diisi pada pendaftaran lama.' }}</p>
                            <p class="whitespace-pre-line break-words"><strong>Alamat lokasi hewan:</strong> {{ $application->animal_location_address }}</p>
                            <p><strong>Persyaratan non-profit:</strong> {{ $application->accepted_nonprofit_terms ? 'Disetujui' : 'Belum disetujui' }}
                                @if ($application->terms_accepted_at)
                                    pada {{ $application->terms_accepted_at->format('d/m/Y H:i') }}
                                @endif
                            </p>
                            <div class="flex flex-wrap gap-2">
                                @foreach (['ktp_photo_path' => 'KTP', 'selfie_ktp_path' => 'Selfie + KTP', 'facility_media_path' => 'Kondisi tempat'] as $document => $label)
                                    <a class="rounded-lg border border-[#dfe5dc] bg-white px-3 py-2 font-semibold text-[#365b45]" target="_blank" rel="noopener" href="{{ route('admin.rescuers.document', [$application, $document]) }}">{{ $label }}</a>
                                @endforeach
                            </div>
                        </div>
                    </details>
                    @if ($application->status === \App\Models\RescuerApplication::PENDING)
                        <div class="mt-5 grid gap-3 border-t border-[#edf0e9] pt-4 sm:grid-cols-2">
                            <form method="POST" action="{{ route('admin.rescuers.review', $application) }}">
                                @csrf
                                <input type="hidden" name="decision" value="approved">
                                <button class="rounded-xl bg-[#365b45] px-4 py-2.5 text-sm font-semibold text-white">Setujui Pendaftaran</button>
                            </form>
                            <form method="POST" action="{{ route('admin.rescuers.review', $application) }}" class="flex gap-2">
                                @csrf
                                <input type="hidden" name="decision" value="rejected">
                                <input name="rejection_reason" required placeholder="Alasan penolakan" class="min-w-0 flex-1 rounded-xl border-[#dfe5dc] text-sm">
                                <button class="rounded-xl border border-[#e5c4b8] px-4 py-2 text-sm font-semibold text-[#a34c3b]">Tolak</button>
                            </form>
                        </div>
                    @else
                        <p class="mt-4 break-words text-sm text-[#718074]">Ditinjau {{ $application->reviewed_at?->format('d/m/Y H:i') ?? '—' }}@if($application->rejection_reason): {{ $application->rejection_reason }}@endif</p>
                    @endif
                </article>
            @empty
                <p class="rounded-2xl bg-white p-8 text-center text-[#718074]">Belum ada pendaftaran Rescuer.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $applications->links() }}</div>
    </main>
</x-app-layout>
