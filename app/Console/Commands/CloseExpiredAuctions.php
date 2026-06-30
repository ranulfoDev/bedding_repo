<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\Auction;

class CloseExpiredAuctions extends Command
{
    protected $signature = 'auctions:close';

    protected $description = 'Close expired auctions automatically';

    public function handle()
    {
        $auctions = Auction::where(
            'status',
            'active'
        )->where(
            'end_time',
            '<=',
            now()
        )->get();

        foreach ($auctions as $auction) {

            $highestBid = $auction->bids()
                ->orderByDesc('bid_amount')
                ->first();

            if ($highestBid) {

                $auction->update([

                    'status' => 'ended',

                    'winner_id' => $highestBid->user_id

                ]);

                $highestBid->update([
                    'is_winner' => true
                ]);

            } else {

                $auction->update([
                    'status' => 'ended'
                ]);
            }
        }

        $this->info('Expired auctions closed successfully.');
    }
}