<?php

namespace App\Jobs;

use App\Mail\CampaignMail;
use App\Models\Campaign;
use App\Models\EmailLog;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendCampaignEmailJob implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     */
    public $backoff = [10, 30, 60];
    /**
     * Create a new job instance.
     */
    public function __construct(
        public Campaign $campaign,
        public ?string $testEmailRecipient = null
        )
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $recipient = $this->testEmailRecipient ?? $this->campaign->recipient_email;

        try {
            // Check if multiple emails are given, separated by comma
            $recipientsArray = array_map('trim', explode(',', $recipient));

            foreach ($recipientsArray as $emailAddress) {
                if (filter_var($emailAddress, FILTER_VALIDATE_EMAIL)) {
                    Mail::to($emailAddress)->send(new CampaignMail($this->campaign));

                    EmailLog::create([
                        'campaign_id' => $this->campaign->id,
                        'recipient_email' => $emailAddress,
                        'status' => 'sent',
                        'sent_at' => now(),
                    ]);
                }
            }

            if (!$this->testEmailRecipient) {
                $this->campaign->update(['status' => 'sent']);
            }

        }
        catch (Exception $e) {
            Log::error('SendCampaignEmailJob failed', ['error' => $e->getMessage()]);

            EmailLog::create([
                'campaign_id' => $this->campaign->id,
                'recipient_email' => $recipient,
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            if (!$this->testEmailRecipient) {
                $this->campaign->update(['status' => 'failed']);
            }

            throw $e; // will trigger retry
        }
    }
}