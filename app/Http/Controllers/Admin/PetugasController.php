<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** Admin mengelola akun petugas. Akun admin tidak dapat dibuat/diubah dari sini. */
class PetugasController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->input('cari'));

        $petugas = User::role('petugas')
            ->when($cari !== '', function ($q) use ($cari) {
                $pola = '%'.mb_strtolower($cari).'%';
                $q->where(fn ($w) => $w->whereRaw('LOWER(name) LIKE ?', [$pola])->orWhereRaw('LOWER(email) LIKE ?', [$pola]));
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.petugas.index', compact('petugas', 'cari'));
    }

    public function create()
    {
        return view('admin.petugas.form', ['petugas' => new User]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        $user->assignRole('petugas');

        ActivityLog::catat('petugas.kelola', 'Menambahkan akun petugas '.$user->name.'.', $user);

        return redirect()->route('admin.petugas.index')->with('success', 'Akun petugas dibuat.');
    }

    public function edit(User $petugas)
    {
        abort_unless($petugas->hasRole('petugas'), 404);

        return view('admin.petugas.form', compact('petugas'));
    }

    public function update(Request $request, User $petugas)
    {
        abort_unless($petugas->hasRole('petugas'), 404);

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($petugas->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $petugas->name = $data['name'];
        $petugas->email = $data['email'];
        if (! empty($data['password'])) {
            $petugas->password = Hash::make($data['password']);
        }
        $petugas->save();

        ActivityLog::catat('petugas.kelola', 'Mengubah akun petugas '.$petugas->name.'.', $petugas);

        return redirect()->route('admin.petugas.index')->with('success', 'Akun petugas diperbarui.');
    }

    public function destroy(User $petugas)
    {
        abort_unless($petugas->hasRole('petugas'), 404);

        $nama = $petugas->name;
        $petugas->delete();
        ActivityLog::catat('petugas.kelola', 'Menghapus akun petugas '.$nama.'.');

        return redirect()->route('admin.petugas.index')->with('success', 'Akun petugas dihapus.');
    }
}
