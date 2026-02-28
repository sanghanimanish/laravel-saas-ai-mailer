<?php

namespace App\Repositories;

use App\Models\Content;
use App\Repositories\Interfaces\ContentRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ContentRepository implements ContentRepositoryInterface
{
    public function getByUserId(int $userId): Collection
    {
        return Content::where('user_id', $userId)->latest()->get();
    }

    public function findById(int $id): ?Content
    {
        return Content::find($id);
    }

    public function create(array $data): Content
    {
        return Content::create($data);
    }

    public function update(Content $content, array $data): bool
    {
        return $content->update($data);
    }

    public function delete(Content $content): bool
    {
        return $content->delete();
    }
}