<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\PasswordResetRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PasswordResetRepository implements PasswordResetRepositoryInterface
{
    protected string $table = 'password_reset_tokens';

    public function createOrUpdateToken(string $email, string $token): void
    {
        $now = Carbon::now();

        DB::table($this->table)->updateOrInsert(
            ['email' => $email],
            ['token' => $token, 'created_at' => $now]
        );
    }

    public function findValidToken(string $email, string $token): ?array
    {
        $row = DB::table($this->table)
            ->where('email', $email)
            ->where('token', $token)
            ->first();

        if (! $row) {
            return null;
        }

        $created = Carbon::parse($row->created_at);
        // token valid for 60 minutes
        if ($created->lt(Carbon::now()->subMinutes(60))) {
            return null;
        }

        return (array) $row;
    }

    public function deleteToken(string $email): void
    {
        DB::table($this->table)->where('email', $email)->delete();
    }
}
