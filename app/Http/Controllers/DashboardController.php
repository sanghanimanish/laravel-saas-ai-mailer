<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        // Statistics with 5 minute cache
        $stats = \Illuminate\Support\Facades\Cache::remember("dashboard_stats_{$userId}", 300, function () use ($userId) {
            return [
            'totalContents' => Content::where('user_id', $userId)->count(),
            'totalCampaigns' => Campaign::where('user_id', $userId)->count(),
            'scheduledCampaigns' => Campaign::where('user_id', $userId)->where('status', 'scheduled')->count(),
            'sentCampaigns' => Campaign::where('user_id', $userId)->where('status', 'sent')->count(),
            'failedCampaigns' => Campaign::where('user_id', $userId)->where('status', 'failed')->count(),
            ];
        });

        // Recent 10 Activities (1 minute cache for fresh feel but lessened DB load)
        $activities = \Illuminate\Support\Facades\Cache::remember("dashboard_activity_{$userId}", 60, function () use ($userId) {
            $recentContents = Content::where('user_id', $userId)
                ->latest('created_at')
                ->take(10)
                ->get()
                ->map(function ($content) {
                return (object)[
                'type' => 'content',
                'title' => 'Content Created',
                'description' => 'Generated AI content: ' . $content->title,
                'date' => $content->created_at,
                ];
            }
            );

            $recentCampaigns = Campaign::where('user_id', $userId)
                ->where('status', 'sent')
                ->latest('updated_at')
                ->take(10)
                ->get()
                ->map(function ($campaign) {
                return (object)[
                'type' => 'campaign',
                'title' => 'Campaign Sent',
                'description' => 'Email shipped for: ' . $campaign->campaign_name,
                'date' => $campaign->updated_at,
                ];
            }
            );

            return collect()
            ->concat($recentContents)
            ->concat($recentCampaigns)
            ->sortByDesc(fn($item) => $item->date)
            ->take(10);
        });

        // Expand cached array variables for view parameter unpacking dynamically if we wanted to
        $totalContents = $stats['totalContents'];
        $totalCampaigns = $stats['totalCampaigns'];
        $scheduledCampaigns = $stats['scheduledCampaigns'];
        $sentCampaigns = $stats['sentCampaigns'];
        $failedCampaigns = $stats['failedCampaigns'];

        return view('dashboard', compact(
            'totalContents',
            'totalCampaigns',
            'scheduledCampaigns',
            'sentCampaigns',
            'failedCampaigns',
            'activities'
        ));
    }
}