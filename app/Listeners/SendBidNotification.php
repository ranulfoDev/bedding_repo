<?php

namespace App\Listeners;

use App\Events\BidPlaced;
use App\Models\Notification;

class SendBidNotification
{
    public function __construct()
    {
        //
    }

public function handle(BidPlaced $event)
{
    $auction = $event->auction;
    $bid = $event->bid;

    logger()->info('New bid placed', [
        'auction_id' => $auction->id,
        'bid_id' => $bid->id,
    ]);
}
}