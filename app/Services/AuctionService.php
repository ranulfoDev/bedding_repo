<?php

namespace App\Services;

use App\Models\Auction;
use App\Models\Bid;
use App\Events\BidPlaced;
use App\Events\AuctionEnded;
use Illuminate\Support\Facades\DB;
class AuctionService
{
   public function getAuctions(
    $search = null,
    $category = null
)
{
    $query = Auction::with(
        'category'
    );

    // SEARCH
    if ($search) {

        $query->where(function ($q) use ($search) {

            $q->where(
                'title',
                'like',
                '%' . $search . '%'
            )

            ->orWhereHas(
                'category',
                function ($category) use ($search) {

                    $category->where(
                        'name',
                        'like',
                        '%' . $search . '%'
                    );
                }
            );
        });
    }

    // CATEGORY
    if ($category) {

        $query->where(
            'category_id',
            $category
        );
    }

    return $query
        ->latest()
        ->paginate(9);
}
}