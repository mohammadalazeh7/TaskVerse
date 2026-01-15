<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GitHubAuthService
{
    protected UserRepositoryInterface $userRepository;

    protected OtpService $otpService;

    public function __construct(
        UserRepositoryInterface $userRepository,
        OtpService $otpService
    ) {
        $this->userRepository = $userRepository;
        $this->otpService = $otpService;
    }

    /**
     * Handle GitHub OAuth authentication
     */
    public function handleAuth(array $data): array
    {
        $user = $this->userRepository->findByEmail($data['email']);

        return $user
            ? $this->handleExistingUser($user, $data)
            : $this->handleNewUser($data);
    }

    /**
     * Handle new GitHub user registration
     */
    protected function handleNewUser(array $data): array
    {
        $user = $this->userRepository->create([
            'name' => $data['name'] ?? $data['nickname'] ?? 'GitHub User',
            'email' => $data['email'],
            'github_id' => $data['github_id'],
            'avatar' => $data['avatar'] ?? null,
            'password' => Hash::make(Str::random(16)),
            'is_verified' => false,
            'last_login_at' => now(),
        ]);

        $this->otpService->generateOtpForUser($user);

        return [
            'success' => true,
            'user' => $user,
            'needs_verification' => true,
            'message' => 'Account created. Please verify your email.',
        ];
    }

    /**
     * Handle login/update for existing GitHub user
     */
    protected function handleExistingUser(User $user, array $data): array
    {
        $updateData = [
            'last_login_at' => now(),
            'github_id' => $user->github_id ?: $data['github_id'],
            'avatar' => $data['avatar'] ?? $user->avatar,
            'name' => $data['name'] ?? $user->name,
        ];

        // User exists but not verified → send OTP
        if (! $user->is_verified) {
            $this->otpService->generateOtpForUser($user);
            $this->userRepository->update($user, $updateData);

            return [
                'success' => true,
                'user' => $user,
                'needs_verification' => true,
                'message' => 'Verification required. Please check your email.',
            ];
        }

        // Verified user → update + login
        $this->userRepository->update($user, $updateData);
        Auth::login($user, true);

        return [
            'success' => true,
            'user' => $user,
            'needs_verification' => false,
            'message' => 'Logged in successfully via GitHub.',
        ];
    }

    /**
     * Find user by GitHub ID
     */
    public function findUserByGitHubId(string $githubId): ?User
    {
        return User::where('github_id', $githubId)->first();
    }
}
