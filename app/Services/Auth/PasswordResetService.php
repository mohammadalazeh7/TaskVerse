<?php

namespace App\Services\Auth;

use App\Repositories\Contracts\PasswordResetRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Mail\ResetPasswordMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PasswordResetService
{
    protected PasswordResetRepositoryInterface $repo;
    protected UserRepositoryInterface $userRepository;

    public function __construct(
        PasswordResetRepositoryInterface $repo,
        UserRepositoryInterface $userRepository
    ) {
        $this->repo = $repo;
        $this->userRepository = $userRepository;
    }

    public function sendResetLink(string $email): array
    {
        $email = strtolower(trim($email));

        $user = $this->userRepository->findByEmail($email);
        if (! $user) {
            throw ValidationException::withMessages(['email' => 'No user found with that email.']);
        }

        $token = Str::random(64);
        $this->repo->createOrUpdateToken($email, $token);

        Mail::to($email)->send(new ResetPasswordMail($token, $email));

        return ['success' => true, 'message' => 'Reset link sent to your email.'];
    }

    public function resetPassword(array $data): array
    {
        $email = strtolower(trim($data['email']));
        $token = $data['token'] ?? null;
        $password = $data['password'] ?? null;

        if (! $token || ! $password) {
            throw ValidationException::withMessages(['token' => 'Token and password are required.']);
        }

        $valid = $this->repo->findValidToken($email, $token);
        if (! $valid) {
            throw ValidationException::withMessages(['token' => 'Invalid or expired token.']);
        }

        $user = $this->userRepository->findByEmail($email);
        if (! $user) {
            throw ValidationException::withMessages(['email' => 'No user found with that email.']);
        }

        $this->userRepository->update($user, [
            'password' => Hash::make($password),
        ]);

        $this->repo->deleteToken($email);

        return ['success' => true, 'message' => 'Password updated successfully.'];
    }
}
