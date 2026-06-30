<?php

namespace App\Services\Admin;

use App\Models\User;
use App\Models\Auction;
use App\Models\Bid;

class DashboardService
{
    public function getDashboardData()
    {
        // TOTAL USERS
        $totalUsers = User::count();

        // TOTAL AUCTIONS
        $totalAuctions = Auction::count();

        // ACTIVE
        $activeAuctions = Auction::where(
            'status',
            'active'
        )->count();

        // ENDED
        $endedAuctions = Auction::where(
            'status',
            'ended'
        )->count();

        // TOTAL BIDS
        $totalBids = Bid::count();

        // TOTAL REVENUE
        $totalRevenue = Auction::whereNotNull(
            'winner_id'
        )->sum(
            'current_price'
        );

        // PENDING
        $pendingAuctions = Auction::where(
            'status',
            'pending'
        )->count();

        // FEATURED
        $featuredAuctions = Auction::where(
            'is_featured',
            true
        )->count();

        // CHART
        $chartData = [
            'users' => $totalUsers,
            'auctions' => $totalAuctions,
            'active' => $activeAuctions,
            'ended' => $endedAuctions,
            'pending' => $pendingAuctions,
            'featured' => $featuredAuctions,
            'bids' => $totalBids,
        ];

        // RECENT BIDS
        $recentBids = Bid::with([
            'user',
            'auction'
        ])
        ->latest()
        ->take(10)
        ->get();

        // RECENT AUCTIONS
        $recentAuctions = Auction::with(
            'category'
        )
        ->latest()
        ->take(10)
        ->get();

        return compact(
            'totalUsers',
            'totalAuctions',
            'activeAuctions',
            'endedAuctions',
            'totalBids',
            'totalRevenue',
            'pendingAuctions',
            'featuredAuctions',
            'chartData',
            'recentBids',
            'recentAuctions'
        );
    }
}