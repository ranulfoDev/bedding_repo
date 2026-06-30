<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Watchlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'auction_id'
    ];

    // WATCHLIST BELONGS TO USER
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // WATCHLIST BELONGS TO AUCTION
    public function auction()
    {
        return $this->belongsTo(Auction::class);
    }
}