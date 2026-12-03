<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;

/** Laporan operasional untuk petugas: tanpa data adopter lengkap dan tanpa riwayat aktivitas admin. */
class LaporanController extends AdminLaporanController
{
    protected function jenisDiizinkan(): array
    {
        return ['status', 'hewan', 'operasional'];
    }
}
