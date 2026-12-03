<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim($request->string('cari')->toString());

        return view('admin.pengguna.index', [
            'users' => User::query()
                ->select(['id', 'name', 'email', 'created_at'])
                ->with('roles')
                ->when($cari !== '', function (Builder $query) use ($cari): void {
                    $pola = '%'.mb_strtolower($cari).'%';
                    $query->where(function (Builder $userQuery) use ($pola): void {
                        $userQuery->whereRaw('LOWER(name) LIKE ?', [$pola])
                            ->orWhereRaw('LOWER(email) LIKE ?', [$pola]);
                    });
                })
                ->orderBy('name')
                ->paginate(20)
                ->withQueryString(),
            'roles' => Role::whereIn('name', ['admin', 'adopter', 'penjual'])
                ->where('guard_name', 'web')
                ->orderBy('name')
                ->pluck('name'),
            'cari' => $cari,
        ]);
    }

    /** Role hanya dapat diubah di sini (butuh izin 'kelola pengguna'). */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(['admin', 'adopter', 'penjual'])],
        ]);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        $lama = $user->roles->pluck('name')->implode(', ') ?: '-';
        $user->syncRoles($data['role']);
        ActivityLog::catat('role.ubah', "Mengubah role {$user->name} dari {$lama} menjadi {$data['role']}.", $user);

        return back()->with('success', "Role {$user->name} diubah menjadi {$data['role']}.");
    }

    public function updatePassword(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        DB::transaction(function () use ($data, $user): void {
            $user->password = Hash::make($data['password']);
            $user->setRememberToken(Str::random(60));
            $user->save();

            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
        });

        ActivityLog::catat('pengguna.sandi', "Mengatur ulang kata sandi akun {$user->name}.", $user);

        return back()->with('success', "Kata sandi akun {$user->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $nama = $user->name;
        DB::transaction(function () use ($user): void {
            $user->tokens()->delete();
            $user->notifications()->delete();
            DB::table('sessions')->where('user_id', $user->id)->delete();
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            $user->delete();
        });

        ActivityLog::catat('pengguna.hapus', "Menghapus akun {$nama}.", $user);

        return back()->with('success', "Akun {$nama} berhasil dihapus. Jika memiliki iklan hewan, iklan tetap tersimpan tanpa terhubung ke akun tersebut.");
    }
}
