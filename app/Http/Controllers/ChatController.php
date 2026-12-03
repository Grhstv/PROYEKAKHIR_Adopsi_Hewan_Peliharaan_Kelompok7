<?php

namespace App\Http\Controllers;

use App\Models\Adopsi;
use App\Models\Conversation;
use App\Models\Hewan;
use App\Models\Message;
use App\Models\RescuerApplication;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        $conversations = Conversation::query()
            ->where(fn ($query) => $query->where('adopter_id', $request->user()->id)
                ->orWhere('rescuer_id', $request->user()->id))
            ->with(['adopter', 'rescuer', 'hewan', 'messages' => fn ($query) => $query->latest()->limit(1)])
            ->withCount(['messages as unread_count' => fn ($query) => $query
                ->whereNull('read_at')
                ->where(fn ($messages) => $messages->whereNull('sender_id')->orWhere('sender_id', '!=', $request->user()->id))])
            ->orderByDesc('last_message_at')
            ->when($request->filled('q'), fn ($query) => $query->where(fn ($search) => $search
                ->whereHas('adopter', fn ($user) => $user
                    ->where('name', 'like', '%'.$request->string('q')->toString().'%')
                    ->orWhere('email', 'like', '%'.$request->string('q')->toString().'%'))
                ->orWhereHas('rescuer', fn ($user) => $user->where('name', 'like', '%'.$request->string('q')->toString().'%'))))
            ->when($request->input('filter') === 'unread', fn ($query) => $query->whereHas('messages', fn ($messages) => $messages
                ->whereNull('read_at')
                ->where(fn ($sender) => $sender->whereNull('sender_id')->orWhere('sender_id', '!=', $request->user()->id))))
            ->when($request->input('filter') === 'adoption', fn ($query) => $query->whereNotNull('hewan_id')
                ->whereHas('hewan', fn ($hewan) => $hewan->where('status', Hewan::DALAM_PROSES_SELEKSI)))
            ->get();

        return view('chat.index', [
            'conversations' => $conversations,
            'conversation' => null,
            'messages' => collect(),
            'filter' => $request->string('filter')->toString(),
            'search' => $request->string('q')->toString(),
        ]);
    }

    public function start(Request $request, Hewan $hewan): RedirectResponse
    {
        abort_unless($hewan->rescuer_id && $hewan->status !== Hewan::TERADOPSI, 404);
        abort_if($request->user()->id === $hewan->rescuer_id, 403);
        abort_unless(
            $hewan->rescuer?->rescuerApplication?->status === RescuerApplication::APPROVED
                && $hewan->moderation_status === 'approved',
            404
        );

        $conversation = Conversation::firstOrCreate([
            'adopter_id' => $request->user()->id,
            'rescuer_id' => $hewan->rescuer_id,
            'hewan_id' => $hewan->id,
            'is_admin_support' => false,
        ]);

        if ($conversation->wasRecentlyCreated) {
            $conversation->messages()->create([
                'sender_id' => null,
                'type' => Message::PET_CARD,
                'body' => 'Profil hewan yang sedang dibicarakan.',
                'metadata' => [
                    'hewan_id' => $hewan->id,
                    'name' => $hewan->nama,
                    'status' => $hewan->status,
                    'adoption_fee' => $hewan->adoption_fee,
                    'photo' => $hewan->foto_asli,
                ],
            ]);
            $conversation->messages()->create([
                'sender_id' => $hewan->rescuer_id,
                'type' => Message::TEXT,
                'body' => 'Halo! Terima kasih sudah tertarik. Ceritakan sedikit tentang rumah dan pengalamanmu merawat hewan, ya.',
            ]);
            $conversation->update(['last_message_at' => now()]);
        }

        return redirect()->route('chat.show', $conversation);
    }

    public function support(Request $request): RedirectResponse
    {
        $admin = User::role('admin')->firstOrFail();
        $conversation = Conversation::firstOrCreate([
            'adopter_id' => $request->user()->id,
            'rescuer_id' => $admin->id,
            'hewan_id' => null,
            'is_admin_support' => true,
        ]);

        if ($conversation->wasRecentlyCreated) {
            $conversation->messages()->create([
                'sender_id' => null,
                'type' => Message::SYSTEM,
                'body' => 'Selamat datang di Chat dengan Admin PetHaven. Tim kami akan segera membantu.',
            ]);
            $conversation->update(['last_message_at' => now()]);
        }

        return redirect()->route('chat.show', $conversation);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        abort_unless($conversation->isParticipant($request->user()), 403);

        $conversation->messages()
            ->where(fn ($query) => $query->whereNull('sender_id')->orWhere('sender_id', '!=', $request->user()->id))
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $conversations = Conversation::query()
            ->where(fn ($query) => $query->where('adopter_id', $request->user()->id)
                ->orWhere('rescuer_id', $request->user()->id))
            ->with(['adopter', 'rescuer', 'hewan', 'messages' => fn ($query) => $query->latest()->limit(1)])
            ->withCount(['messages as unread_count' => fn ($query) => $query
                ->whereNull('read_at')
                ->where(fn ($messages) => $messages->whereNull('sender_id')->orWhere('sender_id', '!=', $request->user()->id))])
            ->orderByDesc('last_message_at')
            ->get();
        $messages = $conversation->messages()->with('sender')->latest()->limit(100)->get()->reverse()->values();
        $inputLocked = false;
        if ($request->user()->hasRole('adopter') && $conversation->hewan?->status === Hewan::TERADOPSI) {
            $inputLocked = ! $conversation->hewan->adopsis()
                ->where('user_id', $request->user()->id)
                ->where('status', Adopsi::DISETUJUI)
                ->exists();
        }

        return view('chat.index', [
            'conversations' => $conversations,
            'conversation' => $conversation->load(['adopter', 'rescuer', 'hewan']),
            'messages' => $messages,
            'filter' => '',
            'search' => '',
            'inputLocked' => $inputLocked,
        ]);
    }

    public function store(Request $request, Conversation $conversation): RedirectResponse
    {
        abort_unless($conversation->isParticipant($request->user()), 403);

        if ($request->user()->hasRole('adopter') && $conversation->hewan?->status === Hewan::TERADOPSI) {
            $hasAdopted = $conversation->hewan->adopsis()
                ->where('user_id', $request->user()->id)
                ->where('status', Adopsi::DISETUJUI)
                ->exists();
            if (! $hasAdopted) {
                throw ValidationException::withMessages(['body' => 'Percakapan dikunci karena hewan telah diadopsi oleh pengguna lain.']);
            }
        }

        $data = $request->validate([
            'body' => ['nullable', 'required_without:attachment', 'string', 'max:3000'],
            'attachment' => ['nullable', 'required_without:body', 'file', 'mimes:jpg,jpeg,png,webp,mp4,mov,webm', 'max:20480'],
        ]);

        $type = Message::TEXT;
        $path = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $type = str_starts_with((string) $file->getMimeType(), 'video/') ? Message::VIDEO : Message::PHOTO;
            $path = $file->store('chat-attachments', 'local');
        }

        $body = $data['body'] ?? null;
        $conversation->messages()->create([
            'sender_id' => $request->user()->id,
            'type' => $type,
            'body' => $body,
            'attachment_path' => $path,
        ]);

        if ($body && preg_match('/\b(transfer|rekening|no\.?\s*rek|nomor rekening|bank|dana|ovo|gopay|linkaja)\b|\b\d{10,}\b/i', $body)) {
            $conversation->messages()->create([
                'sender_id' => null,
                'type' => Message::SECURITY,
                'body' => 'Demi keamanan, jangan transfer atau membagikan nomor rekening di luar kanal pembayaran resmi PetHaven.',
            ]);
        }

        $conversation->update(['last_message_at' => now()]);

        return redirect()->route('chat.show', $conversation);
    }

    public function attachment(Request $request, Message $message): StreamedResponse
    {
        abort_unless($message->conversation->isParticipant($request->user()), 403);
        abort_unless($message->attachment_path && Storage::disk('local')->exists($message->attachment_path), 404);

        return Storage::disk('local')->response($message->attachment_path, null, ['Cache-Control' => 'private, no-store']);
    }
}
