<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\{admin_auth, user_auth};
use MUCRM\modules\auction\handlers\admin\auction_handler;
use MUCRM\modules\auction\handlers\admin\item_handler;
use MUCRM\modules\auction\handlers\user\home_handler;

uri::group(['prefix' => 'admin/auction', 'middleware' => [admin_auth::class]], function () {
    uri::get('/', auction_handler::class)->name('admin.auction');
    uri::get('/create', [auction_handler::class, 'create'])->name('admin.auction.create');
    uri::post('/store', [auction_handler::class, 'store'])->name('admin.auction.store');
    uri::get('/edit/{auction:id}', [auction_handler::class, 'edit'])->name('admin.auction.edit');
    uri::put('/update/{auction:id}', [auction_handler::class, 'update'])->name('admin.auction.update');
    uri::delete('/delete/{auction:id}', [auction_handler::class, 'delete'])->name('admin.auction.delete');
    uri::post('/settle/{auction:id}', [auction_handler::class, 'settle'])->name('admin.auction.settle');
    uri::post('/cancel/{auction:id}', [auction_handler::class, 'cancel'])->name('admin.auction.cancel');

    uri::get('/{auction:id}/items', [item_handler::class, 'index'])->name('admin.auction.items');
    uri::post('/{auction:id}/items', [item_handler::class, 'store'])->name('admin.auction.items.store');
    uri::put('/{auction:id}/items/{item:id}', [item_handler::class, 'update'])->name('admin.auction.items.update');
    uri::delete('/{auction:id}/items/{item:id}', [item_handler::class, 'delete'])->name('admin.auction.items.delete');
});

uri::get('/auctions', home_handler::class)->name('plugins.auction');

uri::group(['prefix' => 'auctions', 'middleware' => [user_auth::class]], function () {
    uri::get('/{auction:id}', [home_handler::class, 'show'])->name('plugins.auction.show');
    uri::post('/{auction:id}/bid', [home_handler::class, 'bid'])->name('plugins.auction.bid');
});
