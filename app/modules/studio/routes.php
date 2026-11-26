<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\admin_auth;
use MUCRM\modules\studio\handlers\fs_handler;
use MUCRM\modules\studio\handlers\studio_handler;
use MUCRM\modules\studio\handlers\terminal_handler;

uri::group(['prefix' => 'studio', 'middleware' => [admin_auth::class]], function () {
    uri::get('/', studio_handler::class)
    ->name('studio');
    uri::get('/api/fs/tree', [fs_handler::class, 'tree'])
    ->name('studio.fs.tree');
    uri::get('/api/fs/file', [fs_handler::class, 'file'])
    ->name('studio.fs.file');
    // POST (e não PUT): muitas hospedagens cPanel bloqueiam PUT via ModSecurity.
    uri::post('/api/fs/save', [fs_handler::class, 'save'])
    ->name('studio.fs.save');
    uri::get('/api/terminal/commands', [terminal_handler::class, 'commands'])
    ->name('studio.terminal.commands');
    uri::post('/api/terminal/run', [terminal_handler::class, 'run'])
    ->name('studio.terminal.run');
});
