<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AdminAuctionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\AdminProfileController;

use App\Http\Controllers\BidController;
use App\Http\Controllers\NotificationController;

use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\UserAuctionController;
use App\Http\Controllers\User\UserWatchlistController;
use App\Http\Controllers\User\UserBidController;
use App\Http\Controllers\User\UserNotificationController;
use App\Http\Controllers\User\UserProfileController;

use App\Http\Controllers\Landing\LandingController;

Route::get('/',[LandingController::class, 'home'])->name('home');

Route::get('/auctions',[LandingController::class, 'auctions'])->name('auctions');
Route::get('/auctions/{auction}',[LandingController::class, 'show'])->name('auctions.show');

Route::get('/categories',[LandingController::class, 'categories'])->name('categories');
Route::get('/categories/{category}',[LandingController::class, 'categoryAuctions'])->name('categories.show');

Route::get('/how-it-works',[LandingController::class, 'howItWorks'])->name('how-it-works');


Route::get('/dashboard', function () {

    if (Auth::check() && Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.dashboard');

})->middleware(['auth'])->name('dashboard');


Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function () {


    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // BIDS
    Route::get('/bids', [BidController::class, 'adminIndex'])->name('bids.index');
    Route::delete('/bids/{bid}',[BidController::class, 'destroy'])->name('bids.destroy');

    Route::get( '/auction/{auction}', [AuctionController::class, 'show'] )->name('auction.show'); 
    Route::get( '/auction/{auction}/live', [BidController::class, 'live'] )->name('auction.live');
   

    // CATEGORY CRUD
    Route::resource('categories',CategoryController::class);

    // AUCTIONS CRUD
    Route::resource('auctions',AdminAuctionController::class);

    // APPROVE
    Route::patch('/auctions/{auction}/approve',[AdminAuctionController::class, 'approve'])->name('auctions.approve');

    // REJECT
    Route::patch('/auctions/{auction}/reject',[AdminAuctionController::class, 'reject'])->name('auctions.reject');

    // START
    Route::patch('/auctions/{auction}/start',[AdminAuctionController::class, 'start'])->name('auctions.start');

    // END
    Route::patch('/auctions/{auction}/end',[AdminAuctionController::class, 'end'])->name('auctions.end');

    // USERS
    Route::get('/users',[UserController::class, 'index'])->name('users.index');

    Route::get('/users/{user}',[UserController::class, 'show'])->name('users.show');

    Route::delete('/users/{user}',[UserController::class, 'destroy'])->name('users.destroy');

    // REPORTS
    Route::get('/reports',[ReportController::class, 'index'])->name('reports.index');

    // PROFILE
   Route::get('/admin/profile',[AdminProfileController::class, 'profile'])->name('profile');
   Route::post('/admin/profile/update',[AdminProfileController::class, 'updateProfile'])->name('profile.update');
   Route::post('/password/update',[AdminProfileController::class, 'updatePassword'])->name('password.update');
  


// SETTINGS
Route::get('/settings',[AdminProfileController::class, 'settings'])->name('settings');


});


Route::middleware(['auth'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

    Route::get('/dashboard',[UserDashboardController::class, 'index'])->name('dashboard');

    Route::get('/auctions',[UserAuctionController::class, 'index'])->name('auctions.index');
    Route::get('/auctions/{auction}/live',[UserAuctionController::class,'live'])->name('auctions.live');
    Route::get('/auctions/{auction}',[UserAuctionController::class, 'show'])->name('auctions.show');
   
    Route::get('/search',[UserAuctionController::class, 'search'])->name('search');
   
    Route::get('/watchlist',[UserWatchlistController::class, 'index'])->name('watchlist.index');
    Route::post('/watchlist/{auction}/toggle',[UserWatchlistController::class, 'toggle'])->name('watchlist.toggle'); 

    Route::get('/bid-history',[UserBidController::class, 'history'])->name('bids.history');
    Route::post('/auctions/{auction}/bid', [UserBidController::class, 'store'])->name('bids.store');
   
        // NOTIFICATIONS
    Route::get('/notifications',[UserNotificationController::class, 'index'])->name('notifications.index');
       // MARK READ
    Route::patch('/notifications/{notification}/read',[UserNotificationController::class, 'read'])->name('notifications.read');
      
      // PROFILE
    Route::get('/profile',[UserProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/update',[UserProfileController::class, 'update'])->name('profile.update');


});



Route::middleware('auth')->group(function () { 

    Route::get( '/notifications', [NotificationController::class, 'index'] )->name('notifications.index'); 

    
});

require __DIR__.'/auth.php';