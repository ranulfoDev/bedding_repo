<?php

namespace App\Services;

use App\Models\Bid;
use App\Models\Auction;
use Illuminate\Support\Facades\DB;
use App\Events\BidPlaced;

class BidService
{
    public function placeBid(
        Auction $auction,
        int $userId,
        float $amount
    )
    {
        return DB::transaction(function () use (
            $auction,
            $userId,
            $amount
        ) {

            // CHECK IF AUCTION ENDED
       if ($this->isAuctionEnded($auction)) {

    $this->finalizeAuction($auction);

    return [
        'success' => false,
        'message' => 'Auction already ended.'
    ];
}

            // CHECK BID AMOUNT
            if ($amount <= $auction->current_price) {
                return [
                    'success' => false,
                    'message' => 'Bid must be higher than current price.'
                ];
            }

            // CREATE BID
    $bid = Bid::create([
    'auction_id' => $auction->id,
    'user_id' => $userId,
    'bid_amount' => $amount
]);

event(new \App\Events\BidPlaced($auction, $bid));

            // UPDATE AUCTION
            $auction->update([
                'current_price' => $amount,
                'bid_count' => $auction->bid_count + 1
            ]);

            return [
                'success' => true,
                'message' => 'Bid placed successfully.',
                'data' => [
                    'current_price' => number_format($amount, 2),
                    'bid_count' => $auction->fresh()->bid_count
                ]
            ];
        });
    }

    // 🔥 CHECK IF AUCTION ENDED
    private function isAuctionEnded(Auction $auction): bool
    {
        return $auction->status === 'ended'
            || now()->greaterThan($auction->end_time);
    }

    // 🔥 FINALIZE AUCTION WINNER
    private function finalizeAuction(Auction $auction)
    {
        $highestBid = Bid::where('auction_id', $auction->id)
            ->latest('bid_amount')
            ->first();

        if (!$highestBid) return;

        $highestBid->update([
            'is_winner' => true
        ]);

        $auction->update([
            'winner_id' => $highestBid->user_id,
            'status' => 'ended'
        ]);
    }
}