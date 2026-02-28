<?php

namespace App\Repositories\Interfaces;

use App\Models\Content;
use Illuminate\Database\Eloquent\Collection;

interface ContentRepositoryInterface
{
    /**
     * Get all contents for a specific user.
     */
    public function getByUserId(int $userId): Collection;

    /**
     * Get a specific content by id.
     */
    public function findById(int $id): ?Content;

    /**
     * Create a new content record.
     */
    public function create(array $data): Content;

    /**
     * Update an existing content record.
     */
    public function update(Content $content, array $data): bool;

    /**
     * Delete a content record.
     */
    public function delete(Content $content): bool;
}