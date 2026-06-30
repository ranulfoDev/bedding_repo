<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'phone'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // USER BIDS
    public function bids()
    {
        return $this->hasMany(Bid::class);
    }

    // USER WATCHLISTS
    public function watchlists()
    {
        return $this->hasMany(Watchlist::class);
    }

    // USER NOTIFICATIONS
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // WON AUCTIONS
    public function wonAuctions()
    {
        return $this->hasMany(Auction::class, 'winner_id');
    }


}
