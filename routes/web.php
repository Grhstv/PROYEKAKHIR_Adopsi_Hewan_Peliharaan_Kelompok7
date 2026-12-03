<?php

use App\Http\Controllers\Admin\AdopsiController as AdminAdopsiController;
use App\Http\Controllers\Admin\AdopterController as AdminAdopterController;
use App\Http\Controllers\Admin\AktivitasController as AdminAktivitasController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EvaluasiController as AdminEvaluasiController;
use App\Http\Controllers\Admin\HewanController as AdminHewanController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\PengajuanPenjualController as AdminPengajuanPenjualController;
use App\Http\Controllers\Admin\PengaturanController as AdminPengaturanController;
use App\Http\Controllers\Admin\PenitipanController as AdminPenitipanController;
use App\Http\Controllers\Admin\SyaratKetentuanController as AdminSyaratKetentuanController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AdopsiController;
use App\Http\Controllers\Adopter\EvaluasiController as AdopterEvaluasiController;
use App\Http\Controllers\Adopter\PengajuanAdopsiController as PemilikPengajuanAdopsiController;
use App\Http\Controllers\Adopter\PengajuanPenjualController as AdopterPengajuanPenjualController;
use App\Http\Controllers\Adopter\PenjualHewanController;
use App\Http\Controllers\Adopter\ProfileController as AdopterProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\HewanLikeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\ProfileController;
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
    Route::post('/hewan/{hewan}/suka', [HewanLikeController::class, 'store'])->name('hewan.suka.store');
    Route::delete('/hewan/{hewan}/suka', [HewanLikeController::class, 'destroy'])->name('hewan.suka.destroy');

    // Mengarahkan ke dashboard sesuai role (admin / penjual / customer)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');

    /* ----- Adopter ----- */
    Route::middleware('can:kelola profil sendiri')->group(function () {
        Route::get('/adopter/profil', [AdopterProfileController::class, 'show'])->name('adopter.profile.show');
        Route::get('/adopter/profil/edit', [AdopterProfileController::class, 'edit'])->name('adopter.profile.edit');
        Route::put('/adopter/profil', [AdopterProfileController::class, 'update'])->name('adopter.profile.update');
    });

    Route::middleware('can:melihat pengajuan masuk')->group(function () {
        Route::prefix('pemilik/pengajuan')->name('pemilik.pengajuan.')->group(function () {
            Route::get('/', [PemilikPengajuanAdopsiController::class, 'index'])->name('index');
            Route::get('/{adopsi}', [PemilikPengajuanAdopsiController::class, 'show'])->name('show');
            Route::post('/{adopsi}/terima', [PemilikPengajuanAdopsiController::class, 'setujui'])->name('setujui');
            Route::post('/{adopsi}/tolak', [PemilikPengajuanAdopsiController::class, 'tolak'])->name('tolak');
        });
    });

    Route::middleware('can:mengajukan jadi penjual')->prefix('penjual/permohonan')->name('penjual.permohonan.')->group(function () {
        Route::get('/', [AdopterPengajuanPenjualController::class, 'index'])->name('index');
        Route::post('/', [AdopterPengajuanPenjualController::class, 'store'])
            ->middleware('throttle:5,1')->name('store');
    });

    Route::middleware('can:menjual hewan')->prefix('penjual/hewan')->name('penjual.hewan.')->group(function () {
        Route::get('/', [PenjualHewanController::class, 'index'])->name('index');
        Route::get('/buat', [PenjualHewanController::class, 'create'])->name('create');
        Route::post('/', [PenjualHewanController::class, 'store'])->name('store');
        Route::get('/{hewan}/edit', [PenjualHewanController::class, 'edit'])->name('edit');
        Route::put('/{hewan}', [PenjualHewanController::class, 'update'])->name('update');
        Route::delete('/{hewan}', [PenjualHewanController::class, 'destroy'])->name('destroy');
    });

    // Foto lingkungan: hanya pemilik atau admin berizin (diperiksa di controller)
    Route::get('/adopter/profil/{profile}/foto', [AdopterProfileController::class, 'foto'])->name('adopter.profile.foto');

    Route::middleware('can:mengajukan adopsi')->group(function () {
        Route::get('/hewan/{hewan}/adopsi', [AdopsiController::class, 'create'])->name('adopsi.create');
        Route::post('/hewan/{hewan}/adopsi', [AdopsiController::class, 'store'])
            ->middleware('throttle:10,1')->name('adopsi.store');
    });

    Route::middleware('can:melihat riwayat adopsi sendiri')->group(function () {
        Route::get('/adopsi-saya', [AdopsiController::class, 'index'])->name('adopsi.index');
        Route::delete('/adopsi-saya/{adopsi}', [AdopsiController::class, 'destroy'])->name('adopsi.destroy');

        Route::get('/evaluasi-saya', [AdopterEvaluasiController::class, 'index'])->name('evaluasi.saya.index');
        Route::patch('/evaluasi-saya/{evaluasi}', [AdopterEvaluasiController::class, 'update'])->name('evaluasi.saya.update');
    });

    /* ----- Admin: pengelola utama aplikasi (role admin + permission) ----- */
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])
            ->middleware('can:lihat dashboard admin')->name('dashboard');

        Route::middleware('can:kelola pengajuan penjual')->prefix('pengajuan-penjual')->name('pengajuan-penjual.')->group(function () {
            Route::get('/', [AdminPengajuanPenjualController::class, 'index'])->name('index');
            Route::get('/{pengajuanPenjual}', [AdminPengajuanPenjualController::class, 'show'])->name('show');
            Route::post('/{pengajuanPenjual}/setujui', [AdminPengajuanPenjualController::class, 'setujui'])->name('setujui');
            Route::post('/{pengajuanPenjual}/tolak', [AdminPengajuanPenjualController::class, 'tolak'])->name('tolak');
        });

        Route::middleware('can:kelola hewan')->group(function () {
            Route::resource('hewan', AdminHewanController::class)->except(['show', 'destroy'])->parameters(['hewan' => 'hewan']);
            Route::post('hewan/{hewan}/galeri', [AdminHewanController::class, 'galeriStore'])->name('hewan.galeri.store');
            Route::delete('hewan/{hewan}/galeri/{foto}', [AdminHewanController::class, 'galeriDestroy'])->name('hewan.galeri.destroy');
        });
        Route::delete('hewan/{hewan}', [AdminHewanController::class, 'destroy'])
            ->middleware('can:hapus hewan')->name('hewan.destroy');

        Route::middleware('can:kelola kategori')->group(function () {
            Route::resource('kategori', AdminKategoriController::class)
                ->except(['create', 'show'])->parameters(['kategori' => 'kategori']);
        });

        Route::middleware('can:kelola adopter')->group(function () {
            Route::get('adopter', [AdminAdopterController::class, 'index'])->name('adopter.index');
            Route::get('adopter/{user}', [AdminAdopterController::class, 'show'])->name('adopter.show');
        });

        Route::middleware('can:kelola pengajuan adopsi')->group(function () {
            Route::get('pengajuan', [AdminAdopsiController::class, 'index'])->name('pengajuan.index');
            Route::post('pengajuan/{adopsi}/setujui', [AdminAdopsiController::class, 'setujui'])->name('pengajuan.setujui');
            Route::post('pengajuan/{adopsi}/tolak', [AdminAdopsiController::class, 'tolak'])->name('pengajuan.tolak');
            Route::post('pengajuan/{adopsi}/catatan', [AdminAdopsiController::class, 'catatan'])->name('pengajuan.catatan');
            Route::get('pengajuan/{adopsi}/bukti/{tipe}', [AdminLaporanController::class, 'bukti'])
                ->whereIn('tipe', ['pengajuan', 'persetujuan'])->name('pengajuan.bukti');
        });

        Route::middleware('can:verifikasi penitipan')->group(function () {
            Route::get('penitipan', [AdminPenitipanController::class, 'index'])->name('penitipan.index');
            Route::post('penitipan/{penitipan}/setujui', [AdminPenitipanController::class, 'setujui'])->name('penitipan.setujui');
            Route::post('penitipan/{penitipan}/tolak', [AdminPenitipanController::class, 'tolak'])->name('penitipan.tolak');
        });

        Route::middleware('can:kelola syarat dan ketentuan')->group(function () {
            Route::get('syarat-ketentuan', [AdminSyaratKetentuanController::class, 'edit'])->name('syarat-ketentuan.edit');
            Route::put('syarat-ketentuan', [AdminSyaratKetentuanController::class, 'update'])->name('syarat-ketentuan.update');
        });

        Route::middleware('can:lihat laporan keseluruhan')->group(function () {
            Route::get('laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
            Route::get('laporan/pdf/{jenis}', [AdminLaporanController::class, 'pdf'])->name('laporan.pdf');
        });

        Route::get('aktivitas', [AdminAktivitasController::class, 'index'])
            ->middleware('can:lihat riwayat aktivitas')->name('aktivitas.index');

        Route::middleware('can:kelola evaluasi pascaadopsi')->group(function () {
            Route::get('evaluasi', [AdminEvaluasiController::class, 'index'])->name('evaluasi.index');
            Route::patch('evaluasi/{evaluasi}', [AdminEvaluasiController::class, 'update'])->name('evaluasi.update');
        });

        Route::middleware('can:kelola pengguna')->group(function () {
            Route::get('pengguna', [AdminUserController::class, 'index'])->name('pengguna.index');
            Route::patch('pengguna/{user}/role', [AdminUserController::class, 'updateRole'])->name('pengguna.role');
            Route::patch('pengguna/{user}/password', [AdminUserController::class, 'updatePassword'])->name('pengguna.password');
            Route::delete('pengguna/{user}', [AdminUserController::class, 'destroy'])->name('pengguna.destroy');
        });

        Route::get('pengaturan', [AdminPengaturanController::class, 'index'])
            ->middleware('can:kelola pengaturan sistem')->name('pengaturan.index');
    });

});

require __DIR__.'/auth.php';
