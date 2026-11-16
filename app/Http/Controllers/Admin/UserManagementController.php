<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Admin-only account management. Every route that points here is behind
 * auth + role:admin (see routes/web.php), so these actions are enforced on the server.
 */
class UserManagementController extends Controller
{
    public function index()
    {
        return view('admin.users', [
            'users' => User::orderBy('role')->orderBy('name')->get(),
            'roles' => User::ROLES,
        ]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'name'         => 'required|string|max:80',
            'organization' => 'nullable|string|max:120',
            'email'        => 'required|email|max:255|unique:users,email',
            'password'     => 'required|min:8',
            'role'         => ['required', Rule::in(array_keys(User::ROLES))],
        ]);

        $user = new User([
            'name'         => $d['name'],
            'organization' => $d['organization'] ?? null,
            'email'        => $d['email'],
            'password'     => $d['password'],
        ]);
        $user->role = $d['role'];
        $user->save();

        return redirect()->route('admin.users')->with('success', "Account {$user->email} created as {$user->role}.");
    }

    public function updateRole(Request $r, User $user)
    {
        $d = $r->validate(['role' => ['required', Rule::in(array_keys(User::ROLES))]]);

        if ($user->is($r->user())) {
            return back()->with('error', 'You cannot change your own role.');
        }

        $user->role = $d['role'];
        $user->save();

        return redirect()->route('admin.users')->with('success', "{$user->email} is now {$user->role}.");
    }

    public function destroy(Request $r, User $user)
    {
        if ($user->is($r->user())) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'Account deleted.');
    }
}
