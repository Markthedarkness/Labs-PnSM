<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserRoleController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->orderBy('name')->paginate(10);
        $roles = Role::orderBy('name')->pluck('name');

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $roles = $request->input('roles', []);

        // Захист: не можна зняти роль admin із себе
        if ($user->id === auth()->id()
            && $user->hasRole('admin')
            && !in_array('admin', $roles, true)
        ) {
            return back()->withErrors(['roles' => 'Не можна зняти роль «admin» із себе.']);
        }

        $user->syncRoles($roles);

        return redirect()->route('admin.users.index')
            ->with('success', 'Ролі користувача оновлено.');
    }
}
