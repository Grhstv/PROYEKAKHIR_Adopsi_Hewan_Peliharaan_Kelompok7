<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AktivitasController extends Controller
{
    public function index(Request $request)
    {
        $logs = ActivityLog::with('user')
            ->when($request->filled('aksi') && array_key_exists($request->input('aksi'), ActivityLog::AKSI),
                fn ($q) => $q->where('aksi', $request->input('aksi')))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('dari')))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('sampai')))
            ->cari($request->input('cari'))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.aktivitas.index', ['logs' => $logs, 'daftarAksi' => ActivityLog::AKSI]);
    }
}
