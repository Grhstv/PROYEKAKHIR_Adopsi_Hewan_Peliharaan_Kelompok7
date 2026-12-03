<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TermsAndCondition;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SyaratKetentuanController extends Controller
{
    public function edit(): RedirectResponse
    {
        return redirect()->route('profile.edit');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'content' => ['required', 'string', 'max:20000'],
        ]);

        $terms = TermsAndCondition::query()->firstOrNew([
            'key' => TermsAndCondition::KEY,
        ]);
        if (! $terms->exists) {
            $terms->version = 1;
        } elseif ($terms->content !== $data['content']) {
            $terms->version++;
        }
        $terms->content = $data['content'];
        $terms->save();

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Syarat dan ketentuan berhasil diperbarui.');
    }
}
