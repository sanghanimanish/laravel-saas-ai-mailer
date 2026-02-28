<?php

namespace App\Services;

use App\Jobs\SendCampaignEmailJob;
use App\Models\Campaign;
use App\Models\Content;
use App\Repositories\Interfaces\CampaignRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class CampaignService
{
    public function __construct(
        protected CampaignRepositoryInterface $campaignRepository
        )
    {
    }

    public function getUserCampaigns(int $userId): Collection
    {
        return $this->campaignRepository->getByUserId($userId);
    }

    public function createCampaign(int $userId, array $data): Campaign
    {
        $data['user_id'] = $userId;

        // If content_id is provided, resolve content text.
        // User wants "Attach content OR manual email body"
        if (!empty($data['content_id'])) {
            $content = Content::find($data['content_id']);
            if ($content && $content->user_id === $userId) {
                // If the user selected an AI content piece but also provided manual text, maybe manual overrides,
                // but usually they just attach it.
                if (empty($data['email_body'])) {
                    $data['email_body'] = $content->generated_content;
                }
            }
            else {
                $data['content_id'] = null; // invalid content
            }
        }

        if (empty($data['schedule_time'])) {
            // Draft or send immediately?
            $data['status'] = 'draft';
        }
        else {
            $data['status'] = 'scheduled';
        }

        $campaign = $this->campaignRepository->create($data);

        // If they want to send immediately (mocked by setting schedule_time to now or null but clicking send)
        // usually we can have a specific flag.
        // For simplicity, if status is scheduled and time is <= now, it'll run via cron.

        return $campaign;
    }

    public function sendTestEmail(Campaign $campaign, string $testEmail): void
    {
        // Dispatch job immediately but to a single test email
        SendCampaignEmailJob::dispatch($campaign, $testEmail)->onQueue('redis');
    }

    public function dispatchScheduledCampaigns(): void
    {
        try {
            $campaigns = $this->campaignRepository->getScheduledCampaignsToRun();

            foreach ($campaigns as $campaign) {
                SendCampaignEmailJob::dispatch($campaign)->onQueue('redis');
                $this->campaignRepository->updateStatus($campaign, 'sent'); // This changes the master status. The job handles actual sends.
            }
        }
        catch (\Exception $e) {
            Log::error('Failed to dispatch scheduled campaigns: ' . $e->getMessage());
        }
    }

    public function deleteCampaign(Campaign $campaign): bool
    {
        return $this->campaignRepository->delete($campaign);
    }
}