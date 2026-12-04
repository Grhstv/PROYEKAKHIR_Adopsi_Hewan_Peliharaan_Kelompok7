<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RescuerApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    private const ASSIGNABLE_ROLES = ['admin', 'petugas', 'adopter', 'rescuer', 'pet_ambassador'];

    public function index(Request $request)
    {
        $isRescuerList = $request->query('role') === 'rescuer';
        $users = User::with(['roles', 'rescuerApplication'])
            ->when($isRescuerList, fn ($query) => $query
                ->whereHas('roles', fn ($roles) => $roles->where('name', 'rescuer'))
                ->whereHas('rescuerApplication', fn ($applications) => $applications->where('status', RescuerApplication::APPROVED)))
            ->orderBy('name')
            ->get();

        return view('admin.pengguna.index', [
            'users' => $users,
            'roles' => Role::whereIn('name', self::ASSIGNABLE_ROLES)->orderBy('name')->pluck('name'),
            'isRescuerList' => $isRescuerList,
        ]);
    }

    /** Role hanya dapat diubah di sini (butuh izin 'kelola pengguna'). */
    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(self::ASSIGNABLE_ROLES)],
        ]);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        $user->syncRoles($data['role']);

        return back()->with('success', "Role {$user->name} diubah menjadi {$data['role']}.");
    }
}
