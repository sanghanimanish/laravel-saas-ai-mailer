<?php

namespace App\Repositories\Interfaces;

use App\Models\Campaign;
use Illuminate\Database\Eloquent\Collection;

interface CampaignRepositoryInterface
{
    /**
     * Get all campaigns for a user.
     */
    public function getByUserId(int $userId): Collection;

    /**
     * Get a specific campaign.
     */
    public function findById(int $id): ?Campaign;

    /**
     * Get scheduled campaigns that need to be sent.
     */
    public function getScheduledCampaignsToRun(): Collection;

    /**
     * Create campaign.
     */
    public function create(array $data): Campaign;

    /**
     * Update campaign status.
     */
    public function updateStatus(Campaign $campaign, string $status): bool;

    /**
     * Delete campaign.
     */
    public function delete(Campaign $campaign): bool;
}