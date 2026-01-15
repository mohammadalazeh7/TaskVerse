<?php

namespace App\Services\Auth;

use App\Repositories\Contracts\OtpRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    protected UserRepositoryInterface $userRepository;
    protected OtpRepositoryInterface $otpRepository;
    protected OtpService $otpService;

    public function __construct(
        UserRepositoryInterface $userRepository,
        OtpRepositoryInterface $otpRepository,
        OtpService $otpService
    ) {
        $this->userRepository = $userRepository;
        $this->otpRepository = $otpRepository;
        $this->otpService = $otpService;
    }

    public function register(array $data): array
    {
        $email = strtolower(trim($data['email']));

        if ($this->userRepository->existsByEmail($email)) {
            throw ValidationException::withMessages([
                'email' => 'This email is already registered.',
            ]);
        }

        if ($this->userRepository->existsByPhoneNumber($data['phone_number'] ?? null)) {
            throw ValidationException::withMessages([
                'phone_number' => 'This phone number is already registered.',
            ]);
        }

        $user = $this->userRepository->create([
            'name' => $data['name'],
            'email' => $email,
            'password' => Hash::make($data['password']),
            'phone_number' => $data['phone_number'] ?? null,
            'is_verified' => false,
        ]);

        $this->otpService->generateOtpForUser($user);

        return [
            'success' => true,
            'message' => 'Registration successful. Please check your email for the OTP code.',
            'user' => $user,
        ];
    }

    public function verifyOtp(array $data): array
    {
        $user = $this->userRepository->findByEmail(strtolower(trim($data['email'])));
        if (! $user) {
            throw ValidationException::withMessages([
                'email' => 'This email is not registered.',
            ]);
        }

        $isValid = $this->otpService->verifyOtp($user, (string) $data['code']);

        if ($isValid) {
            $this->userRepository->update($user, [
                'is_verified' => true,
                'email_verified_at' => now(),
            ]);

            Auth::login($user, true);
            request()->session()->regenerate(); // أمان الجلسة

            return [
                'success' => true,
                'message' => 'Verification successful. Welcome!',
                'user' => $user,
            ];
        }

        return [
            'success' => false,
            'message' => 'Invalid or expired OTP code.',
            'user' => null,
        ];
    }

    public function resendOtp(array $data): array
    {
        $user = $this->userRepository->findByEmail(strtolower(trim($data['email'])));
        if (! $user) {
            return [
                'success' => false,
                'message' => 'This email is not registered.',
            ];
        }

        $this->otpService->resendOtp($user);

        return [
            'success' => true,
            'message' => 'OTP code has been resent. Please check your email.',
        ];
    }

    public function login(array $data): array
    {
        $user = $this->userRepository->findByEmail(strtolower(trim($data['email'])));
        if (! $user) {
            throw ValidationException::withMessages([
                'email' => 'This email is not registered.',
            ]);
        }

        if (! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'password' => 'Incorrect password.',
            ]);
        }

        if (! $user->is_verified) {
            throw ValidationException::withMessages([
                'email' => 'Please verify your account first. Check your email.',
            ]);
        }

        Auth::login($user, true);
        request()->session()->regenerate(); // أمان الجلسة

        $this->userRepository->update($user, [
            'last_login_at' => now(),
        ]);

        return [
            'success' => true,
            'message' => 'Login successful. Welcome!',
            'user' => $user,
        ];
    }

    public function logout(): array
    {
        try {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            return [
                'success' => true,
                'message' => 'Logout successful. See you next time!',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Logout failed. Please try again.',
            ];
        }
    }

    public function getCurrentUser(): array
    {
        $user = Auth::user();
        if (! $user) {
            return [
                'success' => false,
                'user' => null,
                'message' => 'Access denied. Please log in.',
            ];
        }

        return [
            'success' => true,
            'user' => $user,
            'message' => null,
        ];
    }
}
