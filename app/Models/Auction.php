<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// IMPORT SLUGGABLE
use Cviebrock\EloquentSluggable\Sluggable;

class Auction extends Model
{
    use HasFactory, Sluggable;

    protected $fillable = [
    'category_id',
    'title',
    'slug',
    'description',
    'image',
    'bid_count',
    'is_featured',
    'starting_price',
    'current_price',
    'start_time',
    'end_time',
    'status',
    'winner_id'
];
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime'
    ];

    // AUTO GENERATE SLUG
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }

    // BELONGS TO CATEGORY
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // HAS MANY BIDS
    public function bids()
    {
        return $this->hasMany(Bid::class);
    }

    // WINNER USER
    public function winner()
    {
        return $this->belongsTo(User::class, 'winner_id');
    }

    // AUCTION IMAGES
    public function images()
    {
        return $this->hasMany(AuctionImage::class);
    }

    public function winningBid()
     { 
        return $this->hasOne(Bid::class) ->latestOfMany('bid_amount'); 
        }
}