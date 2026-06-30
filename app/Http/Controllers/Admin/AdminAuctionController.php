<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Services\Admin\AuctionService;

class AdminAuctionController extends Controller
{
    // LIST
    public function index(
        AuctionService $service
    )
    {
        $search = request('search');
        $status = request('status');

        $auctions =
            $service->getAuctions(
                $search,
                $status
            );

        return view(
            'admin.auctions.index',
            compact('auctions')
        );
    }

 public function show(Auction $auction)
{
    $auction->load([
        'winner',
        'bids.user',
        'category'
    ]);

    return view(
        'admin.auctions.show',
        compact('auction')
    );
}

// EDIT FORM
public function edit(Auction $auction)
{
    $categories = Category::all();

    return view(
        'admin.auctions.edit',
        compact(
            'auction',
            'categories'
        )
    );
}

// UPDATE
public function update(
    Request $request,
    Auction $auction
)
{
    $request->validate([

        'category_id' =>
            'required|exists:categories,id',

        'title' =>
            'required|string|max:255',

        'description' =>
            'required|string',

        'starting_price' =>
            'required|numeric|min:0.01',

        'start_time' =>
            'required|date',

        'end_time' =>
            'required|date|after:start_time',

        'status' =>
            'required'
    ]);

    $auction->update(
        $request->all()
    );

    return redirect()
        ->route(
            'admin.auctions.index'
        )
        ->with(
            'success',
            'Auction updated successfully.'
        );
}

    // CREATE FORM
    public function create()
    {
        $categories =
            Category::all();

        return view(
            'admin.auctions.create',
            compact('categories')
        );
    }

    // STORE
    public function store(
        Request $request,
        AuctionService $service
    )
    {
        $request->validate([

            'category_id' =>
                'required|exists:categories,id',

            'title' =>
                'required|string|max:255',

            'description' =>
                'required|string',

            'image' =>
                'nullable|image|max:2048',

            'starting_price' =>
                'required|numeric|min:0.01',

            'start_time' =>
                'required|date',

            'end_time' =>
                'required|date|after:start_time',

            'status' =>
                'required|in:pending,approved,active',

            'is_featured' =>
                'nullable|boolean'
        ]);

        $service->create(
            $request->all()
        );

        return redirect()
            ->route(
                'admin.auctions.index'
            )
            ->with(
                'success',
                'Auction created successfully.'
            );
    }
    public function destroy(Auction $auction)
{
    $auction->delete();

    return redirect()
        ->route('admin.auctions.index')
        ->with(
            'success',
            'Auction deleted successfully.'
        );
}

public function approve(Auction $auction)
{
    $auction->update([
        'status' => 'approved'
    ]);

  return redirect()
    ->route('admin.auctions.show', $auction)
    ->with(
        'success',
        'Auction approved successfully.'
    );
}

public function reject(Auction $auction)
{
    $auction->update([
        'status' => 'rejected'
    ]);

   return redirect()
    ->route('admin.auctions.show', $auction)
    ->with(
        'success',
        'Auction rejected successfully.'
    );
}

public function start(Auction $auction)
{
    $auction->update([
        'status' => 'active'
    ]);

   return redirect()
    ->route('admin.auctions.show', $auction)
    ->with(
        'success',
        'Auction started successfully.'
    );
}

public function end(Auction $auction)
{
    $highestBid = $auction->bids()
        ->orderByDesc('bid_amount')
        ->first();

    if ($highestBid) {

        $highestBid->update([
            'is_winner' => true
        ]);

        $auction->update([
            'winner_id' => $highestBid->user_id,
            'status' => 'ended'
        ]);

    } else {

        $auction->update([
            'status' => 'ended'
        ]);
    }

    return redirect()
        ->route('admin.auctions.show', $auction)
        ->with(
            'success',
            'Auction ended successfully.'
        );
}
}