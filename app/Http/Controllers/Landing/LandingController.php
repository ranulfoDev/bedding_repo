<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use App\Models\Category;

class LandingController extends Controller
{
    // HOME
   public function home()
{
    $auctions = Auction::with('category')
        ->latest()
        ->take(6)
        ->get();

    return view(
        'landing',
        compact('auctions')
    );
}

    // AUCTIONS
    public function auctions()
    {
        $auctions = Auction::with('category')
            ->latest()
            ->get();

        return view(
            'pages.auctions',
            compact('auctions')
        );
    }

    public function show(Auction $auction)
{
    return view(
        'pages.show-auction',
        compact('auction')
    );
}

    // CATEGORIES
  public function categories()
{
    $categories = Category::withCount('auctions')
        ->latest()
        ->get();

    return view(
        'pages.categories',
        compact('categories')
    );
}

public function categoryAuctions(Category $category)
{
    $auctions = $category->auctions()
        ->with('category')
        ->latest()
        ->get();

    return view(
        'pages.category-auctions',
        compact(
            'category',
            'auctions'
        )
    );
}

 public function howItWorks()
{
    return view('pages.how-it-works');
}

}