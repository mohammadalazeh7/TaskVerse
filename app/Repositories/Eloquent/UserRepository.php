<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function find(int $id): ?User
    {
        return User::find($id);
    }

    public function findByEmail(string $email): ?User
    {
        $normalized = strtolower(trim($email));
        return User::whereRaw('LOWER(email) = ?', [$normalized])->first();
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function update(User $user, array $data): User
    {
        $user->update($data);
        return $user->fresh();
    }

    public function delete(User $user): bool
    {
        return $user->delete();
    }

    public function existsByEmail(string $email): bool
    {
        $normalized = strtolower(trim($email));
        return User::whereRaw('LOWER(email) = ?', [$normalized])->exists();
    }

    public function existsByPhoneNumber(?string $phone_number): bool
    {
        if (empty($phone_number)) {
            return false;
        }

        return User::where('phone_number', $phone_number)->exists();
    }
}
