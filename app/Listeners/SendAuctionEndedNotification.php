<?php

namespace App\Listeners;

use App\Events\AuctionEnded;

class SendAuctionEndedNotification
{
    public function __construct()
    {
        //
    }

    public function handle(AuctionEnded $event)
    {
        $auction = $event->auction;

        logger()->info('Auction ended', [
            'auction_id' => $auction->id,
        ]);
    }
}