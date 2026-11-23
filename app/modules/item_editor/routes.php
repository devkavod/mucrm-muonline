<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\admin_auth;
use MUCRM\modules\item_editor\handlers\admin\item_editor_handler;

uri::group(['prefix' => 'admin/item-editor', 'middleware' => [admin_auth::class]], function () {
    uri::get('/', item_editor_handler::class)
        ->name('admin.item_editor');

    uri::get('/search', [item_editor_handler::class, 'search'])
        ->name('admin.item_editor.search');

    uri::get('/options', [item_editor_handler::class, 'options'])
        ->name('admin.item_editor.options');

    uri::post('/add', [item_editor_handler::class, 'add'])
        ->name('admin.item_editor.add');

    uri::post('/delete', [item_editor_handler::class, 'delete'])
        ->name('admin.item_editor.delete');
});
