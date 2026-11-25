<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\{admin_auth, user_auth};
use MUCRM\modules\forum\handlers\admin\{
    ban_log_handler,
    category_handler as category_admin_handler,
    dashboard_handler,
    member_handler as member_admin_handler,
    role_handler,
    tag_handler
};
use MUCRM\modules\forum\handlers\web\{
    category_handler,
    home_handler,
    like_handler,
    member_handler,
    mod_handler,
    post_handler,
    profile_handler,
    topic_handler,
    upload_handler
};

// Public
uri::get('/forum', [home_handler::class, 'index'])->name('plugins.forum');
uri::get('/forum/c/{category:slug}', [category_handler::class, 'show'])->name('plugins.forum.category');
uri::get('/forum/u/{account}', [member_handler::class, 'show'])->name('plugins.forum.member');
// As rotas de exibicao do topico (/forum/t/{id}/{slug}) ficam no FIM do arquivo:
// o router usa o primeiro padrao que casar, e {slug} engoliria /forum/t/{id}/editar.

uri::group(['middleware' => [user_auth::class]], function () {
    uri::get('/forum/c/{category:slug}/novo', [topic_handler::class, 'create'])->name('plugins.forum.topic.create');
    uri::post('/forum/c/{category:slug}/novo', [topic_handler::class, 'store'])->name('plugins.forum.topic.store');
    uri::post('/forum/t/{topic:id}/reply', [post_handler::class, 'store'])->name('plugins.forum.reply');
    uri::post('/forum/p/{post:id}/like', [like_handler::class, 'toggle'])->name('plugins.forum.like');
    uri::post('/forum/t/{topic:id}/pin', [mod_handler::class, 'pin'])->name('plugins.forum.pin');
    uri::post('/forum/t/{topic:id}/lock', [mod_handler::class, 'lock'])->name('plugins.forum.lock');
    uri::post('/forum/t/{topic:id}/unlock', [mod_handler::class, 'unlock'])->name('plugins.forum.unlock');
    uri::delete('/forum/t/{topic:id}', [mod_handler::class, 'delete_topic'])->name('plugins.forum.topic.delete');
    uri::delete('/forum/p/{post:id}', [mod_handler::class, 'delete_post'])->name('plugins.forum.post.delete');
    uri::get('/forum/t/{topic:id}/editar', [mod_handler::class, 'edit_topic'])->name('plugins.forum.topic.edit');
    uri::post('/forum/t/{topic:id}/editar', [mod_handler::class, 'update_topic'])->name('plugins.forum.topic.update');
    uri::get('/forum/p/{post:id}/editar', [mod_handler::class, 'edit_post'])->name('plugins.forum.post.edit');
    uri::post('/forum/p/{post:id}/editar', [mod_handler::class, 'update_post'])->name('plugins.forum.post.update');
    uri::post('/forum/ban', [mod_handler::class, 'ban'])->name('plugins.forum.ban');
    uri::post('/forum/unban', [mod_handler::class, 'unban'])->name('plugins.forum.unban');
    uri::get('/user/forum/profile', [profile_handler::class, 'edit'])->name('user.forum.profile');
    uri::post('/user/forum/profile', [profile_handler::class, 'update'])->name('user.forum.profile.update');
    uri::post('/user/forum/upload', [upload_handler::class, 'user'])->name('user.forum.upload');
});

uri::group(['prefix' => 'admin/forum', 'middleware' => [admin_auth::class]], function () {
    uri::get('/', dashboard_handler::class)->name('admin.forum');

    // roles CRUD
    uri::get('/roles', [role_handler::class, 'index'])->name('admin.forum.roles');
    uri::get('/roles/create', [role_handler::class, 'create'])->name('admin.forum.roles.create');
    uri::post('/roles/store', [role_handler::class, 'store'])->name('admin.forum.roles.store');
    uri::get('/roles/edit/{role:id}', [role_handler::class, 'edit'])->name('admin.forum.roles.edit');
    uri::post('/roles/update/{role:id}', [role_handler::class, 'update'])->name('admin.forum.roles.update');
    uri::delete('/roles/delete/{role:id}', [role_handler::class, 'delete'])->name('admin.forum.roles.delete');

    // categories CRUD + permissions matrix on edit
    uri::get('/categories', [category_admin_handler::class, 'index'])->name('admin.forum.categories');
    uri::get('/categories/create', [category_admin_handler::class, 'create'])->name('admin.forum.categories.create');
    uri::post('/categories/store', [category_admin_handler::class, 'store'])->name('admin.forum.categories.store');
    uri::get('/categories/edit/{category:id}', [category_admin_handler::class, 'edit'])->name('admin.forum.categories.edit');
    uri::post('/categories/update/{category:id}', [category_admin_handler::class, 'update'])->name('admin.forum.categories.update');
    uri::delete('/categories/delete/{category:id}', [category_admin_handler::class, 'delete'])->name('admin.forum.categories.delete');

    // members
    uri::get('/members', [member_admin_handler::class, 'index'])->name('admin.forum.members');
    uri::get('/members/edit/{member:id}', [member_admin_handler::class, 'edit'])->name('admin.forum.members.edit');
    uri::post('/members/update/{member:id}', [member_admin_handler::class, 'update'])->name('admin.forum.members.update');

    // ban logs
    uri::get('/bans', [ban_log_handler::class, 'index'])->name('admin.forum.bans');

    // tags
    uri::get('/tags', [tag_handler::class, 'index'])->name('admin.forum.tags');
    uri::get('/tags/create', [tag_handler::class, 'create'])->name('admin.forum.tags.create');
    uri::post('/tags/store', [tag_handler::class, 'store'])->name('admin.forum.tags.store');
    uri::get('/tags/edit/{tag:id}', [tag_handler::class, 'edit'])->name('admin.forum.tags.edit');
    uri::post('/tags/update/{tag:id}', [tag_handler::class, 'update'])->name('admin.forum.tags.update');
    uri::delete('/tags/delete/{tag:id}', [tag_handler::class, 'delete'])->name('admin.forum.tags.delete');

    uri::post('/upload', [upload_handler::class, 'admin'])->name('admin.forum.upload');
});

// Public — exibicao do topico. URL publica so com o slug (nome do topico):
//   /forum/t/{slug}
// O uuid fica restrito as acoes (editar, excluir, responder...), registradas acima.
// Estas rotas ficam no FIM: o dispatcher testa os padroes na ordem de registro e
// para no primeiro que casa — a legada /forum/t/{x}/{y} engoliria /forum/t/{id}/editar.
uri::get('/forum/t/{slug}', [topic_handler::class, 'show'])->name('plugins.forum.topic');
// Legado: /forum/t/{uuid}/{slug-antigo} → 301 para /forum/t/{slug} (links ja compartilhados)
uri::get('/forum/t/{topic}/{old_slug}', [topic_handler::class, 'legacy'])->name('plugins.forum.topic.legacy');
