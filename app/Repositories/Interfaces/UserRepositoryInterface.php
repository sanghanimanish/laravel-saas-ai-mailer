<?php

namespace App\Repositories\Interfaces;

use App\Models\User;

interface UserRepositoryInterface
{
    /**
     * Update user details.
     */
    public function update(User $user, array $data): bool;

    /**
     * Delete user.
     */
    public function delete(User $user): bool;
}