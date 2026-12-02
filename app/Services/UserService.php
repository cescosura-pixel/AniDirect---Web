<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use DomainException;

/** Admin account management and its business rules. */
class UserService
{
    /** @return \Illuminate\Database\Eloquent\Collection<int, User> */
    public function all()
    {
        return User::orderBy('role')->orderBy('name')->get();
    }

    public function create(array $data): User
    {
        $user = new User([
            'name'         => $data['name'],
            'organization' => $data['organization'] ?? null,
            'email'        => $data['email'],
            'password'     => $data['password'],
        ]);
        $user->role = $data['role'];
        $user->save();

        return $user;
    }

    /**
     * @throws DomainException when the change is not allowed (message is user-facing)
     */
    public function changeRole(User $user, string $role, User $actor): User
    {
        if ($user->is($actor)) {
            throw new DomainException('You cannot change your own role.');
        }

        if ($user->role !== $role && $this->hasOrders($user)) {
            throw new DomainException("{$user->email} has order history, so its role can't be changed.");
        }

        $user->role = $role;
        $user->save();

        return $user;
    }

    /**
     * @throws DomainException when the account cannot be deleted (message is user-facing)
     */
    public function delete(User $user, User $actor): void
    {
        if ($user->is($actor)) {
            throw new DomainException('You cannot delete your own account.');
        }

        if ($this->hasOrders($user)) {
            throw new DomainException("{$user->email} has order history and can't be deleted (transaction records must be kept).");
        }

        $user->delete();
    }

    public function hasOrders(User $user): bool
    {
        return Order::where('buyer_id', $user->id)->orWhere('coop_id', $user->id)->exists();
    }
}
