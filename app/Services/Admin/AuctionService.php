<?php

namespace App\Services\Admin;

use App\Models\Auction;
use Illuminate\Support\Facades\Storage;

class AuctionService
{
    // 👇 INSERT MO DITO (TOP PART OK LANG)
    public function getAuctions(
        $search = null,
        $status = null
    )
    {
        return Auction::with(
            'category',
              'winner'
        )
        ->when(
            $search,
            function ($query) use (
                $search
            ) {
                $query->where(
                    'title',
                    'like',
                    "%{$search}%"
                );
            }
        )
        ->when(
            $status,
            function ($query) use (
                $status
            ) {
                $query->where(
                    'status',
                    $status
                );
            }
        )
        ->latest()
        ->paginate(10);
    }

    public function create(
        array $data
    )
    {
        $imagePath = null;

        if (
            isset($data['image'])
        ) {

            $imagePath =
                $data['image']
                ->store(
                    'auctions',
                    'public'
                );
        }

        Auction::create([

            'category_id' =>
                $data['category_id'],

            'title' =>
                $data['title'],

            'description' =>
                $data['description'],

            'image' =>
                $imagePath,

            'starting_price' =>
                $data['starting_price'],

            'current_price' =>
                $data['starting_price'],

            'start_time' =>
                $data['start_time'],

            'end_time' =>
                $data['end_time'],

            'status' =>
                $data['status'],

            'is_featured' =>
                isset(
                    $data['is_featured']
                ),
        ]);
    }

    public function update(
        Auction $auction,
        array $data
    )
    {
        $imagePath =
            $auction->image;

        if (
            isset($data['image'])
        ) {

            if (
                $auction->image
            ) {

                Storage::disk(
                    'public'
                )->delete(
                    $auction->image
                );
            }

            $imagePath =
                $data['image']
                ->store(
                    'auctions',
                    'public'
                );
        }

        $auction->update([

            'category_id' =>
                $data['category_id'],

            'title' =>
                $data['title'],

            'description' =>
                $data['description'],

            'image' =>
                $imagePath,

            'starting_price' =>
                $data['starting_price'],

            'start_time' =>
                $data['start_time'],

            'end_time' =>
                $data['end_time'],

            'status' =>
                $data['status'],

            'is_featured' =>
                isset(
                    $data['is_featured']
                ),
        ]);
    }

    public function delete(
        Auction $auction
    )
    {
        if (
            $auction->image
        ) {

            Storage::disk(
                'public'
            )->delete(
                $auction->image
            );
        }

        $auction->delete();
    }

    public function changeStatus(
        Auction $auction,
        string $status
    )
    {
        $auction->update([
            'status' => $status
        ]);
    }
}