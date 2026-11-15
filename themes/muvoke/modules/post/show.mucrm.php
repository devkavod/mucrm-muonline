<?php
/* modules/post/show.vue — notícia + comentários. Variáveis: $post, $comments (paginator). */
require_once base_path('themes/muvoke/_helpers.php');

$list     = muvoke_rows($comments ?? []);
$appName  = (string) config('app.server.name');
$color    = '#' . ($post->category->color_tag ?? 'ff8a1c');
$logged   = logged();
$initial  = static fn($name): string => strtoupper(mb_substr(trim((string) ($name ?: '?')), 0, 1));
?>
<article class="card overflow-hidden">
    <div class="relative">
        <?php if (!empty($post->image)): ?>
            <img src="<?= e(src('platform/posts/' . $post->image)) ?>" alt="<?= e($post->title) ?>" class="h-64 w-full object-cover sm:h-96" />
        <?php else: ?>
            <div class="h-24 bg-[radial-gradient(circle_at_20%_0%,rgba(255,120,28,0.2),transparent_60%)]"></div>
        <?php endif; ?>
        <div class="absolute inset-0 bg-gradient-to-t from-panel via-panel/30 to-transparent"></div>
    </div>

    <div class="relative mx-auto -mt-20 max-w-3xl px-5 pb-10 sm:px-8">
        <nav class="mb-3 flex items-center gap-1.5 text-xs text-zinc-400">
            <a href="<?= e(to('posts.all')) ?>" class="hover:text-blue-300">Notícias</a>
            <span class="text-zinc-700">/</span>
            <?php if (!empty($post->category->name)): ?>
                <span class="font-semibold" style="color: <?= e($color) ?>"><?= e($post->category->name) ?></span>
            <?php endif; ?>
        </nav>
        <h1 class="display text-3xl sm:text-5xl"><?= e($post->title) ?></h1>
        <p class="mt-4 text-sm text-zinc-500">Por <span class="font-semibold text-zinc-200"><?= e($appName) ?></span> · <?= e(muvoke_when($post->created_at)) ?></p>

        <div class="post-content mt-8 border-t border-zinc-800 pt-8"><?= $post->content ?></div>
    </div>
</article>

<section class="card mx-auto w-full max-w-3xl overflow-hidden">
    <div class="card-head">
        <h2 class="card-title">Comentários</h2>
        <span class="chip"><?= e(count($list)) ?></span>
    </div>

    <div class="space-y-4 p-5 sm:p-6">
        <?php if ($post->active_comment): ?>
            <?php if ($logged): ?>
                <form action="<?= e(to('posts.comment', ['post' => $post->slug])) ?>" method="POST" class="space-y-3">
                    <?= csrf() ?>

                    <?= view('_components.web.field-start', ['label' => 'Seu comentário', 'name' => 'comment']) ?>
                    <textarea name="comment" rows="3" placeholder="Escreva sua opinião..."><?= e(old('comment')) ?></textarea>
                    <?= view('_components.web.field-end', ['name' => 'comment']) ?>

                    <div class="flex justify-end">
                        <button type="submit" class="btn-primary">Publicar</button>
                    </div>
                </form>
            <?php else: ?>
                <div class="flex flex-col items-center gap-3 rounded-2xl border border-dashed border-zinc-800 px-6 py-6 text-center text-sm text-zinc-400 sm:flex-row sm:justify-between sm:text-left">
                    Entre na sua conta para comentar.
                    <button type="button" class="btn-ghost btn-sm" @click="$store.login.show()">Entrar</button>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <p class="text-center text-xs text-zinc-500">Os comentários estão encerrados para esta publicação.</p>
        <?php endif; ?>

        <?php if ($list): ?>
            <ul class="space-y-3">
                <?php foreach ($list as $comment): ?>
                    <li class="flex gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-zinc-800 font-display text-sm font-extrabold text-zinc-200"><?= e($initial($comment->user->memb_name ?? '')) ?></span>
                        <div class="min-w-0 flex-1 rounded-2xl rounded-tl-md border border-zinc-800 bg-black/25 px-4 py-3">
                            <p class="text-xs text-zinc-500"><span class="font-semibold text-zinc-100"><?= e($comment->user->memb_name ?? '') ?></span> · <?= e(muvoke_when($comment->created_at)) ?></p>
                            <p class="mt-1 whitespace-pre-wrap break-words text-sm text-zinc-300"><?= e($comment->comment) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="py-6 text-center text-sm text-zinc-500">Nenhum comentário ainda. Seja o primeiro.</p>
        <?php endif; ?>

        <?= $comments->links() ?>
    </div>
</section>
