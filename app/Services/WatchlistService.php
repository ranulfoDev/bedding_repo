<?php

namespace App\Services;

use App\Models\Watchlist;
use App\Models\Auction;

class WatchlistService
{
    public function toggle(Auction $auction, int $userId): bool
    {
        $watchlist = Watchlist::where(
            'user_id',
            $userId
        )
        ->where(
            'auction_id',
            $auction->id
        )
        ->first();

        if ($watchlist) {

            $watchlist->delete();

            return false;
        }

        Watchlist::firstOrCreate([
            'user_id' => $userId,
            'auction_id' => $auction->id,
        ]);

        return true;
    }
}