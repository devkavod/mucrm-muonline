<?php
/* HomeNews.vue — carrossel (módulo slider) + lista das últimas notícias (módulo post). */
require_once base_path('themes/muvoke/_helpers.php');

$posts = array_slice(muvoke_rows(plug('post::web@index')), 0, 5);
?>
<section id="noticias" class="scroll-mt-32 px-4 py-8 sm:px-6">
    <div class="mx-auto grid max-w-[1400px] gap-5 lg:grid-cols-[1.65fr_1fr]">
        <?= module('slider.home') ?>

        <div class="card flex flex-col overflow-hidden">
            <div class="card-head">
                <h2 class="card-title">Últimas notícias</h2>
            </div>

            <?php if ($posts): ?>
                <ol class="flex-1 divide-y divide-zinc-800/70">
                    <?php foreach ($posts as $index => $post): ?>
                        <li>
                            <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>" class="group flex items-start gap-4 px-5 py-4 transition-colors hover:bg-zinc-900/50">
                                <span class="w-6 shrink-0 pt-0.5 font-display text-sm font-black text-zinc-700 group-hover:text-blue-500"><?= e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-[15px] font-semibold text-zinc-100 transition-colors group-hover:text-blue-300"><?= e($post->title) ?></span>
                                    <span class="mt-1 flex items-center gap-2 text-xs">
                                        <span class="font-semibold" style="color: #<?= e($post->category?->color_tag ?: 'ff8a1c') ?>"><?= e($post->category?->name ?: 'Notícia') ?></span>
                                        <span class="text-zinc-700">•</span>
                                        <span class="text-zinc-500"><?= e(muvoke_when($post->created_at)) ?></span>
                                    </span>
                                </span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php else: ?>
                <p class="flex-1 px-5 py-10 text-center text-sm text-zinc-500">Nenhuma notícia publicada ainda.</p>
            <?php endif; ?>

            <div class="border-t border-zinc-800 p-4">
                <a href="<?= e(to('posts.all')) ?>" class="btn-ghost btn-sm w-full">Ver todas as notícias</a>
            </div>
        </div>
    </div>
</section>
