<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bid extends Model
{
    use HasFactory;

    protected $fillable = [
        'auction_id',
        'user_id',
        'bid_amount'
    ];

    // BID BELONGS TO AUCTION
    public function auction()
    {
        return $this->belongsTo(Auction::class);
    }

    // BID BELONGS TO USER
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}