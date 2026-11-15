<?php
/* modules/post/all.vue — lista de notícias. Variáveis: $posts (paginator), $categories. */
require_once base_path('themes/muvoke/_helpers.php');

$list       = muvoke_rows($posts ?? []);
$categories = muvoke_rows($categories ?? []);
$search     = (string) request('search');
$selected   = (string) request('category');
?>
<?= view('_components.web.page-header', [
    'eyebrow'  => 'Notícias',
    'title'    => 'Últimas',
    'gold'     => 'notícias',
    'subtitle' => 'Atualizações, eventos e anúncios oficiais do servidor.',
]) ?>

<section class="card overflow-hidden">
    <form action="<?= e(to('posts.all')) ?>" method="GET" class="grid gap-3 border-b border-zinc-800 p-4 sm:grid-cols-[1fr_240px_auto]">
        <input name="search" value="<?= e($search) ?>" placeholder="Pesquisar por título..." autocomplete="off" class="input" />
        <select name="category" class="input">
            <option value="">Todas as categorias</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= e($category->slug) ?>" <?= $selected === (string) $category->slug ? 'selected' : '' ?>><?= e($category->name) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn-primary">Filtrar</button>
    </form>

    <?php if ($list): ?>
        <div class="grid gap-4 p-4 md:grid-cols-2 xl:grid-cols-3">
            <?php foreach ($list as $post): ?>
                <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"
                    class="group flex flex-col overflow-hidden rounded-2xl border border-zinc-800 bg-black/25 transition-all hover:-translate-y-0.5 hover:border-blue-500/50">
                    <div class="relative aspect-[16/9] overflow-hidden bg-zinc-900">
                        <?php if (!empty($post->image)): ?>
                            <img src="<?= e(src('platform/posts/' . $post->image)) ?>" alt="" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                        <?php else: ?>
                            <div class="h-full w-full bg-[radial-gradient(circle_at_30%_30%,rgba(255,120,28,0.18),transparent_60%)]"></div>
                        <?php endif; ?>
                        <span class="absolute left-3 top-3 rounded-full px-2.5 py-1 font-display text-[10px] font-extrabold uppercase text-white"
                            style="background-color: #<?= e($post->category->color_tag ?? 'ff8a1c') ?>"><?= e($post->category->name ?? 'Notícia') ?></span>
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <h2 class="line-clamp-2 font-display text-lg font-extrabold leading-snug text-white group-hover:text-blue-300"><?= e($post->title) ?></h2>
                        <?php if (!empty($post->description)): ?>
                            <p class="mt-2 line-clamp-2 break-words text-sm text-zinc-400"><?= e($post->description) ?></p>
                        <?php endif; ?>
                        <p class="mt-auto pt-4 text-xs text-zinc-500"><?= e(muvoke_when($post->created_at)) ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="p-4"><p class="empty">Nenhuma notícia encontrada.</p></div>
    <?php endif; ?>

    <div class="px-4 pb-5"><?= $posts->links() ?></div>
</section>
