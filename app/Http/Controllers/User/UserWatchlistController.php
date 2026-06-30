<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Watchlist;
use App\Models\Auction;
use App\Services\WatchlistService;

class UserWatchlistController extends Controller
{
    // 📌 WATCHLIST PAGE
    public function index()
    {
        $watchlists = Watchlist::with('auction.category')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(9);

        return view('user.watchlist.index', compact('watchlists'));
    }

    // 📌 ADD / REMOVE WATCHLIST
public function toggle(Auction $auction, WatchlistService $watchlistService)
{
    logger([
        'auction_id' => $auction->id,
        'user_id' => Auth::id(),
    ]);

    $added = $watchlistService->toggle(
        $auction,
        Auth::id()
    );

    return response()->json([
        'added' => $added,
        'message' => $added
            ? 'Added to watchlist.'
            : 'Removed from watchlist.'
    ]);
}
}