<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AuctionImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'auction_id',
        'image'
    ];

    // IMAGE BELONGS TO AUCTION
    public function auction()
    {
        return $this->belongsTo(Auction::class);
    }
}