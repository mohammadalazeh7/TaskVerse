<?php

namespace App\Repositories\Eloquent;

use App\Models\OTPCode;
use App\Models\User;
use App\Repositories\Contracts\OtpRepositoryInterface;
use Carbon\Carbon;

class OtpRepository implements OtpRepositoryInterface
{
    public function createForUser(User $user, string $code): OTPCode
    {
        $this->deleteExpiredOtps();

        return OTPCode::create([
            'user_id' => $user->id,
            'code' => $code,
            'expires_at' => Carbon::now()->addMinutes(10),
        ]);
    }

    public function findValidOtp(User $user, string $code): ?OTPCode
    {
        return OTPCode::where('user_id', $user->id)
            ->where('code', $code)
            ->whereNull('used_at')
            ->where('expires_at', '>', Carbon::now())
            ->first();
    }

    public function deleteExpiredOtps(): void
    {
        OTPCode::where('expires_at', '<=', Carbon::now())->delete();
    }

    public function markAsUsed(OTPCode $otp): void
    {
        $otp->update(['used_at' => now()]);
    }
}
