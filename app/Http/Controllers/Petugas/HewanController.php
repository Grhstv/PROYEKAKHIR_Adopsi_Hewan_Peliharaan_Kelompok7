<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Admin\HewanController as AdminHewanController;

/**
 * Pengelolaan hewan oleh petugas. Logikanya sama dengan admin; perbedaan hak akses
 * (mis. hanya admin yang boleh menghapus) ditentukan oleh route + permission.
 */
class HewanController extends AdminHewanController {}
