<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GoogleAuthService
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
     * Handle Google OAuth authentication
     */
    public function handleAuth(array $data): array
    {
        $user = $this->userRepository->findByEmail($data['email']);

        return $user
            ? $this->handleExistingUser($user, $data)
            : $this->handleNewUser($data);
    }

    /**
     * Handle new Google user registration
     */
    protected function handleNewUser(array $data): array
    {
        $user = $this->userRepository->create([
            'name' => $data['name'] ?? 'Google User',
            'email' => $data['email'],
            'google_id' => $data['google_id'],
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
            'message' => 'تم إنشاء الحساب. يرجى التحقق من بريدك الإلكتروني.',
        ];
    }

    /**
     * Handle existing Google user
     */
    protected function handleExistingUser(User $user, array $data): array
    {
        $updateData = [
            'last_login_at' => now(),
            'google_id' => $user->google_id ?: $data['google_id'],
            'avatar' => $data['avatar'] ?? $user->avatar,
            'name' => $data['name'] ?? $user->name,
        ];

        // User exists but not verified
        if (! $user->is_verified) {
            $this->otpService->generateOtpForUser($user);
            $this->userRepository->update($user, $updateData);

            return [
                'success' => true,
                'user' => $user,
                'needs_verification' => true,
                'message' => 'يرجى تأكيد بريدك الإلكتروني.',
            ];
        }

        // Verified user
        $this->userRepository->update($user, $updateData);
        Auth::login($user, true);

        return [
            'success' => true,
            'user' => $user,
            'needs_verification' => false,
            'message' => 'تم تسجيل الدخول بنجاح عبر Google.',
        ];
    }

    /**
     * Find user by Google ID
     */
    public function findUserByGoogleId(string $googleId): ?User
    {
        return User::where('google_id', $googleId)->first();
    }
}
