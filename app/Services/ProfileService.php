<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProfileService
{
    protected UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function updateProfile($user, array $data, ?UploadedFile $avatar = null): array
    {
        $update = [];

        if (isset($data['name'])) {
            $update['name'] = $data['name'];
        }
        if (isset($data['email'])) {
            $update['email'] = strtolower(trim($data['email']));
        }
        if (array_key_exists('phone_number', $data)) {
            $update['phone_number'] = $data['phone_number'];
        }
        if (array_key_exists('bio', $data)) {
            $update['bio'] = $data['bio'];
        }

        if ($avatar) {
            $path = $avatar->store('avatars', 'public');
            $update['avatar'] = Storage::url($path);
        }

        $updatedUser = $this->userRepository->update($user, $update);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'updated_profile',
            'model_type' => \App\Models\User::class,
            'model_id' => $user->id,
            'meta' => json_encode(array_keys($update)),
        ]);

        return ['success' => true, 'user' => $updatedUser];
    }

    public function disableAccount($user): array
    {
        $updated = $this->userRepository->update($user, ['status' => 'inactive']);
        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'disabled_account',
            'model_type' => \App\Models\User::class,
            'model_id' => $user->id,
            'meta' => null,
        ]);

        return ['success' => true, 'user' => $updated];
    }

    public function deleteAccount($user): array
    {
        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'deleted_account',
            'model_type' => \App\Models\User::class,
            'model_id' => $user->id,
            'meta' => null,
        ]);

        $this->userRepository->delete($user);

        return ['success' => true];
    }

    public function recentActivity($user, int $limit = 20)
    {
        return ActivityLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
