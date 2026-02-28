<?php

namespace App\Repositories;

use App\Models\Campaign;
use App\Repositories\Interfaces\CampaignRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CampaignRepository implements CampaignRepositoryInterface
{
    public function getByUserId(int $userId): Collection
    {
        return Campaign::where('user_id', $userId)->with('content')->latest()->get();
    }

    public function findById(int $id): ?Campaign
    {
        return Campaign::with('content')->find($id);
    }

    public function getScheduledCampaignsToRun(): Collection
    {
        return Campaign::where('status', 'scheduled')
            ->whereNotNull('schedule_time')
            ->where('schedule_time', '<=', now())
            ->get();
    }

    public function create(array $data): Campaign
    {
        return Campaign::create($data);
    }

    public function updateStatus(Campaign $campaign, string $status): bool
    {
        return $campaign->update(['status' => $status]);
    }

    public function delete(Campaign $campaign): bool
    {
        return $campaign->delete();
    }
}