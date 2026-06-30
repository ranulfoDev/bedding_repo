<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Auction;
use App\Models\Bid;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $startDate = request('start_date');
        $endDate = request('end_date');

        $totalUsers = User::count();
        $totalAuctions = Auction::count();
        $totalBids = Bid::count();

        $activeAuctions = Auction::where('status', 'active')->count();
        $endedAuctions = Auction::where('status', 'ended')->count();

        // BASE QUERIES
        $salesBase = Auction::whereNotNull('winner_id');
        $revenueThisMonthBase = Auction::whereNotNull('winner_id')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);

        $monthlyRevenueQuery = Auction::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(current_price) as revenue')
        )->whereNotNull('winner_id');

        $monthlyUsersQuery = User::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total')
        );

        $monthlyBidsQuery = Bid::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total')
        );

        // DATE FILTER (single apply lang)
        if ($startDate && $endDate) {
            $salesBase->whereBetween('created_at', [$startDate, $endDate]);
            $revenueThisMonthBase->whereBetween('created_at', [$startDate, $endDate]);
            $monthlyRevenueQuery->whereBetween('created_at', [$startDate, $endDate]);
            $monthlyUsersQuery->whereBetween('created_at', [$startDate, $endDate]);
            $monthlyBidsQuery->whereBetween('created_at', [$startDate, $endDate]);
        }

        // SALES
        $totalSales = $salesBase->sum('current_price');
        $revenueThisMonth = $revenueThisMonthBase->sum('current_price');

        $revenueLastMonth = Auction::whereNotNull('winner_id')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('current_price');

        $growthPercentage = $revenueLastMonth > 0
            ? (($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100
            : 0;

        // USERS / AUCTIONS ANALYTICS
        $monthlyUsers = $monthlyUsersQuery->groupBy('month')->orderBy('month')->get();
        $monthlyBids = $monthlyBidsQuery->groupBy('month')->orderBy('month')->get();

        $monthlyRevenue = $monthlyRevenueQuery
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Month labels fix
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Aug',
            9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec',
        ];

        $monthlyRevenue->transform(fn ($item) => tap($item, function ($i) use ($months) {
            $i->month = $months[$i->month] ?? $i->month;
        }));

        // TOP DATA
        $topBidder = User::withCount('bids')->orderByDesc('bids_count')->first();

        $mostActiveAuction = Auction::withCount('bids')
            ->orderByDesc('bids_count')
            ->first();

        $winners = Auction::with(['winner', 'category'])
            ->whereNotNull('winner_id')
            ->latest()
            ->take(10)
            ->get();

        $topCategories = Category::withCount('auctions')
            ->orderByDesc('auctions_count')
            ->take(5)
            ->get();

        $categoryLabels = $topCategories->pluck('name');
        $categoryData = $topCategories->pluck('auctions_count');
        $maxCategory = $topCategories->max('auctions_count');

        $topAuctions = Auction::whereNotNull('winner_id')
            ->orderByDesc('current_price')
            ->take(5)
            ->get();

        return view('admin.reports.index', compact(
            'totalUsers',
            'totalAuctions',
            'totalBids',
            'activeAuctions',
            'endedAuctions',
            'totalSales',
            'revenueThisMonth',
            'growthPercentage',
            'topBidder',
            'mostActiveAuction',
            'winners',
            'monthlyRevenue',
            'monthlyUsers',
            'monthlyBids',
            'topCategories',
            'topAuctions',
            'maxCategory',
            'categoryLabels',
            'categoryData'
        ));
    }
}