<?php

use App\Http\Controllers\Admin\AdopsiController as AdminAdopsiController;
use App\Http\Controllers\Admin\AdopterController as AdminAdopterController;
use App\Http\Controllers\Admin\AdoptionFeeDisputeController as AdminAdoptionFeeDisputeController;
use App\Http\Controllers\Admin\AktivitasController as AdminAktivitasController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EvaluasiController as AdminEvaluasiController;
use App\Http\Controllers\Admin\HewanController as AdminHewanController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\PengajuanPenjualController as AdminPengajuanPenjualController;
use App\Http\Controllers\Admin\PenitipanController as AdminPenitipanController;
use App\Http\Controllers\Admin\PetugasController as AdminPetugasController;
use App\Http\Controllers\Admin\SyaratKetentuanController as AdminSyaratKetentuanController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AdopsiController;
use App\Http\Controllers\Adopter\EvaluasiController as AdopterEvaluasiController;
use App\Http\Controllers\Adopter\PengajuanAdopsiController as PemilikPengajuanController;
use App\Http\Controllers\Adopter\PengajuanPenjualController;
use App\Http\Controllers\Adopter\PenitipanController as AdopterPenitipanController;
use App\Http\Controllers\Adopter\PenjualHewanController;
use App\Http\Controllers\Adopter\ProfileController as AdopterProfileController;
use App\Http\Controllers\AmbassadorController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\HewanLikeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Penjual\DashboardController as PenjualDashboardController;
use App\Http\Controllers\Petugas\AdopsiController as PetugasAdopsiController;
use App\Http\Controllers\Petugas\AdopterController as PetugasAdopterController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\EvaluasiController as PetugasEvaluasiController;
use App\Http\Controllers\Petugas\HewanController as PetugasHewanController;
use App\Http\Controllers\Petugas\LaporanController as PetugasLaporanController;
use App\Http\Controllers\Petugas\PenitipanController as PetugasPenitipanController;
use App\Http\Controllers\Petugas\RiwayatController as PetugasRiwayatController;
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
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->middleware('role:admin')->name('admin.dashboard');
    Route::get('/petugas/dashboard', [PetugasDashboardController::class, 'index'])
        ->middleware('role:petugas')->name('petugas.dashboard');

    Route::middleware('can:mengajukan adopsi')->prefix('adopter')->name('adopter.')->group(function () {
        Route::get('/profil', [AdopterProfileController::class, 'show'])->name('profile.show');
        Route::get('/profil/edit', [AdopterProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [AdopterProfileController::class, 'update'])->name('profile.update');
    });
    Route::get('/adopter/profil/{profile}/foto', [AdopterProfileController::class, 'foto'])
        ->name('adopter.profile.foto');

    Route::middleware('can:mengajukan adopsi')->prefix('penjual')->name('penjual.')->group(function () {
        Route::get('/permohonan', [PengajuanPenjualController::class, 'index'])->name('permohonan.index');
        Route::post('/permohonan', [PengajuanPenjualController::class, 'store'])->name('permohonan.store');
    });

    Route::middleware(['role:penjual', 'can:menjual hewan'])->prefix('penjual')->name('penjual.')->group(function () {
        Route::get('/dashboard', [PenjualDashboardController::class, 'index'])->name('dashboard');
        Route::resource('hewan', PenjualHewanController::class)
            ->except('show')->parameters(['hewan' => 'hewan']);
    });

    Route::middleware(['role:penjual', 'can:menjual hewan'])->prefix('penjual/pengajuan')->name('pemilik.pengajuan.')->group(function () {
        Route::get('/', [PemilikPengajuanController::class, 'index'])->name('index');
        Route::get('/{adopsi}', [PemilikPengajuanController::class, 'show'])->name('show');
        Route::post('/{adopsi}/setujui', [PemilikPengajuanController::class, 'setujui'])->name('setujui');
        Route::post('/{adopsi}/tolak', [PemilikPengajuanController::class, 'tolak'])->name('tolak');
    });

    Route::middleware('can:melihat riwayat adopsi sendiri')->group(function () {
        Route::get('/evaluasi-saya', [AdopterEvaluasiController::class, 'index'])->name('evaluasi.saya.index');
        Route::patch('/evaluasi-saya/{evaluasi}', [AdopterEvaluasiController::class, 'update'])->name('evaluasi.saya.update');
    });

    Route::middleware('can:mengajukan adopsi')->group(function () {
        Route::get('/titip-hewan', [AdopterPenitipanController::class, 'index'])->name('penitipan.index');
        Route::get('/titip-hewan/buat', [AdopterPenitipanController::class, 'create'])->name('penitipan.create');
        Route::post('/titip-hewan', [AdopterPenitipanController::class, 'store'])->name('penitipan.store');
        Route::delete('/titip-hewan/{penitipan}', [AdopterPenitipanController::class, 'destroy'])->name('penitipan.destroy');
    });
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/dukungan', [ChatController::class, 'support'])->name('chat.support');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}/pesan', [ChatController::class, 'store'])->middleware('throttle:30,1')->name('chat.store');
    Route::get('/chat/lampiran/{message}', [ChatController::class, 'attachment'])->name('chat.attachment');
    Route::post('/hewan/{hewan}/chat', [ChatController::class, 'start'])->name('chat.start');

    Route::middleware('can:mengajukan adopsi')->group(function () {
        Route::get('/favorit', [FavoriteController::class, 'index'])->name('favorites.index');
        Route::post('/hewan/{hewan}/favorit', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
        Route::post('/hewan/{hewan}/suka', [HewanLikeController::class, 'store'])->name('hewan.suka.store');
        Route::delete('/hewan/{hewan}/suka', [HewanLikeController::class, 'destroy'])->name('hewan.suka.destroy');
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
        Route::middleware('can:kelola pengajuan penjual')->group(function () {
            Route::get('pengajuan-penjual', [AdminPengajuanPenjualController::class, 'index'])->name('pengajuan-penjual.index');
            Route::get('pengajuan-penjual/{pengajuanPenjual}', [AdminPengajuanPenjualController::class, 'show'])->name('pengajuan-penjual.show');
            Route::post('pengajuan-penjual/{pengajuanPenjual}/setujui', [AdminPengajuanPenjualController::class, 'setujui'])->name('pengajuan-penjual.setujui');
            Route::post('pengajuan-penjual/{pengajuanPenjual}/tolak', [AdminPengajuanPenjualController::class, 'tolak'])->name('pengajuan-penjual.tolak');
        });

        Route::middleware('can:kelola hewan')->group(function () {
            Route::resource('hewan', AdminHewanController::class)->except('show')->parameters(['hewan' => 'hewan']);
            Route::post('hewan/{hewan}/moderasi', [AdminHewanController::class, 'moderate'])->name('hewan.moderate');
            Route::post('hewan/{hewan}/galeri', [AdminHewanController::class, 'storeGallery'])->name('hewan.gallery.store');
            Route::delete('hewan/{hewan}/galeri/{foto}', [AdminHewanController::class, 'destroyGallery'])->name('hewan.gallery.destroy');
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

        Route::middleware('can:lihat detail adopter')->group(function () {
            Route::get('adopter', [AdminAdopterController::class, 'index'])->name('adopter.index');
            Route::get('adopter/{user}', [AdminAdopterController::class, 'show'])->name('adopter.show');
        });

        Route::middleware('can:kelola petugas')->group(function () {
            Route::resource('petugas', AdminPetugasController::class)->parameters(['petugas' => 'petugas']);
        });

        Route::middleware('can:kelola penitipan')->group(function () {
            Route::get('penitipan', [AdminPenitipanController::class, 'index'])->name('penitipan.index');
            Route::post('penitipan/{penitipan}/setujui', [AdminPenitipanController::class, 'setujui'])->name('penitipan.setujui');
            Route::post('penitipan/{penitipan}/tolak', [AdminPenitipanController::class, 'tolak'])->name('penitipan.tolak');
        });

        Route::middleware('can:kelola evaluasi')->group(function () {
            Route::get('evaluasi', [AdminEvaluasiController::class, 'index'])->name('evaluasi.index');
            Route::patch('evaluasi/{evaluasi}', [AdminEvaluasiController::class, 'update'])->name('evaluasi.update');
        });

        Route::middleware('can:lihat laporan')->group(function () {
            Route::get('laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
            Route::get('laporan/pdf/{jenis}', [AdminLaporanController::class, 'pdf'])->name('laporan.pdf');
            Route::get('pengajuan/{adopsi}/bukti/{tipe}', [AdminLaporanController::class, 'bukti'])->name('pengajuan.bukti');
        });

        Route::middleware('can:lihat aktivitas')->group(function () {
            Route::get('aktivitas', [AdminAktivitasController::class, 'index'])->name('aktivitas.index');
        });
    });

    Route::prefix('petugas')->name('petugas.')->middleware('role:petugas')->group(function () {
        Route::resource('hewan', PetugasHewanController::class)
            ->except(['destroy', 'show'])->parameters(['hewan' => 'hewan']);
        Route::delete('hewan/{hewan}', [PetugasHewanController::class, 'destroy'])->middleware('can:hapus hewan')->name('hewan.destroy');
        Route::post('hewan/{hewan}/galeri', [PetugasHewanController::class, 'storeGallery'])->middleware('can:kelola hewan')->name('hewan.gallery.store');
        Route::delete('hewan/{hewan}/galeri/{foto}', [PetugasHewanController::class, 'destroyGallery'])->middleware('can:kelola hewan')->name('hewan.gallery.destroy');

        Route::get('pengajuan', [PetugasAdopsiController::class, 'index'])->name('pengajuan.index');
        Route::post('pengajuan/{adopsi}/setujui', [PetugasAdopsiController::class, 'setujui'])->name('pengajuan.setujui');
        Route::post('pengajuan/{adopsi}/tolak', [PetugasAdopsiController::class, 'tolak'])->name('pengajuan.tolak');

        Route::get('adopter', [PetugasAdopterController::class, 'index'])->middleware('can:lihat detail adopter')->name('adopter.index');
        Route::get('adopter/{user}', [PetugasAdopterController::class, 'show'])->middleware('can:lihat detail adopter')->name('adopter.show');

        Route::get('penitipan', [PetugasPenitipanController::class, 'index'])->middleware('can:kelola penitipan')->name('penitipan.index');
        Route::post('penitipan/{penitipan}/setujui', [PetugasPenitipanController::class, 'setujui'])->middleware('can:kelola penitipan')->name('penitipan.setujui');
        Route::post('penitipan/{penitipan}/tolak', [PetugasPenitipanController::class, 'tolak'])->middleware('can:kelola penitipan')->name('penitipan.tolak');

        Route::get('evaluasi', [PetugasEvaluasiController::class, 'index'])->middleware('can:kelola evaluasi')->name('evaluasi.index');
        Route::patch('evaluasi/{evaluasi}', [PetugasEvaluasiController::class, 'update'])->middleware('can:kelola evaluasi')->name('evaluasi.update');
        Route::get('riwayat', [PetugasRiwayatController::class, 'index'])->name('riwayat.index');

        Route::middleware('can:lihat laporan')->group(function () {
            Route::get('laporan', [PetugasLaporanController::class, 'index'])->name('laporan.index');
            Route::get('laporan/pdf/{jenis}', [PetugasLaporanController::class, 'pdf'])->name('laporan.pdf');
        });
    });
});

require __DIR__.'/auth.php';
