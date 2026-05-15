<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function getAllUsers(): Collection
    {
        return User::all();
    }

    public function getUserById(int $id): ?User
    {
        return User::find($id);
    }

    public function updateRole(int $id, string $role): ?User
    {
        return DB::transaction(function () use ($id, $role) {
            $user = User::find($id);

            if (!$user) {
                return null;
            }

            $user->role = $role;
            $user->save();

            return $user;
        });
    }

    public function deleteUser(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $user = User::find($id);

            if (!$user) {
                return false;
            }

            return (bool) $user->delete();
        });
    }
}
