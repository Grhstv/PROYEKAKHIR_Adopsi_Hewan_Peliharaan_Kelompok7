<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Admin\AdopterController as AdminAdopterController;

/** Petugas hanya melihat informasi adopter yang diperlukan (tanggal lahir disembunyikan). */
class AdopterController extends AdminAdopterController {}
