<?php

namespace App\Repositories\Contracts;

use App\Models\OTPCode;
use App\Models\User;

interface OtpRepositoryInterface
{
    public function createForUser(User $user, string $code): OTPCode;

    public function findValidOtp(User $user, string $code): ?OTPCode;

    public function deleteExpiredOtps(): void;

    public function markAsUsed(OTPCode $otp): void;
}
