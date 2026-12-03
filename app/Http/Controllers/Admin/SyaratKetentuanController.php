<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\TermsAndCondition;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SyaratKetentuanController extends Controller
{
    public function edit(): View
    {
        $terms = TermsAndCondition::query()
            ->where('key', TermsAndCondition::KEY)
            ->first();

        return view('admin.syarat-ketentuan.edit', [
            'terms' => $terms ?? new TermsAndCondition([
                'key' => TermsAndCondition::KEY,
                'content' => TermsAndCondition::DEFAULT_CONTENT,
            ]),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'content' => ['required', 'string', 'max:20000'],
        ]);

        $terms = TermsAndCondition::query()->firstOrNew([
            'key' => TermsAndCondition::KEY,
        ]);
        $berubah = $terms->exists && $terms->content !== $data['content'];
        $terms->content = $data['content'];
        // Versi naik setiap isi berubah; adopsi lama tetap menyimpan versi + snapshot yang dulu disetujui.
        $terms->version = $terms->exists
            ? ((int) $terms->version) + ($berubah ? 1 : 0)
            : ($data['content'] === TermsAndCondition::DEFAULT_CONTENT ? 1 : 2);
        $terms->save();

        ActivityLog::catat('syarat.ubah', 'Memperbarui syarat dan ketentuan (versi '.$terms->version.').', $terms);

        return redirect()
            ->route('admin.syarat-ketentuan.edit')
            ->with('success', 'Syarat dan ketentuan berhasil diperbarui.');
    }
}
