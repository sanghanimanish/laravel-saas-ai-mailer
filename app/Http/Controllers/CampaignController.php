<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCampaignRequest;
use App\Models\Campaign;
use App\Services\CampaignService;
use App\Services\ContentService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function __construct(
        protected CampaignService $campaignService,
        protected ContentService $contentService
        )
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $campaigns = $this->campaignService->getUserCampaigns($request->user()->id);

        return view('campaigns.index', compact('campaigns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $contents = $this->contentService->getUserContents($request->user()->id);

        return view('campaigns.create', compact('contents'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCampaignRequest $request): RedirectResponse
    {
        try {
            $campaign = $this->campaignService->createCampaign(
                $request->user()->id,
                $request->validated()
            );

            return redirect()->route('campaigns.show', $campaign)
                ->with('success', 'Campaign created successfully!');
        }
        catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Campaign $campaign): View
    {
        $campaign->load('emailLogs', 'content');
        return view('campaigns.show', compact('campaign'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Campaign $campaign): RedirectResponse
    {
        $this->campaignService->deleteCampaign($campaign);

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign deleted successfully.');
    }

    /**
     * Send test email
     */
    public function sendTest(Request $request, Campaign $campaign): RedirectResponse
    {
        $request->validate(['test_email' => 'required|email']);

        try {
            $this->campaignService->sendTestEmail($campaign, $request->test_email);
            return back()->with('success', 'Test email queued successfully!');
        }
        catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}