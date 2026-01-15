<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Repositories\Contracts\OtpRepositoryInterface;

class OtpService
{
    protected OtpRepositoryInterface $otpRepository;

    public function __construct(OtpRepositoryInterface $otpRepository)
    {
        $this->otpRepository = $otpRepository;
    }

    public function generateOtpForUser(User $user): string
    {
        $otpCode = (string) random_int(100000, 999999);
        $this->otpRepository->createForUser($user, $otpCode);
        return $otpCode;
    }

    public function verifyOtp(User $user, string $otpCode): bool
    {
        $validOtp = $this->otpRepository->findValidOtp($user, $otpCode);
        if ($validOtp) {
            $this->otpRepository->markAsUsed($validOtp);
            return true;
        }
        return false;
    }

    public function resendOtp(User $user): string
    {
        return $this->generateOtpForUser($user);
    }
}
