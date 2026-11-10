<section class="flex min-w-0 flex-col rounded-sm border border-zinc-800/60 bg-zinc-950">
    <?= view('_components.web.panel-head', ['title' => 'Últimas Notícias', 'link' => to('posts.all'), 'link_label' => 'Todas as notícias']) ?>

    <?php if (($posts = plug('post::web@index')) && $posts->is_not_empty()): ?>
        <ul class="flex-1 divide-y divide-zinc-800/60">
            <?php foreach ($posts as $post): ?>
                <li>
                    <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"
                        class="group flex items-center gap-4 px-5 py-3 transition-colors hover:bg-zinc-900">
                        <?= view('_components.web.category-badge', ['name' => $post->category ? $post->category->name : 'Notícia', 'color' => $post->category ? $post->category->color_tag : null]) ?>
                        <span class="min-w-0 flex-1">
                            <span
                                class="block truncate font-serif text-sm font-semibold text-white transition-colors group-hover:text-brand-400"><?= e($post->title) ?></span>
                            <span class="mt-0.5 block truncate text-xs text-zinc-500"><?= e($post->description) ?></span>
                        </span>
                        <span class="flex shrink-0 flex-col items-center gap-0.5 text-[10px] text-zinc-500">
                            <b
                                class="flex h-7 w-7 items-center justify-center rounded-full bg-zinc-800 text-xs font-medium text-brand-400"><?= e($post->created_at->format('d')) ?></b>
                            <?= e($post->created_at->format('m/Y')) ?>
                        </span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <div class="px-5 py-9 text-center text-xs text-zinc-500">Nenhuma notícia publicada ainda.</div>
    <?php endif; ?>
</section>