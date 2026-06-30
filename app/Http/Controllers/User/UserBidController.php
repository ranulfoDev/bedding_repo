<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\BidRequest;
use Illuminate\Support\Facades\Auth;

use App\Models\Bid;
use App\Models\Auction;
use App\Services\BidService;

class UserBidController extends Controller
{
    // BID HISTORY
    public function history()
    {
        $bids = Bid::with('auction.category')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('user.bids.history', compact('bids'));
    }

    // PLACE BID
    public function store(
        BidRequest $request,
        Auction $auction,
        BidService $bidService
    )
    {
        $result = $bidService->placeBid(
            $auction,
            Auth::id(),
            $request->bid_amount
        );

        // ❗ HANDLE RESPONSE PROPERLY
        if (!$result['success']) {
            return response()->json($result, 422);
        }

        return response()->json($result);
    }

    // LIVE BIDS POLLING
    public function live(Auction $auction)
    {
        $auction->load('bids.user');

        return response()->json([
            'price' => number_format($auction->current_price, 2),
            'bid_count' => $auction->bid_count,
            'bids' => $auction->bids
                ->sortByDesc('created_at')
                ->take(5)
                ->map(function ($bid) {
                    return [
                        'user' => $bid->user->name,
                        'amount' => number_format($bid->bid_amount, 2),
                        'time' => $bid->created_at->diffForHumans()
                    ];
                })
                ->values()
        ]);
    }
}