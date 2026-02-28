<?php

namespace App\Services;

use App\DTOs\ProfileDTO;
use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class ProfileService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
        )
    {
    }

    /**
     * Update user profile.
     */
    public function updateProfile(User $user, ProfileDTO $dto): void
    {
        $data = $dto->toArray();

        $user->fill($data);

        // Check if email changed
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $this->userRepository->update($user, $user->getAttributes());
    }

    /**
     * Delete user profile.
     */
    public function deleteProfile(User $user): void
    {
        Auth::logout();
        $this->userRepository->delete($user);
    }
}