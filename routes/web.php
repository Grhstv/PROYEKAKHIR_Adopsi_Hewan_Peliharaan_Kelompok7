<?php

use App\Http\Controllers\Admin\AdopsiController as AdminAdopsiController;
use App\Http\Controllers\Admin\AdoptionFeeDisputeController as AdminAdoptionFeeDisputeController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\HewanController as AdminHewanController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\SyaratKetentuanController as AdminSyaratKetentuanController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AdopsiController;
use App\Http\Controllers\AmbassadorController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RescuerAdoptionController;
use App\Http\Controllers\RescuerPetController;
use App\Http\Controllers\RescuerVerificationController;
use App\Http\Controllers\SyaratKetentuanController;
use Illuminate\Support\Facades\Route;

/* ---------- Publik ---------- */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/hewan', [HewanController::class, 'index'])->name('hewan.index');
Route::get('/hewan/{hewan}', [HewanController::class, 'show'])->name('hewan.show');
Route::get('/syarat-ketentuan', [SyaratKetentuanController::class, 'show'])->name('syarat-ketentuan.show');
Route::view('/katalog-live', 'klien.katalog')->name('katalog.live'); // klien Fetch API

/* ---------- Wajib login ---------- */
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/dukungan', [ChatController::class, 'support'])->name('chat.support');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}/pesan', [ChatController::class, 'store'])->middleware('throttle:30,1')->name('chat.store');
    Route::get('/chat/lampiran/{message}', [ChatController::class, 'attachment'])->name('chat.attachment');
    Route::post('/hewan/{hewan}/chat', [ChatController::class, 'start'])->name('chat.start');

    Route::middleware('can:mengajukan adopsi')->group(function () {
        Route::get('/favorit', [FavoriteController::class, 'index'])->name('favorites.index');
        Route::post('/hewan/{hewan}/favorit', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    });

    Route::middleware('can:mengajukan adopsi')->group(function () {
        Route::get('/daftar-jadi-rescuer', [RescuerVerificationController::class, 'create'])->name('rescuer.apply');
        Route::post('/daftar-jadi-rescuer', [RescuerVerificationController::class, 'store'])->name('rescuer.store');
    });

    Route::middleware('rescuer.approved')->prefix('rescuer')->name('rescuer.')->group(function () {
        Route::get('/hewan', [RescuerPetController::class, 'index'])->name('pets.index');
        Route::post('/hewan', [RescuerPetController::class, 'store'])->name('pets.store');
        Route::get('/hewan/{hewan}/edit', [RescuerPetController::class, 'edit'])->name('pets.edit');
        Route::patch('/hewan/{hewan}', [RescuerPetController::class, 'update'])->name('pets.update');
        Route::get('/pengajuan', [RescuerAdoptionController::class, 'index'])->name('adoptions.index');
        Route::post('/pengajuan/{adopsi}/setujui', [RescuerAdoptionController::class, 'approve'])->name('adoptions.approve');
        Route::post('/pengajuan/{adopsi}/tolak', [RescuerAdoptionController::class, 'reject'])->name('adoptions.reject');
    });

    Route::middleware('can:mendaftar program ambassador')->group(function () {
        Route::get('/pet-ambassador', [AmbassadorController::class, 'create'])->name('ambassador.apply');
        Route::post('/pet-ambassador', [AmbassadorController::class, 'store'])->name('ambassador.store');
        Route::get('/pet-ambassador/profil', [AmbassadorController::class, 'show'])->name('ambassador.show');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Adopter
    Route::middleware('can:mengajukan adopsi')->group(function () {
        Route::get('/hewan/{hewan}/adopsi', [AdopsiController::class, 'create'])->name('adopsi.create');
        Route::post('/hewan/{hewan}/adopsi', [AdopsiController::class, 'store'])
            ->middleware('throttle:10,1')->name('adopsi.store');
    });
    Route::middleware('can:melihat riwayat adopsi sendiri')->group(function () {
        Route::get('/adopsi-saya', [AdopsiController::class, 'index'])->name('adopsi.index');
        Route::delete('/adopsi-saya/{adopsi}', [AdopsiController::class, 'destroy'])->name('adopsi.destroy');
        Route::post('/adopsi-saya/{adopsi}/konfirmasi-terima', [AdopsiController::class, 'confirmReceipt'])->name('adopsi.confirm-receipt');
        Route::post('/adopsi-saya/{adopsi}/sengketa-biaya', [AdopsiController::class, 'openFeeDispute'])
            ->middleware('throttle:5,1')->name('adopsi.dispute');
        Route::get('/laporan-saya', [ReportController::class, 'customer'])->name('laporan.customer');
    });

    // Admin
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::middleware('can:kelola hewan')->group(function () {
            Route::resource('hewan', AdminHewanController::class)->except('show')->parameters(['hewan' => 'hewan']);
            Route::post('hewan/{hewan}/moderasi', [AdminHewanController::class, 'moderate'])->name('hewan.moderate');
        });

        Route::middleware('can:kelola kategori')->group(function () {
            Route::resource('kategori', AdminKategoriController::class)
                ->except(['create', 'show'])->parameters(['kategori' => 'kategori']);
        });

        Route::middleware('can:kelola syarat dan ketentuan')->group(function () {
            Route::get('syarat-ketentuan', [AdminSyaratKetentuanController::class, 'edit'])
                ->name('syarat-ketentuan.edit');
            Route::put('syarat-ketentuan', [AdminSyaratKetentuanController::class, 'update'])
                ->name('syarat-ketentuan.update');
        });

        Route::middleware('can:kelola pengajuan adopsi')->group(function () {
            Route::get('adopsi', [AdminAdopsiController::class, 'index'])->name('adopsi.index');
            Route::post('adopsi/{adopsi}/setujui', [AdminAdopsiController::class, 'setujui'])->name('adopsi.setujui');
            Route::post('adopsi/{adopsi}/tolak', [AdminAdopsiController::class, 'tolak'])->name('adopsi.tolak');
            Route::post('adopsi/{adopsi}/pembayaran-terverifikasi', [AdminAdopsiController::class, 'markFeePaid'])->name('adopsi.mark-fee-paid');
            Route::get('sengketa-biaya', [AdminAdoptionFeeDisputeController::class, 'index'])->name('adoption-disputes.index');
            Route::post('sengketa-biaya/{dispute}/review', [AdminAdoptionFeeDisputeController::class, 'review'])->name('adoption-disputes.review');
            Route::get('laporan', [ReportController::class, 'admin'])->name('laporan.index');
        });

        Route::middleware('can:kelola pengumuman')->group(function () {
            Route::get('pengumuman', [AdminAnnouncementController::class, 'index'])->name('announcements.index');
            Route::post('pengumuman', [AdminAnnouncementController::class, 'store'])->name('announcements.store');
            Route::patch('pengumuman/{announcement}/publikasi', [AdminAnnouncementController::class, 'togglePublication'])->name('announcements.toggle');
        });

        Route::middleware('can:kelola pengguna')->group(function () {
            Route::get('pengguna', [AdminUserController::class, 'index'])->name('pengguna.index');
            Route::patch('pengguna/{user}/role', [AdminUserController::class, 'updateRole'])->name('pengguna.role');
        });

        Route::middleware('can:verifikasi rescuer')->group(function () {
            Route::get('rescuers', [RescuerVerificationController::class, 'index'])->name('rescuers.index');
            Route::post('rescuers/{application}/review', [RescuerVerificationController::class, 'review'])->name('rescuers.review');
            Route::get('rescuers/{application}/documents/{document}', [RescuerVerificationController::class, 'document'])->name('rescuers.document');
        });
    });
});

require __DIR__.'/auth.php';
