<?php

namespace App\Repositories\Contracts;

interface PasswordResetRepositoryInterface
{
    public function createOrUpdateToken(string $email, string $token): void;

    public function findValidToken(string $email, string $token): ?array;

    public function deleteToken(string $email): void;
}
