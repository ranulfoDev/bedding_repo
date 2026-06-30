<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use App\Models\Category;
use App\Services\AuctionService;
use Illuminate\Http\Request;

class UserAuctionController extends Controller
{
    // BROWSE AUCTIONS
public function index(
    Request $request,
    AuctionService $auctionService
)
{
    $auctions = $auctionService
        ->getAuctions(
            $request->search,
            $request->category
        );

    $categories = Category::all();

    return view(
        'user.auctions.index',
        compact(
            'auctions',
            'categories'
        )
    );
}

public function show(Auction $auction)
{
    $auction->load([
    'category',
    'images',
    'bids.user',
    'winner'
]);

    return view(
        'user.auctions.show',
        compact('auction')
    );
}

    // SEARCH / FILTER PAGE
public function search(
    Request $request,
    AuctionService $auctionService
)
{
    $auctions = $auctionService
        ->getAuctions(
            $request->search,
            $request->category
        );

    $categories = Category::all();

    return view(
        'user.auctions.search',
        compact(
            'auctions',
            'categories'
        )
    );
}
}