<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserService;
use App\Support\Receipt;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Admin-only account management. Every route that points here is behind
 * auth + role:admin (see routes/web.php), so these actions are enforced on the server.
 */
class UserManagementController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function index()
    {
        return view('admin.users', [
            'users' => $this->userService->all(),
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

        $user = $this->userService->create($d);

        return redirect()->route('admin.users')->with('receipt', Receipt::ok(
            'Account created', "{$user->email} can now sign in.", [
                ['Name', $user->name], ['Email', $user->email], ['Role', User::ROLES[$user->role]],
            ]));
    }

    public function updateRole(Request $r, User $user)
    {
        $d = $r->validate(['role' => ['required', Rule::in(array_keys(User::ROLES))]]);

        try {
            $this->userService->changeRole($user, $d['role'], $r->user());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.users')->with('receipt', Receipt::ok(
            'Role updated', "{$user->email} was updated.", [
                ['Email', $user->email], ['New role', User::ROLES[$user->role]],
            ]));
    }

    public function destroy(Request $r, User $user)
    {
        $email = $user->email;

        try {
            $this->userService->delete($user, $r->user());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.users')->with('receipt', Receipt::ok(
            'Account deleted', "{$email} was removed.", [['Email', $email]]));
    }
}
