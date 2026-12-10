<?php

namespace App\Http\Controllers;

use App\Models\RescuerApplication;
use App\Services\SupabaseStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RescuerVerificationController extends Controller
{
    public function create(Request $request): View
    {
        return view('rescuer.apply', ['application' => $request->user()->rescuerApplication]);
    }

    public function store(Request $request, SupabaseStorage $storage): RedirectResponse
    {
        $user = $request->user();
        $existing = $user->rescuerApplication;
        abort_if($existing?->status === RescuerApplication::APPROVED, 409, 'Akun Rescuer Anda sudah diverifikasi.');
        abort_if($existing?->status === RescuerApplication::PENDING, 409, 'Pendaftaran Anda sedang menunggu verifikasi Admin.');

        $data = $request->validate([
            'account_type' => ['required', Rule::in(['rescuer', 'shelter'])],
            'ktp_photo' => ['required', 'image', 'max:5120'],
            'selfie_ktp' => ['required', 'image', 'max:5120'],
            'animal_location_address' => ['required', 'string', 'max:2000'],
            'application_reason' => ['required', 'string', 'max:2000'],
            'facility_media' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,mp4,mov,webm', 'max:20480'],
            'whatsapp' => ['required', 'regex:/^[0-9+\-\s]{8,25}$/'],
            'accepted_nonprofit_terms' => ['accepted'],
        ]);

        $application = $existing ?? new RescuerApplication(['user_id' => $user->id]);
        $application->fill([
            'account_type' => $data['account_type'],
            'animal_location_address' => $data['animal_location_address'],
            'application_reason' => $data['application_reason'],
            'whatsapp' => $data['whatsapp'],
            'accepted_nonprofit_terms' => true,
            'terms_accepted_at' => now(),
            'status' => RescuerApplication::PENDING,
            'rejection_reason' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);

        foreach ([
            'ktp_photo' => 'ktp_photo_path',
            'selfie_ktp' => 'selfie_ktp_path',
            'facility_media' => 'facility_media_path',
        ] as $input => $column) {
            if ($request->hasFile($input)) {
                $file = $request->file($input);
                $path = config('services.supabase_storage.enabled')
                    ? $storage->upload($file, 'rescuer-verifications')
                    : $file->store('rescuer-verifications', 'local');

                if (! is_string($path)) {
                    throw new RuntimeException('Unable to store rescuer application document.');
                }

                $application->{$column} = $path;
            }
        }

        $application->save();

        return redirect()->route('rescuer.apply')->with('success', 'Pendaftaran Rescuer terkirim dan menunggu verifikasi Admin.');
    }

    public function index(): View
    {
        $applications = RescuerApplication::with('user')->latest()->paginate(15);

        return view('admin.rescuers.index', compact('applications'));
    }

    public function review(Request $request, RescuerApplication $application): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', Rule::in([RescuerApplication::APPROVED, RescuerApplication::REJECTED])],
            'rejection_reason' => ['required_if:decision,'.RescuerApplication::REJECTED, 'nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $application, $data) {
            $lockedApplication = RescuerApplication::query()->lockForUpdate()->findOrFail($application->id);
            abort_unless($lockedApplication->status === RescuerApplication::PENDING, 409, 'Pendaftaran ini sudah ditinjau.');

            $lockedApplication->update([
                'status' => $data['decision'],
                'rejection_reason' => $data['decision'] === RescuerApplication::REJECTED ? $data['rejection_reason'] : null,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            if ($data['decision'] === RescuerApplication::APPROVED) {
                $lockedApplication->user->assignRole('rescuer');
            }
        });

        return back()->with('success', 'Keputusan verifikasi Rescuer berhasil disimpan.');
    }

    public function document(RescuerApplication $application, string $document, SupabaseStorage $storage): StreamedResponse
    {
        abort_unless(in_array($document, ['ktp_photo_path', 'selfie_ktp_path', 'facility_media_path'], true), 404);
        $path = $application->{$document};

        if (! config('services.supabase_storage.enabled')) {
            /** @var FilesystemAdapter $disk */
            $disk = Storage::disk('local');
            abort_unless($path && $disk->exists($path), 404);

            return $disk->response($path, null, ['Cache-Control' => 'private, no-store']);
        }

        abort_unless($path, 404);
        $file = $storage->download($path);
        abort_if($file->notFound(), 404);
        $file->throw();

        return response()->streamDownload(
            static function () use ($file): void {
                echo $file->body();
            },
            basename($path),
            [
                'Content-Type' => $file->header('Content-Type', 'application/octet-stream'),
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ],
        );
    }
}
