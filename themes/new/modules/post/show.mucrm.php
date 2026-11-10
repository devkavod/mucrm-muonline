<div class="bg-zinc-950 text-zinc-400">
    <div class="flex min-h-[60px] items-center justify-between gap-3 border-b border-zinc-800/60 px-6">
        <?= view('_components.web.title', ['title' => $post->title]) ?>
    </div>

    <div class="flex flex-col gap-0 border-x border-zinc-900 bg-zinc-950">
        <?php if ($post->image): ?>
        <div class="w-full border-b border-zinc-900 p-6">
            <img
                src="<?= e(src('platform/posts/' . $post->image)) ?>"
                alt="<?= e($post->title) ?>"
                class="w-full h-80 lg:h-[450px] object-cover" />
        </div>
        <?php endif; ?>

        <div class="px-6 py-3 bg-zinc-900/20 border-b border-zinc-900 flex flex-wrap items-center gap-3 text-[11px]">
            <div class="flex items-center gap-1.5">
                <span class="text-zinc-600">Postado por</span>
                <span class="text-zinc-200 font-semibold hover:text-amber-500 transition-colors cursor-default">
                    <?= e(config('app.server.name')) ?>
                </span>
            </div>
            <span class="text-zinc-600">|</span>
            <div class="flex items-center gap-1.5">
                <span class="text-zinc-600">em</span>
                <span class="text-zinc-300 font-medium"><?= e($post->created_at->format('d/m/Y H:i')) ?></span>
            </div>
        </div>

        <article class="p-6 lg:p-10 max-w-none leading-relaxed text-zinc-300 [&_a]:text-brand-400 [&_a]:underline [&_h1]:mb-3 [&_h1]:font-serif [&_h1]:text-2xl [&_h1]:font-bold [&_h1]:text-bronze-100 [&_h2]:mb-3 [&_h2]:font-serif [&_h2]:text-xl [&_h2]:font-bold [&_h2]:text-bronze-100 [&_h3]:mb-2 [&_h3]:font-serif [&_h3]:text-lg [&_h3]:font-bold [&_h3]:text-bronze-100 [&_img]:my-4 [&_img]:rounded [&_li]:mb-1 [&_ol]:mb-4 [&_ol]:list-decimal [&_ol]:pl-6 [&_p]:mb-4 [&_strong]:text-white [&_ul]:mb-4 [&_ul]:list-disc [&_ul]:pl-6">
            <div class="text-zinc-300"><?= $post->content ?></div>
        </article>
    </div>

    <div class="flex min-h-[60px] items-center justify-between gap-3 border-b border-zinc-800/60 px-6">
        <?= view('_components.web.title', ['title' => 'Comentários']) ?>
    </div>

    <div class="p-6 flex flex-col gap-4">
        <?php $_i = $comments;

    if (count($_i ?? []) > 0): foreach ($comments as $comment): ?>
        <div class="bg-zinc-900/30 p-5  rounded border border-zinc-900 hover:border-zinc-800 transition-all">
            <div class="flex items-center gap-2 mb-3 text-[11px]">
                <span class="text-zinc-600 font-medium">Por</span>
                <span class="text-zinc-200 font-semibold"><?= e($comment->user->memb_name) ?></span>
                <span class="text-zinc-600">|</span>
                <span class="text-zinc-500"><?= e($comment->created_at->format('d/m/Y H:i')) ?></span>
            </div>
            <div class="text-sm text-zinc-400 whitespace-pre-wrap leading-relaxed"><?= e($comment->comment) ?></div>
        </div>
        <?php endforeach;
    else: ?>
        <div class="py-12 border border-dashed border-zinc-900  rounded">
            <p class="text-center text-zinc-600 text-sm">Nenhum comentário por aqui ainda.</p>
        </div>
        <?php endif; ?>
        <?= $comments->links() ?>
    </div>

    <?php if ($post->active_comment): ?>
    <div class="px-6 pb-12">
        <?php if (auth_check()): ?>
        <div class="bg-zinc-900/20 border border-zinc-900  rounded p-6">
            <form action="<?= e(to('posts.comment', ['post' => $post->slug])) ?>" method="POST" class="space-y-4">
                <?= csrf() ?>
                <textarea
                    name="comment"
                    rows="4"
                    class="w-full bg-zinc-950 border border-zinc-800  rounded p-4 text-sm text-zinc-300 outline-none focus:border-zinc-600 transition-colors placeholder:text-zinc-700"
                    placeholder="Escreva sua opinião..."></textarea>

                <span class="text-xs text-red-500"><?= e(error('comment')) ?></span>

                <div class="flex justify-end">
                    <?= view('_components.web.button-submit', ['title' => 'Publicar Comentário']) ?>
                </div>
            </form>
        </div>
        <?php else: ?>
        <div class="py-8 bg-zinc-900/10 border border-zinc-900  rounded text-center">
            <p class="text-sm text-zinc-500">
                Faça login para comentar
            </p>
        </div>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="px-6 pb-12">
        <div class="py-4 bg-zinc-900/5 border border-zinc-900/50  rounded text-center">
            <p class="text-xs text-zinc-600 italic">Os comentários estão encerrados para esta publicação.</p>
        </div>
    </div>
    <?php endif; ?>
</div>