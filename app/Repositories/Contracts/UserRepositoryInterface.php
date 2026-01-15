<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface UserRepositoryInterface
{
    public function find(int $id): ?User;

    public function create(array $data): User;

    public function update(User $user, array $data): User;

    public function delete(User $user): bool;

    public function findByEmail(string $email): ?User;

    public function existsByEmail(string $email): bool;

    public function existsByPhoneNumber(?string $phone_number): bool;
}
